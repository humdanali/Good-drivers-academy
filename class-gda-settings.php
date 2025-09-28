<?php
/**
 * Plugin settings page
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Settings {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'init_settings'));
        add_action('admin_post_gda_save_settings', array($this, 'save_settings'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('GDA Settings', 'gda'),
            __('GDA', 'gda'),
            'gda_manage',
            'gda-settings',
            array($this, 'settings_page'),
            'dashicons-car',
            30
        );
        
        add_submenu_page(
            'gda-settings',
            __('Settings', 'gda'),
            __('Settings', 'gda'),
            'gda_manage',
            'gda-settings',
            array($this, 'settings_page')
        );
    }
    
    /**
     * Initialize settings
     */
    public function init_settings() {
        register_setting('gda_settings', 'gda_settings');
    }
    
    /**
     * Settings page
     */
    public function settings_page() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'gda'));
        }
        
        $settings = gda_get_all_settings();
        
        include GDA_PLUGIN_DIR . 'templates/admin-settings.php';
    }
    
    /**
     * Save settings
     */
    public function save_settings() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have sufficient permissions to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_settings_nonce'], 'gda_save_settings')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $settings = array();
        
        // Stripe settings
        $settings['stripe_test_mode'] = isset($_POST['stripe_test_mode']) ? 1 : 0;
        $settings['stripe_publishable_test'] = sanitize_text_field($_POST['stripe_publishable_test']);
        $settings['stripe_secret_test'] = sanitize_text_field($_POST['stripe_secret_test']);
        $settings['stripe_webhook_secret_test'] = sanitize_text_field($_POST['stripe_webhook_secret_test']);
        $settings['stripe_publishable_live'] = sanitize_text_field($_POST['stripe_publishable_live']);
        $settings['stripe_secret_live'] = sanitize_text_field($_POST['stripe_secret_live']);
        $settings['stripe_webhook_secret_live'] = sanitize_text_field($_POST['stripe_webhook_secret_live']);
        
        // SMTP settings
        $settings['smtp_host'] = sanitize_text_field($_POST['smtp_host']);
        $settings['smtp_port'] = intval($_POST['smtp_port']);
        $settings['smtp_username'] = sanitize_text_field($_POST['smtp_username']);
        $settings['smtp_password'] = sanitize_text_field($_POST['smtp_password']);
        $settings['smtp_from_name'] = sanitize_text_field($_POST['smtp_from_name']);
        $settings['smtp_from_email'] = sanitize_email($_POST['smtp_from_email']);
        $settings['smtp_encryption'] = sanitize_text_field($_POST['smtp_encryption']);
        
        // reCAPTCHA settings
        $settings['recaptcha_enabled'] = isset($_POST['recaptcha_enabled']) ? 1 : 0;
        $settings['recaptcha_site_key'] = sanitize_text_field($_POST['recaptcha_site_key']);
        $settings['recaptcha_secret_key'] = sanitize_text_field($_POST['recaptcha_secret_key']);
        
        // Branding settings
        $settings['official_default_name'] = sanitize_text_field($_POST['official_default_name']);
        $settings['enable_official_signature'] = isset($_POST['enable_official_signature']) ? 1 : 0;
        
        update_option('gda_settings', $settings);
        
        wp_redirect(admin_url('admin.php?page=gda-settings&updated=1'));
        exit;
    }
}
