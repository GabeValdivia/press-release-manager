<?php
/**
 * Plugin Name: Press Release Manager
 * Description: Custom press release post type with ACF fields and Elementor integration
 * Version: 1.0.0
 * Author:  TopFireMedia
 * Author URI: https://topfiremedia.com/
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class PressReleaseManagerPro {

    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('elementor/widgets/register', array($this, 'register_elementor_widgets'));
    }

    public function init() {
        $this->register_post_type();
        // Removed register_taxonomies() call - no more categories or source taxonomy

        if (function_exists('acf_add_local_field_group')) {
            $this->register_acf_fields();
        }
    }

    public function register_post_type() {
        $labels = array(
            'name' => 'Press Releases',
            'singular_name' => 'Press Release',
            'menu_name' => 'Press Releases',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Press Release',
            'edit_item' => 'Edit Press Release',
            'new_item' => 'New Press Release',
            'view_item' => 'View Press Release',
            'search_items' => 'Search Press Releases',
            'not_found' => 'No press releases found',
            'not_found_in_trash' => 'No press releases found in Trash'
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-media-document',
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt','author'),
            'show_in_rest' => true,
            // Remove taxonomies from supports
            'taxonomies' => array(), // Empty array to remove any taxonomy associations
        );

        register_post_type('press_release', $args);
    }

    // REMOVED: register_taxonomies() method entirely
    // No more categories or source taxonomy

    public function register_acf_fields() {
        acf_add_local_field_group(array(
            'key' => 'group_prm_fields',
            'title' => 'Press Release Details',
            'fields' => array(
                array(
                    'key' => 'field_prm_external_url',
                    'label' => 'External Article URL',
                    'name' => 'external_url',
                    'type' => 'url',
                    'required' => 1,
                ),
                array(
                    'key' => 'field_prm_source_name',
                    'label' => 'Source Name',
                    'name' => 'source_name',
                    'type' => 'text',
                    'instructions' => 'Enter the source/publication name for this press release',
                ),
                array(
                    'key' => 'field_prm_release_date',
                    'label' => 'Release Date',
                    'name' => 'release_date',
                    'type' => 'date_picker',
                    'display_format' => 'd/m/Y',
                    'return_format' => 'Y-m-d',
                ),
                array(
                    'key' => 'field_prm_featured',
                    'label' => 'Featured Release',
                    'name' => 'featured_release',
                    'type' => 'true_false',
                    'default_value' => 0,
                )
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'press_release',
                    ),
                ),
            ),
        ));
    }

    public function register_elementor_widgets($widgets_manager) {
        // Check if Elementor is installed and activated
        if (!did_action('elementor/loaded')) {
            return;
        }

        // Check if widget file exists before including
        $widget_file = plugin_dir_path(__FILE__) . 'includes/elementor-prm-widget.php';
        if (file_exists($widget_file)) {
            require_once $widget_file;

            // Check if class exists before registering
            if (class_exists('Elementor_PRM_Widget')) {
                $widgets_manager->register(new \Elementor_PRM_Widget());
            }
        }
    }
}

// Initialize the plugin
new PressReleaseManagerPro();
