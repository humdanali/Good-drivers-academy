<?php
/**
 * Security features and reCAPTCHA
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Security {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_recaptcha_script'));
    }
    
    /**
     * Enqueue reCAPTCHA script
     */
    public function enqueue_recaptcha_script() {
        if (gda_get_setting('recaptcha_enabled', false)) {
            $site_key = gda_get_setting('recaptcha_site_key');
            if (!empty($site_key)) {
                wp_enqueue_script(
                    'gda-recaptcha',
                    'https://www.google.com/recaptcha/api.js',
                    array(),
                    null,
                    true
                );
            }
        }
    }
    
    /**
     * Render reCAPTCHA widget
     */
    public function render_recaptcha($container_id = 'gda-recaptcha') {
        if (!gda_get_setting('recaptcha_enabled', false)) {
            return '';
        }
        
        $site_key = gda_get_setting('recaptcha_site_key');
        if (empty($site_key)) {
            return '';
        }
        
        return sprintf(
            '<div id="%s" class="g-recaptcha" data-sitekey="%s"></div>',
            esc_attr($container_id),
            esc_attr($site_key)
        );
    }
    
    /**
     * Verify reCAPTCHA response
     */
    public function verify_recaptcha($response) {
        if (!gda_get_setting('recaptcha_enabled', false)) {
            return true;
        }
        
        $secret_key = gda_get_setting('recaptcha_secret_key');
        if (empty($secret_key)) {
            return false;
        }
        
        if (empty($response)) {
            return false;
        }
        
        $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
        $verify_data = array(
            'secret' => $secret_key,
            'response' => $response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        );
        
        $response = wp_remote_post($verify_url, array(
            'body' => $verify_data,
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            gda_log('reCAPTCHA verification failed: ' . $response->get_error_message(), 'error');
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);
        
        return isset($result['success']) && $result['success'] === true;
    }
    
    /**
     * Validate form submission
     */
    public function validate_form_submission($form_data, $required_fields = array()) {
        $errors = array();
        
        // Check required fields
        foreach ($required_fields as $field) {
            if (empty($form_data[$field])) {
                $errors[] = sprintf(__('Required field missing: %s', 'gda'), $field);
            }
        }
        
        // Validate email
        if (!empty($form_data['email']) && !is_email($form_data['email'])) {
            $errors[] = __('Invalid email address.', 'gda');
        }
        
        // Validate phone number (basic)
        if (!empty($form_data['phone'])) {
            $phone = preg_replace('/[^0-9]/', '', $form_data['phone']);
            if (strlen($phone) < 10) {
                $errors[] = __('Invalid phone number.', 'gda');
            }
        }
        
        // Validate date of birth
        if (!empty($form_data['date_of_birth'])) {
            $dob = DateTime::createFromFormat('m/d/Y', $form_data['date_of_birth']);
            if (!$dob || $dob > new DateTime()) {
                $errors[] = __('Invalid date of birth.', 'gda');
            }
        }
        
        // Validate file uploads
        if (!empty($_FILES)) {
            foreach ($_FILES as $field_name => $file) {
                if ($file['error'] === UPLOAD_ERR_OK) {
                    // Check file type
                    $allowed_types = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
                    $file_type = wp_check_filetype($file['name']);
                    
                    if (!in_array($file_type['type'], $allowed_types)) {
                        $errors[] = sprintf(__('Invalid file type for %s. Please upload an image file.', 'gda'), $field_name);
                    }
                    
                    // Check file size (5MB limit)
                    if ($file['size'] > 5 * 1024 * 1024) {
                        $errors[] = sprintf(__('File too large for %s. Maximum size is 5MB.', 'gda'), $field_name);
                    }
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Sanitize form data
     */
    public function sanitize_form_data($data) {
        $sanitized = array();
        
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = array_map('sanitize_text_field', $value);
            } else {
                // Different sanitization based on field type
                switch ($key) {
                    case 'email':
                        $sanitized[$key] = sanitize_email($value);
                        break;
                    case 'phone':
                    case 'home_phone':
                    case 'work_phone':
                    case 'cell_phone':
                        $sanitized[$key] = sanitize_text_field($value);
                        break;
                    case 'date_of_birth':
                    case 'starting_date':
                    case 'completion_date':
                        $sanitized[$key] = sanitize_text_field($value);
                        break;
                    case 'notes':
                    case 'why_interested':
                    case 'additional_info':
                    case 'previous_employers':
                        $sanitized[$key] = sanitize_textarea_field($value);
                        break;
                    default:
                        $sanitized[$key] = sanitize_text_field($value);
                }
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Check rate limiting
     */
    public function check_rate_limit($action, $limit = 5, $window = 3600) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = 'gda_rate_limit_' . $action . '_' . $ip;
        
        $attempts = get_transient($key);
        
        if ($attempts === false) {
            set_transient($key, 1, $window);
            return true;
        }
        
        if ($attempts >= $limit) {
            return false;
        }
        
        set_transient($key, $attempts + 1, $window);
        return true;
    }
    
    /**
     * Log security events
     */
    public function log_security_event($event, $details = array()) {
        $log_entry = array(
            'timestamp' => current_time('mysql'),
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'user_id' => get_current_user_id(),
            'event' => $event,
            'details' => $details
        );
        
        $log_data = get_option('gda_security_log', array());
        $log_data[] = $log_entry;
        
        // Keep only last 100 entries
        if (count($log_data) > 100) {
            $log_data = array_slice($log_data, -100);
        }
        
        update_option('gda_security_log', $log_data);
    }
    
    /**
     * Get security log
     */
    public function get_security_log($limit = 50) {
        $log_data = get_option('gda_security_log', array());
        return array_slice($log_data, -$limit);
    }
    
    /**
     * Check for suspicious activity
     */
    public function check_suspicious_activity() {
        $ip = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        
        // Check for common bot patterns
        $bot_patterns = array(
            'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget'
        );
        
        foreach ($bot_patterns as $pattern) {
            if (stripos($user_agent, $pattern) !== false) {
                $this->log_security_event('suspicious_user_agent', array(
                    'user_agent' => $user_agent,
                    'pattern' => $pattern
                ));
                return true;
            }
        }
        
        // Check for rapid requests
        if (!$this->check_rate_limit('general', 10, 60)) {
            $this->log_security_event('rate_limit_exceeded', array(
                'limit' => 10,
                'window' => 60
            ));
            return true;
        }
        
        return false;
    }
    
    /**
     * Generate secure nonce
     */
    public function generate_secure_nonce($action) {
        return wp_create_nonce($action);
    }
    
    /**
     * Verify secure nonce
     */
    public function verify_secure_nonce($nonce, $action) {
        return wp_verify_nonce($nonce, $action);
    }
    
    /**
     * Escape output
     */
    public function escape_output($value, $context = 'display') {
        switch ($context) {
            case 'url':
                return esc_url($value);
            case 'attr':
                return esc_attr($value);
            case 'html':
                return esc_html($value);
            case 'js':
                return esc_js($value);
            default:
                return esc_html($value);
        }
    }
    
    /**
     * Validate file upload
     */
    public function validate_file_upload($file, $allowed_types = array(), $max_size = 5242880) {
        $errors = array();
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = __('File upload error.', 'gda');
            return $errors;
        }
        
        // Check file size
        if ($file['size'] > $max_size) {
            $errors[] = sprintf(__('File too large. Maximum size is %s.', 'gda'), size_format($max_size));
        }
        
        // Check file type
        if (!empty($allowed_types)) {
            $file_type = wp_check_filetype($file['name']);
            if (!in_array($file_type['type'], $allowed_types)) {
                $errors[] = __('Invalid file type.', 'gda');
            }
        }
        
        // Check for malicious files
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $dangerous_extensions = array('php', 'phtml', 'php3', 'php4', 'php5', 'pl', 'py', 'jsp', 'asp', 'sh', 'cgi');
        
        if (in_array($file_extension, $dangerous_extensions)) {
            $errors[] = __('File type not allowed for security reasons.', 'gda');
        }
        
        return $errors;
    }
}
