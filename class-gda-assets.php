<?php
/**
 * Handle plugin assets (CSS, JS, fonts)
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Assets {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_head', array($this, 'add_google_fonts'));
    }
    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        // Ensure jQuery is loaded
        wp_enqueue_script('jquery');
        
        // Bootstrap 5.3 CSS
        wp_enqueue_style(
            'bootstrap',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
            array(),
            '5.3.0'
        );
        
        // Bootstrap Icons
        wp_enqueue_style(
            'bootstrap-icons',
            'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css',
            array(),
            '1.10.0'
        );
        
        // Plugin CSS
        wp_enqueue_style(
            'gda-style',
            GDA_PLUGIN_URL . 'assets/css/gda.css',
            array('bootstrap'),
            GDA_VERSION
        );
        
        // Bootstrap 5.3 JS
        wp_enqueue_script(
            'bootstrap',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
            array(),
            '5.3.0',
            true
        );
        
        // Plugin JS
        wp_enqueue_script(
            'gda-script',
            GDA_PLUGIN_URL . 'assets/js/gda.js',
            array('jquery', 'bootstrap'),
            GDA_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script('gda-script', 'gda_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('gda_nonce'),
            'strings' => array(
                'copy_success' => __('Copied to clipboard!', 'gda'),
                'copy_error' => __('Failed to copy', 'gda'),
                'confirm_delete' => __('Are you sure you want to delete this registration?', 'gda'),
                'loading' => __('Loading...', 'gda')
            )
        ));
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on GDA admin pages
        if (strpos($hook, 'gda') === false) {
            return;
        }
        
        // Ensure jQuery is loaded
        wp_enqueue_script('jquery');
        
        // Bootstrap 5.3 CSS
        wp_enqueue_style(
            'bootstrap',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
            array(),
            '5.3.0'
        );
        
        // Bootstrap Icons
        wp_enqueue_style(
            'bootstrap-icons',
            'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css',
            array(),
            '1.10.0'
        );
        
        // Plugin CSS
        wp_enqueue_style(
            'gda-admin-style',
            GDA_PLUGIN_URL . 'assets/css/gda.css',
            array('bootstrap'),
            GDA_VERSION
        );
        
        // Bootstrap 5.3 JS
        wp_enqueue_script(
            'bootstrap',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
            array(),
            '5.3.0',
            true
        );
        
        // Plugin JS
        wp_enqueue_script(
            'gda-admin-script',
            GDA_PLUGIN_URL . 'assets/js/gda.js',
            array('jquery', 'bootstrap'),
            GDA_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script('gda-admin-script', 'gda_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('gda_nonce'),
            'strings' => array(
                'copy_success' => __('Copied to clipboard!', 'gda'),
                'copy_error' => __('Failed to copy', 'gda'),
                'confirm_delete' => __('Are you sure you want to delete this registration?', 'gda'),
                'loading' => __('Loading...', 'gda')
            )
        ));
    }
    
    /**
     * Add Google Fonts
     */
    public function add_google_fonts() {
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
        echo '<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">';
    }
}
