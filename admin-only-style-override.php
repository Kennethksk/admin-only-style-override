<?php
/*
Plugin Name: Admin-Only Color Override
Plugin URI: https://woodupp.com
Description: Overrides primary color for admin users only - for testing
Version: 1.0
Author: Kenneth Kristensen @ woodupp
Author URI: https://woodupp.com
Text Domain: admin-color-override
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

define('ADMIN_STYLE_OVERRIDE_PLUGIN_URL', plugins_url('', __FILE__));
define('ADMIN_STYLE_OVERRIDE_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('ADMIN_STYLE_OVERRIDE_PLUGIN_LANG', dirname(plugin_basename(__FILE__)) . '/languages');

class Admin_Style_Override {
    /**
     * Construct method.
     */
    public function __construct() {
        $this->setup_hooks();
    }

    /**
     * Setup hooks.
     *
     * @return void
     */
    public function setup_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('enqueue_block_editor_assets', array($this, 'prevent_styles_in_editor'));
    }

    /**
     * Enqueue styles for admin users only.
     */
    public function enqueue_styles() {
        //current_user_can('administrator') && 
        if (!is_admin() && !is_customize_preview()) {
            wp_enqueue_style('admin-style-override', ADMIN_STYLE_OVERRIDE_PLUGIN_URL . '/assets/style.css', array(), '1.0');
        }
    }

    /**
     * Prevent styles from loading in the block editor.
     */
    public function prevent_styles_in_editor() {
        wp_dequeue_style('admin-style-override');
    }

    /**
     * Initializes the plugin.
     *
     * @return Admin_Style_Override
     */
    public static function init() {
        static $instance = null;
        if (null === $instance) {
            $instance = new self();
        }
        return $instance;
    }
}

Admin_Style_Override::init();