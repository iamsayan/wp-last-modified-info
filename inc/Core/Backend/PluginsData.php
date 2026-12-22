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
use Wplmi\Helpers\HelperFunctions;

defined( 'ABSPATH' ) || exit;

/**
 * Plugins details class.
 *
 * Until 1.9.8 this was a background queue that fetched one plugin per request,
 * with a 2-second pause and an extra request to plugins.svn.wordpress.org each,
 * through loopback requests to admin-ajax.php. After updates, those requests
 * could take up a shared host's PHP processes and cause "503 Service
 * Unavailable" errors.
 *
 * Now one wordpress.org request covers up to 50 plugins:
 * - WP-Cron runs it weekly, and a minute after plugins are activated or updated;
 * - when WP-Cron does not run (few visitors, DISABLE_WP_CRON without a real
 *   cron), opening the Plugins screen runs the missed fetch instead;
 * - one fetch at a time (a database lock), failed plugins are tried again an
 *   hour later (three times at most), and nothing runs on visitors' pages.
 */
class PluginsData
{
	use HelperFunctions;
	use Hooker;

	/**
	 * WordPress.org plugin information API.
	 *
	 * @var string
	 */
	const API_URL = 'https://api.wordpress.org/plugins/info/1.2/';

	/**
	 * Plugins per API request.
	 *
	 * @var int
	 */
	const CHUNK_SIZE = 50;

	/**
	 * Weekly fetch of all active plugins.
	 *
	 * @var string
	 */
	const WEEKLY_EVENT = 'wplmi/fetch_plugin_data';

	/**
	 * One-off fetch of some plugins; arguments: slugs, attempt number.
	 *
	 * @var string
	 */
	const QUEUE_EVENT = 'wplmi/fetch_queued_plugin_data';

	/**
	 * Option used as a lock, so only one fetch runs at a time.
	 *
	 * @var string
	 */
	const LOCK = 'wplmi_plugin_api_lock';

	/**
	 * Seconds after which a lock is considered left by a fetch that died.
	 *
	 * @var int
	 */
	const LOCK_TTL = 300;

	/**
	 * Transient set for an hour after wordpress.org could not be reached.
	 *
	 * @var string
	 */
	const BACKOFF = 'wplmi_plugin_api_backoff';

	/**
	 * Tries per plugin, an hour apart.
	 *
	 * @var int
	 */
	const MAX_ATTEMPTS = 3;

	/**
	 * Seconds an event may be overdue before the Plugins screen runs it.
	 *
	 * @var int
	 */
	const MISSED_AFTER = 600;

	/**
	 * Slugs activated or updated in this request, scheduled at shutdown.
	 *
	 * @var string[]
	 */
	private $pending = [];

	/**
	 * Value of the lock this request holds.
	 *
	 * @var string
	 */
	private $lock_value = '';

	/**
	 * Name of the background queue used until 1.9.8 (the identifier is "wp_"
	 * plus this). Each site of a network had its own; the main site has no suffix.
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
	 * Remove the scheduled fetches, the lock and the back-off of this site.
	 *
	 * @since 1.9.9
	 */
	public static function clear_events() {
		wp_clear_scheduled_hook( self::WEEKLY_EVENT );

		// The one-off events have arguments; wp_unschedule_hook() is WordPress 4.9+.
		if ( function_exists( 'wp_unschedule_hook' ) ) {
			wp_unschedule_hook( self::QUEUE_EVENT );
		} else {
			foreach ( (array) _get_cron_array() as $timestamp => $hooks ) {
				if ( ! empty( $hooks[ self::QUEUE_EVENT ] ) ) {
					foreach ( $hooks[ self::QUEUE_EVENT ] as $event ) {
						wp_unschedule_event( $timestamp, self::QUEUE_EVENT, $event['args'] );
					}
				}
			}
		}

		delete_option( self::LOCK );
		delete_transient( self::BACKOFF );
	}

