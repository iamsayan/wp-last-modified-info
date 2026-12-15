<?php
/**
 * Shows post modified date.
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
 * Elementor dynamic tag: post modified date.
 */
Class ModifiedDate extends Tag {

    use DateTagTrait;

    public function get_name() {
        return 'wplmi-modified-date';
    }
    
    public function get_title() {
        return __( 'Last Modified Date', 'wp-last-modified-info' );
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
                'label'   => __( 'Date Format', 'wp-last-modified-info' ),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'default' => __( 'Default', 'wp-last-modified-info' ),
                    'F j, Y'  => date_i18n( 'F j, Y' ),
                    'Y-m-d'   => date_i18n( 'Y-m-d' ),
                    'm/d/Y'   => date_i18n( 'm/d/Y' ),
                    'd/m/Y'   => date_i18n( 'd/m/Y' ),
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
        // Read the date directly: get_the_modified_date() returns nothing when the
        // "Hide from Search Engines" setting (Display tab) hides the theme's dates,
        // but the plugin's own outputs, like the time tag, still show it.
        $format = $this->get_selected_format();
        $this->print_value( (string) get_post_modified_time( '' !== $format ? $format : get_option( 'date_format' ), false, null, true ) );
    }
}
