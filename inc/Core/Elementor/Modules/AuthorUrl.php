<?php
/**
 * Shows modified author url.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Elementor\Modules
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Elementor\Modules;

use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module;

defined( 'ABSPATH' ) || exit;

/**
 * Elementor dynamic tag: last modified author URL (archive, website or email).
 */
Class AuthorUrl extends Data_Tag {

    public function get_name() {
        return 'wplmi-modified-author-url';
    }
    
    public function get_title() {
        return __( 'Last Modified Author URL', 'wp-last-modified-info' );
    }
    
    public function get_group() {
        return 'wplmi-module';
    }
    
    public function get_categories() {
        return [ Module::URL_CATEGORY ];
    }
    
    public function get_value( array $options = [] ) {
        $value = '';
        $author_id = get_post_meta( get_the_ID(), '_edit_last', true );

		if ( $author_id ) {
		    if ( 'archive' === $this->get_settings( 'url' ) ) {
		    	$value = $this->archive_url( $author_id );
		    } elseif ( 'website' === $this->get_settings( 'url' ) ) {
		    	// Users without a website get their archive instead of an empty link.
		    	$value = get_the_author_meta( 'url', $author_id );
		    	if ( empty( $value ) ) {
		    		$value = $this->archive_url( $author_id );
		    	}
		    } elseif ( user_can( (int) get_post_field( 'post_author', get_the_ID() ), 'list_users' ) ) {
		    	// Any author who can use Elementor can add this tag, so the e-mail of
		    	// the last editor is shown only on posts written by users who can see
		    	// e-mail addresses anyway (as for %author_email% in the shortcode).
                $value = 'mailto:' . get_the_author_meta( 'user_email', $author_id );
		    } else {
		    	$value = $this->archive_url( $author_id );
		    }
        }
        
		return $value;
	}

	/**
	 * Author archive of a user who has published posts, else the current post.
	 *
	 * The archive address contains the user's login-based nicename, so it is not
	 * shown for an editor who never published anything.
	 *
	 * @since 1.9.10
	 * @param int $author_id User ID.
	 * @return string
	 */
	private function archive_url( $author_id ) {
		if ( count_user_posts( (int) $author_id, array_values( get_post_types( [ 'public' => true ] ) ), true ) > 0 ) {
			return get_author_posts_url( (int) $author_id );
		}

		return (string) get_permalink();
	}

    protected function register_controls() {
		$this->add_control(
			'url',
			[
				'label'   => __( 'URL', 'wp-last-modified-info' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'archive',
				'options' => [
					'archive' => __( 'Author Archive', 'wp-last-modified-info' ),
                    'website' => __( 'Author Website', 'wp-last-modified-info' ),
                    'email'   => __( 'Author Email', 'wp-last-modified-info' ),
				],
			]
		);
	}
}