	/**
	 * Register functions.
	 */
	public function register() {
		$this->filter( 'cron_schedules', 'add_weekly_schedule' );
		$this->action( 'init', 'generate_cron' );
		$this->action( self::WEEKLY_EVENT, 'clean_start' );
		$this->action( self::QUEUE_EVENT, 'fetch_queued', 10, 2 );
		$this->action( 'load-plugins.php', 'catch_up' );
		$this->action( 'plugin_row_meta', 'display', 99, 2 );
		$this->action( 'activate_plugin', 'activate_plugin' );
		$this->action( 'deactivate_plugin', 'deactivate_plugin' );
		$this->action( 'upgrader_process_complete', 'update_action', 10, 2 );
	}

	/**
	 * Add the "weekly" schedule, which WordPress has only from 5.4.
	 *
	 * @since 1.9.9
	 * @param array $schedules Cron schedules.
	 * @return array
	 */
	public function add_weekly_schedule( $schedules ) {
		if ( ! isset( $schedules['weekly'] ) ) {
			$schedules['weekly'] = [
				'interval' => WEEK_IN_SECONDS,
				'display'  => __( 'Once Weekly', 'wp-last-modified-info' ),
			];
		}

		return $schedules;
	}

	/**
	 * Schedule the weekly plugin data fetch.
	 */
	public function generate_cron() {
		if ( ! wp_next_scheduled( self::WEEKLY_EVENT ) ) {
			wp_schedule_event( time(), 'weekly', self::WEEKLY_EVENT );
		}

		// Remove what the old background queue left, once.
		$old_queue = 'wp_' . self::queue_action( get_current_blog_id() );
		if ( wp_next_scheduled( $old_queue . '_cron' ) ) {
			$this->remove_old_queue();
		}
	}

	/**
	 * Weekly fetch: refresh the data of every active plugin.
	 */
	public function clean_start() {
		$this->remove_old_queue();

		// Keep one weekly event: the Plugins screen catch-up and WP-Cron could
		// both have scheduled the next one.
		$count = 0;
		foreach ( (array) _get_cron_array() as $hooks ) {
			$count += isset( $hooks[ self::WEEKLY_EVENT ] ) ? count( (array) $hooks[ self::WEEKLY_EVENT ] ) : 0;
		}
		if ( $count > 1 ) {
			wp_clear_scheduled_hook( self::WEEKLY_EVENT );
			wp_schedule_event( time() + WEEK_IN_SECONDS, 'weekly', self::WEEKLY_EVENT );
		}

		if ( $this->is_enabled( 'disable_plugin_info' ) ) {
			return;
		}

		$this->run_fetch( $this->active_slugs(), true, 0, 10, true );
	}

	/**
	 * One-off fetch of some plugins (after activation, update or a failure).
	 *
	 * @since 1.9.9
	 * @param string[] $slugs   Plugin slugs.
	 * @param int      $attempt Number of earlier tries.
	 */
	public function fetch_queued( $slugs = [], $attempt = 0 ) {
		if ( $this->is_enabled( 'disable_plugin_info' ) || empty( $slugs ) || ! is_array( $slugs ) ) {
			return;
		}

		$this->run_fetch( $slugs, false, (int) $attempt, 10, true );
	}

