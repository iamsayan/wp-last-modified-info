<?php
/**
 * Shows post modified time.
 *
 * @since      1.7.0
 * @package    WP Last Modified Info
 * @subpackage Wplmi\Core\Elementor\Modules
 * @author     Sayan Datta <iamsayan@protonmail.com>
 */

namespace Wplmi\Core\Elementor\Modules;

use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module;

defined( 'ABSPATH' ) || exit;

/**
 * Elementor dynamic tag: post modified time.
 */
Class ModifiedTime extends Tag {

    use DateTagTrait;

    public function get_name() {
        return 'wplmi-modified-time';
    }
    
    public function get_title() {
        return __( 'Last Modified Time', 'wp-last-modified-info' );
    }
    
    public function get_group() {
        return 'wplmi-module';
    }
    
    public function get_categories() {
        return [ Module::TEXT_CATEGORY ];
    }
    
    protected function register_controls() {
        $this->add_control(
            'schema',
            [
                'label'   => __( 'Schema Markup', 'wp-last-modified-info' ),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'yes' => __( 'Yes', 'wp-last-modified-info' ),
                    'no'  => __( 'No', 'wp-last-modified-info' ),
                ],
                'default' => 'yes',
            ]
        );
    
        $this->add_control(
            'format',
            [
                'label'   => __( 'Time Format', 'wp-last-modified-info' ),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'default' => __( 'Default', 'wp-last-modified-info' ),
                    'g:i a'   => date_i18n( 'g:i a' ),
                    'g:i A'   => date_i18n( 'g:i A' ),
                    'H:i'     => date_i18n( 'H:i' ),
                    'human'   => __( 'Human Readable', 'wp-last-modified-info' ),
                    'custom'  => __( 'Custom', 'wp-last-modified-info' ),
                ],
                'default' => 'default',
            ]
        );
    
        $this->add_control(
            'custom_format',
            [
                'label'       => __( 'Custom Format', 'wp-last-modified-info' ),
                'default'     => '',
                'description' => $this->format_help(),
                'condition'   => [
                    'format' => 'custom',
                ],
            ]
        );
    }
    
    public function render() {
        if ( 'human' === $this->get_settings( 'format' ) ) {
            /* translators: %s: Human readable date/time. */
            $value = sprintf( __( '%s ago', 'wp-last-modified-info' ), human_time_diff( (int) get_post_modified_time( 'U' ), current_time( 'U' ) ) );
        } else {
            // An empty format would print nothing; fall back to the site's time format.
            $format = $this->get_selected_format();
            $value  = get_post_modified_time( $format ? $format : get_option( 'time_format' ), false, null, true );
        }

        $this->print_value( (string) $value );
    }
}
