<?php
/**
 * Handle plugin shortcodes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Shortcodes {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_shortcode('gda_courses', array($this, 'courses_shortcode'));
        add_shortcode('gda_register', array($this, 'register_shortcode'));
        add_shortcode('gda_dashboard', array($this, 'dashboard_shortcode'));
        add_shortcode('gda_instructor_register', array($this, 'instructor_register_shortcode'));
        add_shortcode('gda_login_instructions', array($this, 'login_instructions_shortcode'));
    }
    
    /**
     * Courses shortcode
     */
    public function courses_shortcode($atts) {
        $atts = shortcode_atts(array(), $atts);
        
        ob_start();
        include GDA_PLUGIN_DIR . 'templates/courses.php';
        return ob_get_clean();
    }
    
    /**
     * Register shortcode
     */
    public function register_shortcode($atts) {
        $atts = shortcode_atts(array(
            'course' => ''
        ), $atts);
        
        if (empty($atts['course'])) {
            return '<div class="alert alert-danger">' . __('Course not specified.', 'gda') . '</div>';
        }
        
        $course = gda_get_course($atts['course']);
        if (!$course) {
            return '<div class="alert alert-danger">' . __('Course not found.', 'gda') . '</div>';
        }
        
        ob_start();
        
        // Include appropriate form template
        $template_file = GDA_PLUGIN_DIR . 'templates/form-' . $atts['course'] . '.php';
        if (file_exists($template_file)) {
            include $template_file;
        } else {
            echo '<div class="alert alert-danger">' . __('Registration form not found.', 'gda') . '</div>';
            echo '<p>Looking for: ' . esc_html($template_file) . '</p>';
        }
        
        return ob_get_clean();
    }
    
    /**
     * Dashboard shortcode
     */
    public function dashboard_shortcode($atts) {
        $atts = shortcode_atts(array(
            'role' => 'student'
        ), $atts);
        
        if (!is_user_logged_in()) {
            return '<div class="alert alert-warning">' . __('Please log in to access your dashboard.', 'gda') . '</div>';
        }
        
        $current_user = wp_get_current_user();
        $user_role = gda_get_current_user_role();
        
        // Check if user has appropriate role
        $allowed_roles = array('gda_student', 'gda_instructor', 'gda_admin', 'administrator');
        if (!in_array($user_role, $allowed_roles)) {
            return '<div class="alert alert-danger">' . __('You do not have permission to access this dashboard.', 'gda') . '</div>';
        }
        
        ob_start();
        
        // Include appropriate dashboard template
        switch ($atts['role']) {
            case 'student':
                include GDA_PLUGIN_DIR . 'templates/dashboard-student.php';
                break;
            case 'instructor':
                include GDA_PLUGIN_DIR . 'templates/dashboard-instructor.php';
                break;
            case 'admin':
                include GDA_PLUGIN_DIR . 'templates/dashboard-admin.php';
                break;
            default:
                echo '<div class="alert alert-danger">' . __('Invalid dashboard role.', 'gda') . '</div>';
        }
        
        return ob_get_clean();
    }
    
    /**
     * Instructor register shortcode
     */
    public function instructor_register_shortcode($atts) {
        $atts = shortcode_atts(array(), $atts);
        
        ob_start();
        include GDA_PLUGIN_DIR . 'templates/instructor-register.php';
        return ob_get_clean();
    }
    
    /**
     * Login instructions shortcode
     */
    public function login_instructions_shortcode($atts) {
        $atts = shortcode_atts(array(), $atts);
        
        ob_start();
        include GDA_PLUGIN_DIR . 'templates/login-instructions.php';
        return ob_get_clean();
    }
}
