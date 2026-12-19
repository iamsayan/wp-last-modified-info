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
		    	$value = get_author_posts_url( $author_id );
		    } elseif ( 'website' === $this->get_settings( 'url' ) ) {
		    	// Users without a website get their archive instead of an empty link.
		    	$value = get_the_author_meta( 'url', $author_id );
		    	if ( empty( $value ) ) {
		    		$value = get_author_posts_url( $author_id );
		    	}
		    } elseif ( user_can( (int) get_post_field( 'post_author', get_the_ID() ), 'list_users' ) ) {
		    	// Any author who can use Elementor can add this tag, so the e-mail of
		    	// the last editor is shown only on posts written by users who can see
		    	// e-mail addresses anyway (as for %author_email% in the shortcode).
                $value = 'mailto:' . get_the_author_meta( 'user_email', $author_id );
		    } else {
		    	$value = get_author_posts_url( $author_id );
		    }
        }
        
		return $value;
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