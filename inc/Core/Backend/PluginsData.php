<?php
/**
 * Show plugin updated info.
 *
 * @since      1.7.4
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Backend
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Backend;

use Wplmi\Helpers\Hooker;
use WP_Background_Process;
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Plugins details class.
 */
class PluginsData extends WP_Background_Process
{
	use HelperFunctions;
    use Hooker;

	/**
	 * @var string
	 */
	protected $action = 'wplmi_fetch_plugin_data';

	/**
	 * Give each site of a network its own queue.
	 *
	 * The queue is stored network-wide (site options), but the fetched data is
	 * saved per site. With one shared queue, one site's weekly restart deleted the
	 * other sites' batches, and a site could store another site's plugin data.
	 * The main site keeps the original name.
	 */
	public function __construct() {
		$this->action = self::queue_action( get_current_blog_id() );

		parent::__construct();
	}

	/**
	 * Queue name of a site (the identifier is "wp_" plus this).
	 *
	 * @since 1.9.8
	 * @param int $blog_id Site ID.
	 * @return string
	 */
	public static function queue_action( $blog_id ) {
		$blog_id = (int) $blog_id;

		return ( is_multisite() && $blog_id > 1 ) ? 'wplmi_fetch_plugin_data_' . $blog_id : 'wplmi_fetch_plugin_data';
	}

	/**
	 * Save the queued items and empty the list in memory.
	 *
	 * WooCommerce loads an older copy of the background processing library that
	 * does not empty the list, so each save repeated every earlier item: bulk
	 * activating 20 plugins queued 210 fetches.
	 *
	 * @return $this
	 */
	public function save() {
		parent::save();
		$this->data = [];

		return $this;
	}

	/**
	 * Register functions.
	 */
	public function register() {
        $this->action( 'init', 'generate_cron' );
		$this->action( 'wplmi/fetch_plugin_data', 'clean_start' );
		$this->action( 'plugin_row_meta', 'display', 99, 2 );
		$this->action( 'activate_plugin', 'activate_plugin' );
		$this->action( 'deactivate_plugin', 'deactivate_plugin' );
		$this->action( 'upgrader_process_complete', 'update_action', 10, 2 );
	}

	/**
	 * Schedule the weekly plugin data fetch.
	 */
	public function generate_cron() {
		if ( ! wp_next_scheduled( 'wplmi/fetch_plugin_data' ) ) {
		    wp_schedule_event( time(), 'weekly', 'wplmi/fetch_plugin_data' );
		}
	}

	/**
	 * Start fetching process.
	 */
	public function clean_start() {
		// check if disabled from settings
		if ( ! $this->is_enabled( 'disable_plugin_info' ) ) {
			$this->kill_process();
			$this->start_process();
		}
	}

	/**
	 * Start fetching process.
	 */
	public function start_process() {
        $plugins = (array) get_option( 'active_plugins' );

		foreach ( $plugins as $plugin ) {
			$file_parts = explode( '/', $plugin );
            if ( count( $file_parts ) > 1 ) {
				$this->push_to_queue( $file_parts[0] );
			}
		}

		$this->save()->dispatch();
	}

	/**
	 * Task
	 *
	 * @param mixed $item Queue item to iterate over
	 *
	 * @return mixed
	 */
	protected function task( $item ) {
        $this->call_api( $item );
		sleep( 2 ); // wait 2 seconds between API requests

		return false;
	}

	/**
	 * Kill process.
	 */
	private function kill_process() {
		// The bundled library (1.4+): cancel_process() only marks the queue as
		// cancelled, and the next run then deletes every batch, including the one
		// start_process() saves right after. delete_all() removes them at once.
		// WooCommerce loads its own older copy of this class first when active; it
		// has no delete_all(), and its cancel_process() deletes one batch at once.
		if ( method_exists( $this, 'delete_all' ) ) {
			$this->delete_all();
			return;
		}

		$limit = 100; // never loop forever if a batch cannot be deleted
		while ( ! $this->is_queue_empty() && $limit-- > 0 ) {
			$this->cancel_process();
		}
	}

