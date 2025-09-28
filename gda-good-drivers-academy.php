<?php
/**
 * Plugin Name: GDA Courses & Registration
 * Plugin URI: https://gooddriversacademy.com
 * Description: Complete Good Drivers Academy plugin with course registrations, Stripe integration, user management, and scheduling.
 * Version: 1.0.0
 * Author: Good Drivers Academy
 * Text Domain: gda
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('GDA_VERSION', '1.0.0');
define('GDA_PLUGIN_FILE', __FILE__);
define('GDA_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GDA_PLUGIN_URL', plugin_dir_url(__FILE__));
define('GDA_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Load Stripe library (placeholder for development)
require_once GDA_PLUGIN_DIR . 'vendor/stripe-php/init.php';

// Include required files
require_once GDA_PLUGIN_DIR . 'includes/helpers.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-activator.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-assets.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-settings.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-shortcodes.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-registrations.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-stripe.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-users.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-roster.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-btw.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-mail.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-security.php';
require_once GDA_PLUGIN_DIR . 'includes/class-gda-login.php';

/**
 * Main GDA Plugin Class
 */
class GDA_Good_Drivers_Academy {
    
    /**
     * Single instance of the plugin
     */
    private static $instance = null;
    
    /**
     * Get single instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        add_action('init', array($this, 'init'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        
        // Activation and deactivation hooks
        register_activation_hook(__FILE__, array('GDA_Activator', 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Initialize components
        $this->init_components();
    }
    
    /**
     * Initialize plugin
     */
    public function init() {
        // Initialize all components
        GDA_Assets::get_instance();
        GDA_Settings::get_instance();
        GDA_Shortcodes::get_instance();
        GDA_Registrations::get_instance();
        GDA_Stripe::get_instance();
        GDA_Users::get_instance();
        GDA_Roster::get_instance();
                    GDA_BTW::get_instance();
                    GDA_Mail::get_instance();
                    GDA_Security::get_instance();
                    GDA_Login::get_instance();
    }
    
    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain('gda', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    /**
     * Initialize components
     */
    private function init_components() {
        // Components are initialized in init() method
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Clean up if needed
        wp_clear_scheduled_hook('gda_daily_cleanup');
    }
}

// Initialize the plugin
function gda_init() {
    return GDA_Good_Drivers_Academy::get_instance();
}

// Start the plugin
gda_init();
