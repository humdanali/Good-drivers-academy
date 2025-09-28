<?php
/**
 * Handle login functionality for GDA
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Login {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_login', array($this, 'handle_login_redirect'), 10, 2);
        add_action('wp_ajax_gda_reset_password', array($this, 'ajax_reset_password'));
        add_action('wp_ajax_nopriv_gda_reset_password', array($this, 'ajax_reset_password'));
    }
    
    /**
     * Initialize login functionality
     */
    public function init() {
        // Add login form shortcode
        add_shortcode('gda_login', array($this, 'login_shortcode'));
    }
    
    /**
     * Login form shortcode
     */
    public function login_shortcode($atts) {
        $atts = shortcode_atts(array(
            'redirect' => '',
            'show_register' => 'true'
        ), $atts);
        
        // If user is already logged in, show dashboard link
        if (is_user_logged_in()) {
            $user_role = gda_get_current_user_role();
            $dashboard_url = $this->get_dashboard_url($user_role);
            
            ob_start();
            ?>
            <div class="alert alert-success">
                <h4><?php _e('Already Logged In', 'gda'); ?></h4>
                <p><?php printf(__('Welcome back, %s!', 'gda'), wp_get_current_user()->first_name); ?></p>
                <a href="<?php echo esc_url($dashboard_url); ?>" class="btn btn-gda-primary">
                    <?php _e('Go to Dashboard', 'gda'); ?>
                </a>
            </div>
            <?php
            return ob_get_clean();
        }
        
        ob_start();
        ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="gda-card">
                    <div class="gda-card-header">
                        <h3 class="gda-card-title"><?php _e('Login to Your Account', 'gda'); ?></h3>
                    </div>
                    
                    <div class="card-body">
                        <?php
                        // Show login form
                        $this->render_login_form($atts['redirect']);
                        ?>
                        
                        <?php if ($atts['show_register'] === 'true'): ?>
                        <hr>
                        <div class="text-center">
                            <p><?php _e("Don't have an account?", 'gda'); ?></p>
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('courses'))); ?>" class="btn btn-outline-gda-primary">
                                <?php _e('Register for a Course', 'gda'); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Render login form
     */
    private function render_login_form($redirect = '') {
        $login_url = wp_login_url($redirect);
        $lost_password_url = wp_lostpassword_url($redirect);
        
        if (empty($redirect)) {
            $redirect = $this->get_default_redirect();
        }
        ?>
        <form method="post" action="<?php echo esc_url($login_url); ?>">
            <div class="mb-3">
                <label for="log" class="form-label"><?php _e('Username or Email', 'gda'); ?></label>
                <input type="text" class="form-control" id="log" name="log" required>
            </div>
            
            <div class="mb-3">
                <label for="pwd" class="form-label"><?php _e('Password', 'gda'); ?></label>
                <input type="password" class="form-control" id="pwd" name="pwd" required>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="rememberme" name="rememberme" value="forever">
                <label class="form-check-label" for="rememberme">
                    <?php _e('Remember Me', 'gda'); ?>
                </label>
            </div>
            
            <input type="hidden" name="redirect_to" value="<?php echo esc_url($redirect); ?>">
            
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-gda-primary">
                    <?php _e('Login', 'gda'); ?>
                </button>
            </div>
            
            <div class="text-center">
                <a href="<?php echo esc_url($lost_password_url); ?>" class="text-decoration-none">
                    <?php _e('Forgot Password?', 'gda'); ?>
                </a>
            </div>
        </form>
        <?php
    }
    
    /**
     * Handle login redirect based on user role
     */
    public function handle_login_redirect($user_login, $user) {
        $user_role = gda_get_current_user_role();
        $dashboard_url = $this->get_dashboard_url($user_role);
        
        if ($dashboard_url) {
            wp_redirect($dashboard_url);
            exit;
        }
    }
    
    /**
     * Get dashboard URL based on user role
     */
    private function get_dashboard_url($user_role) {
        switch ($user_role) {
            case 'gda_student':
                return get_permalink(get_page_by_path('student-dashboard'));
            case 'gda_instructor':
            case 'gda_instructor_pending':
                return get_permalink(get_page_by_path('instructor-dashboard'));
            case 'gda_admin':
            case 'administrator':
                return get_permalink(get_page_by_path('admin-dashboard'));
            default:
                return admin_url();
        }
    }
    
    /**
     * Get default redirect URL
     */
    private function get_default_redirect() {
        if (is_admin()) {
            return admin_url();
        }
        
        $user_role = gda_get_current_user_role();
        return $this->get_dashboard_url($user_role) ?: home_url();
    }
    
    /**
     * AJAX reset password
     */
    public function ajax_reset_password() {
        check_ajax_referer('gda_reset_password', 'nonce');
        
        $email = sanitize_email($_POST['email']);
        
        if (empty($email)) {
            wp_send_json_error(__('Email is required.', 'gda'));
        }
        
        $user = get_user_by('email', $email);
        if (!$user) {
            wp_send_json_error(__('User not found.', 'gda'));
        }
        
        // Generate reset key
        $key = get_password_reset_key($user);
        if (is_wp_error($key)) {
            wp_send_json_error(__('Unable to generate reset key.', 'gda'));
        }
        
        // Send reset email
        $reset_url = network_site_url("wp-login.php?action=rp&key=$key&login=" . rawurlencode($user->user_login), 'login');
        
        $subject = __('Password Reset - Good Drivers Academy', 'gda');
        $message = sprintf(
            __('Hi %s,\n\nYou requested a password reset. Click the link below to reset your password:\n\n%s\n\nIf you did not request this, please ignore this email.', 'gda'),
            $user->first_name,
            $reset_url
        );
        
        $sent = wp_mail($email, $subject, $message);
        
        if ($sent) {
            wp_send_json_success(__('Password reset email sent.', 'gda'));
        } else {
            wp_send_json_error(__('Failed to send reset email.', 'gda'));
        }
    }
    
    /**
     * Get user login instructions
     */
    public function get_login_instructions($user_type) {
        switch ($user_type) {
            case 'student':
                return array(
                    'title' => __('Student Login Instructions', 'gda'),
                    'steps' => array(
                        __('Complete course registration and payment', 'gda'),
                        __('Check your email for login credentials', 'gda'),
                        __('Use the provided username and password to login', 'gda'),
                        __('Access your dashboard at /student-dashboard/', 'gda')
                    )
                );
            case 'instructor':
                return array(
                    'title' => __('Instructor Login Instructions', 'gda'),
                    'steps' => array(
                        __('Register via /register-instructor/ form', 'gda'),
                        __('Wait for admin approval (you\'ll get an email)', 'gda'),
                        __('Once approved, use your credentials to login', 'gda'),
                        __('Access your dashboard at /instructor-dashboard/', 'gda')
                    )
                );
            case 'admin':
                return array(
                    'title' => __('Admin Login Instructions', 'gda'),
                    'steps' => array(
                        __('Use your WordPress admin credentials', 'gda'),
                        __('Login at /wp-admin/ or use login form', 'gda'),
                        __('Access GDA admin at /admin-dashboard/', 'gda'),
                        __('Or go to WordPress Admin → GDA', 'gda')
                    )
                );
        }
        
        return false;
    }
}
