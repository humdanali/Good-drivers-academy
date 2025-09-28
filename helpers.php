<?php
/**
 * Helper functions for GDA plugin
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Calculate age from date of birth
 */
function gda_calculate_age($dob) {
    if (empty($dob)) {
        return 0;
    }
    
    $dob_date = DateTime::createFromFormat('m/d/Y', $dob);
    if (!$dob_date) {
        return 0;
    }
    
    $today = new DateTime();
    $age = $today->diff($dob_date);
    return $age->y;
}

/**
 * Generate random course number
 */
function gda_generate_course_number() {
    return 'GDA' . date('Y') . str_pad(wp_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

/**
 * Check if user is under 18
 */
function gda_is_minor($dob) {
    return gda_calculate_age($dob) < 18;
}

/**
 * Format currency
 */
function gda_format_currency($cents) {
    return '$' . number_format($cents / 100, 2);
}

/**
 * Get course by slug
 */
function gda_get_course($slug) {
    global $wpdb;
    
    $table = $wpdb->prefix . 'gda_courses';
    return $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$table} WHERE slug = %s",
        $slug
    ));
}

/**
 * Get registration by ID
 */
function gda_get_registration($id) {
    global $wpdb;
    
    $table = $wpdb->prefix . 'gda_registrations';
    return $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$table} WHERE id = %d",
        $id
    ));
}

/**
 * Get user by email
 */
function gda_get_user_by_email($email) {
    return get_user_by('email', $email);
}

/**
 * Create WordPress user
 */
function gda_create_wp_user($email, $first_name, $last_name, $role = 'gda_student') {
    $username = sanitize_user($first_name . '_' . $last_name . '_' . wp_rand(100, 999));
    
    // Ensure username is unique
    $original_username = $username;
    $counter = 1;
    while (username_exists($username)) {
        $username = $original_username . $counter;
        $counter++;
    }
    
    $password = wp_generate_password(12, false);
    
    $user_id = wp_create_user($username, $password, $email);
    
    if (!is_wp_error($user_id)) {
        // Update user meta
        update_user_meta($user_id, 'first_name', $first_name);
        update_user_meta($user_id, 'last_name', $last_name);
        
        // Set role
        $user = new WP_User($user_id);
        $user->set_role($role);
        
        return array(
            'user_id' => $user_id,
            'username' => $username,
            'password' => $password
        );
    }
    
    return false;
}

/**
 * Get course options for select
 */
function gda_get_course_options() {
    global $wpdb;
    
    $table = $wpdb->prefix . 'gda_courses';
    $courses = $wpdb->get_results("SELECT * FROM {$table} WHERE active = 1 ORDER BY title");
    
    $options = array();
    foreach ($courses as $course) {
        $options[$course->slug] = $course->title . ' - ' . gda_format_currency($course->price_cents);
    }
    
    return $options;
}

/**
 * Sanitize form data
 */
function gda_sanitize_form_data($data) {
    $sanitized = array();
    
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $sanitized[$key] = array_map('sanitize_text_field', $value);
        } else {
            $sanitized[$key] = sanitize_text_field($value);
        }
    }
    
    return $sanitized;
}

/**
 * Get current user role
 */
function gda_get_current_user_role() {
    $user = wp_get_current_user();
    if (empty($user->roles)) {
        return false;
    }
    
    return $user->roles[0];
}

/**
 * Check if user can manage GDA
 */
function gda_can_manage() {
    return current_user_can('gda_manage') || current_user_can('administrator');
}

/**
 * Get registration status badge class
 */
function gda_get_status_badge_class($status) {
    switch ($status) {
        case 'paid':
            return 'badge-paid';
        case 'pending':
            return 'badge-pending';
        default:
            return 'badge-secondary';
    }
}

/**
 * Format date for display
 */
function gda_format_date($date, $format = 'M j, Y') {
    if (empty($date)) {
        return '';
    }
    
    $date_obj = DateTime::createFromFormat('Y-m-d H:i:s', $date);
    if (!$date_obj) {
        return $date;
    }
    
    return $date_obj->format($format);
}

/**
 * Get file extension
 */
function gda_get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Validate file type for signatures
 */
function gda_validate_signature_file($file) {
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
    $extension = gda_get_file_extension($file['name']);
    
    return in_array($extension, $allowed_types);
}

/**
 * Get signature URL
 */
function gda_get_signature_url($attachment_id) {
    if (empty($attachment_id)) {
        return '';
    }
    
    return wp_get_attachment_url($attachment_id);
}

/**
 * Log debug information
 */
function gda_log($message, $level = 'info') {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        error_log('[GDA ' . strtoupper($level) . '] ' . $message);
    }
}

/**
 * Get plugin settings
 */
function gda_get_setting($key, $default = '') {
    $settings = get_option('gda_settings', array());
    return isset($settings[$key]) ? $settings[$key] : $default;
}

/**
 * Update plugin settings
 */
function gda_update_setting($key, $value) {
    $settings = get_option('gda_settings', array());
    $settings[$key] = $value;
    update_option('gda_settings', $settings);
}

/**
 * Get all plugin settings
 */
function gda_get_all_settings() {
    return get_option('gda_settings', array());
}

/**
 * Check if Stripe test mode is enabled
 */
function gda_is_stripe_test_mode() {
    return gda_get_setting('stripe_test_mode', true);
}

/**
 * Get Stripe publishable key
 */
function gda_get_stripe_publishable_key() {
    $test_mode = gda_is_stripe_test_mode();
    $key = $test_mode ? 'stripe_publishable_test' : 'stripe_publishable_live';
    return gda_get_setting($key, '');
}

/**
 * Get Stripe secret key
 */
function gda_get_stripe_secret_key() {
    $test_mode = gda_is_stripe_test_mode();
    $key = $test_mode ? 'stripe_secret_test' : 'stripe_secret_live';
    return gda_get_setting($key, '');
}

/**
 * Get Stripe webhook secret
 */
function gda_get_stripe_webhook_secret() {
    $test_mode = gda_is_stripe_test_mode();
    $key = $test_mode ? 'stripe_webhook_secret_test' : 'stripe_webhook_secret_live';
    return gda_get_setting($key, '');
}