	/**
	 * Fetch the info of some plugins in the background.
	 *
	 * Activating or updating plugins used to call the wordpress.org API for each
	 * plugin inside that request, which made bulk actions slow or time out.
	 *
	 * @since 1.9.8
	 * @param string[] $slugs Plugin slugs.
	 */
	private function queue_plugins( array $slugs ) {
		foreach ( array_unique( array_filter( $slugs ) ) as $slug ) {
			$this->push_to_queue( $slug );
		}

		$this->save()->dispatch();
	}

	/**
	 * Make API Calls
	 *
	 * @param mixed $item Queue item to iterate over
	 */
	protected function call_api( $item ) {
		if ( ! function_exists( 'plugins_api' ) ) {
		    require_once( ABSPATH . 'wp-admin/includes/plugin-install.php' );
		}

		$response = plugins_api( 'plugin_information', [ 'slug' => $item ] );
	    if ( ! is_wp_error( $response ) ) {
			$this->save_data( $response );
		}
	}

	/**
	 * API Response data
	 *
	 * @param object $data
	 *
	 * @return bool
	 */
	private function save_data( $data ) {
		$saved_data = get_option( 'wplmi_plugin_api_data', [] );
		if ( ! is_array( $saved_data ) ) {
			$saved_data = [];
		}

		if ( empty( $data->slug ) ) {
		    return false;
		}

		$plugin = [
			'slug'       => $data->slug,
			'svn_exists' => $this->svn_exists( $data->slug ) ? 'yes' : 'no',
		];

		$map = [
			'version'         => 'version',
			'requires'        => 'requires',
			'tested'          => 'tested',
			'last_updated'    => 'last_updated',
			'rating'          => 'rating',
			'num_ratings'     => 'num_ratings',
			'active_installs' => 'active_installs',
		];

		foreach ( $map as $key => $prop ) {
			if ( ! empty( $data->$prop ) ) {
				$plugin[ $key ] = $data->$prop;
			}
		}

		$saved_data[ $data->slug ] = $plugin;

		return update_option( 'wplmi_plugin_api_data', array_filter( $saved_data ), false );
	}

	/**
	 * Append wordpress.org data (last update, ratings, tested up to) to the plugin row meta.
	 */
	public function display( $links, $file ) {
		global $wp_version;

		if ( $this->is_enabled( 'disable_plugin_info' ) ) {
			return $links;
		}

		$data = get_option( 'wplmi_plugin_api_data' );
		$new_file = $this->get_path( $file );

		if ( ! $data || ! isset( $data[ $new_file ] ) ) {
			return $links;
		}

		$plugin = $data[ $new_file ];

		// Build links array once
		$extra = [];

		if ( ! empty( $plugin['last_updated'] ) ) {
			$date = get_date_from_gmt( $plugin['last_updated'], 'U' );
			$diff = strtotime( '-1 year', current_time( 'timestamp', 0 ) );
			$fmt  = date_i18n( get_option( 'date_format' ), $date );
			$span = $diff <= $date
				? '<span style="font-weight: 600;">%s</span>'
				: '<span style="font-weight: 600;color: #c30808;">%s</span>';
			$extra[] = sprintf( esc_html__( 'Updated: %s', 'wp-last-modified-info' ), sprintf( $span, esc_html( $fmt ) ) );
		}

		if ( ! empty( $plugin['rating'] ) ) {
			$extra[] = sprintf( esc_html__( 'Ratings: %s', 'wp-last-modified-info' ), esc_html( ( round( (int) $plugin['rating'] ) / 20 ) . '/5' ) );
		}

		if ( ! empty( $plugin['num_ratings'] ) ) {
			$extra[] = sprintf( esc_html__( 'Reviews: %s', 'wp-last-modified-info' ), esc_html( $plugin['num_ratings'] ) );
		}

		if ( ! empty( $plugin['requires'] ) ) {
			$extra[] = sprintf( esc_html__( 'Requires at least: v%s', 'wp-last-modified-info' ), esc_html( $plugin['requires'] ) );
		}

		if ( ! empty( $plugin['tested'] ) ) {
			$color = version_compare( $wp_version, $plugin['tested'], '<=' ) ? '' : 'color: #c30808;';
			$extra[] = sprintf(
				esc_html__( 'Tested upto: %s', 'wp-last-modified-info' ),
				sprintf( '<span style="font-weight: 600;%s">v%s</span>', esc_attr( $color ), esc_html( $plugin['tested'] ) )
			);
		}

		if ( ! empty( $plugin['svn_exists'] ) && $plugin['svn_exists'] === 'yes' ) {
			$extra[] = sprintf(
				'%1$s %2$s',
				__( 'Status:', 'wp-last-modified-info' ),
				sprintf(
					'<a href="https://wordpress.org/plugins/%s/" target="_blank">%s</a>',
					esc_attr( $plugin['slug'] ),
					esc_html__( 'Available', 'wp-last-modified-info' )
				)
			);
		}

		return $this->do_filter( 'plugin_links', array_merge( $links, $extra ) );
	}