	/**
	 * Run the fetches WP-Cron missed, when an administrator opens the Plugins screen.
	 *
	 * An event counts as missed when it is more than ten minutes overdue, so
	 * on sites where WP-Cron works this does nothing. At most one fetch runs
	 * (all missed plugins together), and none for an hour after wordpress.org
	 * could not be reached.
	 *
	 * @since 1.9.9
	 */
	public function catch_up() {
		// Only a plain view of the screen, not its actions (activate, delete…).
		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
		if ( ! empty( $_GET['action'] ) || 'GET' !== $method ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		if ( $this->is_enabled( 'disable_plugin_info' ) || get_transient( self::BACKOFF ) ) {
			return;
		}

		$deadline = time() - self::MISSED_AFTER;
		$weekly   = false;
		$queued   = [];
		$attempt  = 0;

		foreach ( (array) _get_cron_array() as $timestamp => $hooks ) {
			if ( $timestamp > $deadline || ! is_array( $hooks ) ) {
				continue;
			}

			if ( ! empty( $hooks[ self::WEEKLY_EVENT ] ) ) {
				$weekly = true;
				wp_clear_scheduled_hook( self::WEEKLY_EVENT );
				wp_schedule_event( time() + WEEK_IN_SECONDS, 'weekly', self::WEEKLY_EVENT );
			}

			if ( ! empty( $hooks[ self::QUEUE_EVENT ] ) ) {
				foreach ( $hooks[ self::QUEUE_EVENT ] as $event ) {
					$args = isset( $event['args'] ) ? (array) $event['args'] : [];
					wp_unschedule_event( $timestamp, self::QUEUE_EVENT, $args );

					$queued  = array_merge( $queued, isset( $args[0] ) ? (array) $args[0] : [] );
					$attempt = max( $attempt, isset( $args[1] ) ? (int) $args[1] : 0 );
				}
			}
		}

		if ( $weekly ) {
			// Covers the queued plugins that are still active.
			$this->run_fetch( $this->active_slugs(), true, 0, 5, false );
		} elseif ( $queued ) {
			$this->run_fetch( $queued, false, $attempt, 5, false );
		}
	}

	/**
	 * Fetch some plugins a minute from now, all in one request.
	 *
	 * Activating several plugins, or updating them, fires one hook per plugin:
	 * the slugs are collected and scheduled once, when the request ends. The
	 * request that activates or updates plugins makes no request itself.
	 *
	 * @since 1.9.8
	 * @param string[] $slugs Plugin slugs.
	 */
	private function queue_plugins( array $slugs ) {
		if ( ! $this->pending ) {
			$this->action( 'shutdown', 'schedule_pending' );
		}

		$this->pending = array_merge( $this->pending, $slugs );
	}

	/**
	 * Schedule the plugins collected in this request.
	 *
	 * @since 1.9.9
	 */
	public function schedule_pending() {
		$slugs         = $this->pending;
		$this->pending = [];

		$this->schedule_queue( $slugs, 0, MINUTE_IN_SECONDS );
	}

	/**
	 * Schedule a one-off fetch.
	 *
	 * @since 1.9.9
	 * @param string[] $slugs   Plugin slugs.
	 * @param int      $attempt Number of earlier tries.
	 * @param int      $delay   Seconds from now.
	 */
	private function schedule_queue( array $slugs, $attempt, $delay ) {
		$slugs = $this->clean_slugs( $slugs );
		if ( ! $slugs ) {
			return;
		}

		$args = [ $slugs, (int) $attempt ];
		if ( ! wp_next_scheduled( self::QUEUE_EVENT, $args ) ) {
			wp_schedule_single_event( time() + $delay, self::QUEUE_EVENT, $args );
		}
	}

	/**
	 * Fetch and save, holding the lock.
	 *
	 * @since 1.9.9
	 * @param string[] $slugs   Plugin slugs.
	 * @param bool     $full    All active plugins (also removes the others).
	 * @param int      $attempt Number of earlier tries.
	 * @param int      $timeout Seconds per request.
	 * @param bool     $retry   Schedule a new try when the lock is taken.
	 * @return bool Whether every plugin got an answer.
	 */
	private function run_fetch( array $slugs, $full, $attempt, $timeout, $retry ) {
		$slugs = $this->clean_slugs( $slugs );

		if ( ! $this->lock() ) {
			// Another fetch is running: try again in two minutes.
			if ( $retry && $attempt + 1 < self::MAX_ATTEMPTS ) {
				$this->schedule_queue( $slugs, $attempt + 1, 2 * MINUTE_IN_SECONDS );
			}

			return false;
		}

		try {
			$answers = $slugs ? $this->fetch( $slugs, $timeout ) : [];
			$this->store( $answers, $full ? $slugs : null );
		} finally {
			$this->unlock();
		}

		$missing = array_values( array_diff( $slugs, array_keys( $answers ) ) );
		if ( ! $missing ) {
			return true;
		}

		// wordpress.org could not be reached: no Plugins screen catch-up for an
		// hour, and a new try for the plugins without an answer.
		set_transient( self::BACKOFF, 1, HOUR_IN_SECONDS );
		if ( $attempt + 1 < self::MAX_ATTEMPTS ) {
			$this->schedule_queue( $missing, $attempt + 1, HOUR_IN_SECONDS );
		}

		return false;
	}

	/**
	 * Take the lock. Only one request can: the row is inserted only if it does
	 * not exist (the same way WordPress locks its updates).
	 *
	 * @since 1.9.9
	 * @return bool
	 */
	private function lock() {
		global $wpdb;

		$now = (string) time();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} ( option_name, option_value, autoload ) VALUES ( %s, %s, 'no' )", self::LOCK, $now ) ) ) {
			$this->lock_value = $now;
			return true;
		}