	/**
	 * Check if plugin actually exists on wp svn.
	 */
	private function svn_exists( $file ) {
		global $wp_version;

		$args = [
			'timeout'     => 5,
			'redirection' => 5,
			'httpversion' => '1.0',
			'user-agent'  => 'WordPress/' . $wp_version . '; ' . get_bloginfo( 'url' ),
			'blocking'    => true,
			'headers'     => [],
			'cookies'     => [],
			'body'        => null,
			'compress'    => false,
			'decompress'  => true,
			'sslverify'   => true,
			'stream'      => false,
			'filename'    => null,
		];

		$response = wp_remote_get( 'https://plugins.svn.wordpress.org/' . $file . '/', $args );

		if ( is_wp_error( $response ) ) {
			$status = false;
		} else {
			$response_code = wp_remote_retrieve_response_code( $response );
			if ( '200' == $response_code ) {
				$status = true;
			} else {
				$status = false;
			}
		}

		return $status;
	}

	/**
	 * Hook on Plugin Activation.
	 *
	 * @param string $plugin Plugin basename.
	 */
	public function activate_plugin( $plugin ) {
		if ( $this->is_enabled( 'disable_plugin_info' ) ) {
			return;
		}

		$this->queue_plugins( [ $this->get_path( $plugin ) ] );
	}

	/**
	 * Hook on Plugin Deactivation.
	 *
	 * @param string $plugin Plugin basename.
	 */
	public function deactivate_plugin( $plugin ) {
		$saved_data = get_option( 'wplmi_plugin_api_data', [] );
		$plugin     = $this->get_path( $plugin );

		if ( is_array( $saved_data ) && isset( $saved_data[ $plugin ] ) ) {
			unset( $saved_data[ $plugin ] );
			update_option( 'wplmi_plugin_api_data', $saved_data, false );
		}
	}

	/**
	 * Run process after plugin update.
	 *
	 * @param \WP_Upgrader $upgrader_object Upgrader instance.
	 * @param array        $options         Update details.
	 */
	public function update_action( $upgrader_object, $options ) {
		if ( $this->is_enabled( 'disable_plugin_info' ) ) {
			return;
		}

		// Only plugin updates that list the updated plugins.
		if ( 'update' !== ( $options['action'] ?? '' ) || 'plugin' !== ( $options['type'] ?? '' ) || empty( $options['plugins'] ) || ! is_array( $options['plugins'] ) ) {
			return;
		}

		$slugs = [];
		foreach ( $options['plugins'] as $plugin ) {
			$slugs[] = $this->get_path( $plugin );
		}

		$this->queue_plugins( $slugs );
	}

	/**
	 * Get the plugin slug (folder name, or file name without .php) from a plugin basename.
	 */
	private function get_path( $file ) {
		$file_parts = explode( '/', $file );
        if ( count( $file_parts ) > 1 ) {
			$new_file = $file_parts[0];
		} else {
			$new_file = str_replace( '.php', '', $file );
		}

		return $new_file;
	}
}