		// A fetch that died left its lock: take it over once it is old. Only one
		// request can replace that exact value.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$since = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", self::LOCK ) );
		if ( null === $since || (int) $since > time() - self::LOCK_TTL ) {
			return false;
		}

		$now = $now . '.' . wp_rand(); // differs from any other request's value
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND option_value = %s", $now, self::LOCK, $since ) ) ) {
			$this->lock_value = $now;
			return true;
		}

		return false;
	}

	/**
	 * Release the lock, if this request still holds it.
	 *
	 * @since 1.9.9
	 */
	private function unlock() {
		global $wpdb;

		if ( '' !== $this->lock_value ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->delete(
				$wpdb->options,
				[
					'option_name'  => self::LOCK,
					'option_value' => $this->lock_value,
				]
			);
			$this->lock_value = '';
		}
	}

	/**
	 * Slugs of the active plugins installed in their own folder (a single-file
	 * plugin's name rarely matches its wordpress.org slug), network-activated
	 * ones included.
	 *
	 * @since 1.9.9
	 * @return string[]
	 */
	private function active_slugs() {
		$plugins = (array) get_option( 'active_plugins', [] );
		if ( is_multisite() ) {
			$plugins = array_merge( $plugins, array_keys( (array) get_site_option( 'active_sitewide_plugins', [] ) ) );
		}

		$slugs = [];
		foreach ( $plugins as $plugin ) {
			if ( is_string( $plugin ) && false !== strpos( $plugin, '/' ) ) {
				$slugs[] = $this->get_path( $plugin );
			}
		}

		return $this->clean_slugs( $slugs );
	}

	/**
	 * Unique, sorted, non-empty slugs.
	 *
	 * @since 1.9.9
	 * @param array $slugs Slugs.
	 * @return string[]
	 */
	private function clean_slugs( array $slugs ) {
		$slugs = array_unique( array_filter( array_map( 'strval', array_filter( $slugs, 'is_scalar' ) ) ) );
		sort( $slugs );

		return $slugs;
	}

	/**
	 * Ask wordpress.org about some plugins.
	 *
	 * @since 1.9.9
	 * @param string[] $slugs   Plugin slugs.
	 * @param int      $timeout Seconds per request.
	 * @return array Slug => details, or false for a plugin that is not on
	 *               wordpress.org. Plugins without an answer (the request
	 *               failed) are left out.
	 */
	private function fetch( array $slugs, $timeout ) {
		$answers = [];

		foreach ( array_chunk( $slugs, self::CHUNK_SIZE ) as $chunk ) {
			$url = self::API_URL . '?' . http_build_query( [
				'action'  => 'plugin_information',
				'request' => [
					'slugs'  => implode( ',', $chunk ),
					// Only what the Plugins screen shows: the full answer is
					// about 100 KB per plugin.
					'fields' => [
						'sections'          => 0,
						'description'       => 0,
						'short_description' => 0,
						'screenshots'       => 0,
						'banners'           => 0,
						'icons'             => 0,
						'contributors'      => 0,
						'versions'          => 0,
						'tags'              => 0,
						'donate_link'       => 0,
						'reviews'           => 0,
						'ratings'           => 0,
						'compatibility'     => 0,
						'active_installs'   => 1,
					],
				],
			], '', '&' );

			$response = wp_remote_get( $url, [ 'timeout' => $timeout ] );
			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				break; // wordpress.org cannot be reached: do not wait for the other requests
			}

			$data = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( ! is_array( $data ) ) {
				break;
			}

			foreach ( $chunk as $slug ) {
				if ( ! isset( $data[ $slug ] ) || ! is_array( $data[ $slug ] ) ) {
					continue;
				}

				$answers[ $slug ] = empty( $data[ $slug ]['slug'] ) ? false : $this->plugin_entry( $data[ $slug ] );
			}
		}

		return $answers;
	}

	/**
	 * The details kept for one plugin.
	 *
	 * @since 1.9.9
	 * @param array $info Plugin information from wordpress.org.
	 * @return array
	 */
	private function plugin_entry( array $info ) {
		$plugin = [
			'slug'       => $info['slug'],
			// Listed by the API, so it is on wordpress.org (closed plugins are not).
			'svn_exists' => 'yes',
		];

		foreach ( [ 'version', 'requires', 'tested', 'last_updated', 'rating', 'num_ratings', 'active_installs' ] as $key ) {
			if ( ! empty( $info[ $key ] ) && is_scalar( $info[ $key ] ) ) {
				$plugin[ $key ] = $info[ $key ];
			}
		}

		return $plugin;
	}

	/**
	 * Save fetched details.
	 *
	 * @since 1.9.9
	 * @param array         $answers Result of fetch().
	 * @param string[]|null $keep    If given, remove the plugins not in this list.
	 */
	private function store( array $answers, $keep = null ) {
		$saved = get_option( 'wplmi_plugin_api_data', [] );
		$data  = is_array( $saved ) ? $saved : [];

		foreach ( $answers as $slug => $plugin ) {
			if ( false === $plugin ) {
				unset( $data[ $slug ] );
			} else {
				$data[ $slug ] = $plugin;
			}
		}

		if ( is_array( $keep ) ) {
			$data = array_intersect_key( $data, array_flip( $keep ) );
		}

		if ( $data !== $saved ) {
			update_option( 'wplmi_plugin_api_data', $data, false );
		}
	}

	/**
	 * Remove the batches, status, lock and health check of the background queue
	 * used until 1.9.8.
	 *
	 * @since 1.9.9
	 */
	private function remove_old_queue() {
		global $wpdb;

		$queue = 'wp_' . self::queue_action( get_current_blog_id() );

		wp_clear_scheduled_hook( $queue . '_cron' );
		delete_site_option( $queue . '_status' );
		delete_site_transient( $queue . '_process_lock' );

		// Through delete_site_option(), so object caches forget them too.
		$like = $wpdb->esc_like( $queue . '_batch_' ) . '%';
		if ( is_multisite() ) {
			$keys = $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM {$wpdb->sitemeta} WHERE site_id = %d AND meta_key LIKE %s", get_current_network_id(), $like ) );
		} else {
			$keys = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $like ) );
		}

		foreach ( (array) $keys as $key ) {
			delete_site_option( $key );
		}
	}

	/**
	 * Append wordpress.org data (last update, ratings, tested up to) to the plugin row meta.
	 */
	public function display( $links, $file = '' ) {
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

		// The API gives "2025-01-07 4:58am GMT". strtotime() reads it as a UTC
		// timestamp, as WordPress does on its plugin details screen; the old
		// get_date_from_gmt() mixed UTC and site time (a day off near midnight)
		// and before WordPress 5.3 could not read it at all (January 1, 1970).
		$date = ! empty( $plugin['last_updated'] ) ? strtotime( (string) $plugin['last_updated'] ) : false;
		if ( $date ) {
			$diff = strtotime( '-1 year' );
			$fmt  = function_exists( 'wp_date' )
				? wp_date( get_option( 'date_format' ), $date )
				: date_i18n( get_option( 'date_format' ), $date + (int) round( (float) get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) );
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
	public function update_action( $upgrader_object = null, $options = [] ) {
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
	 *
	 * @param string $file Plugin basename.
	 * @return string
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
