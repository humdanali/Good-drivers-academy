<?php
/**
 * User management handler
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Users {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_post_gda_instructor_register', array($this, 'handle_instructor_registration'));
        add_action('admin_post_nopriv_gda_instructor_register', array($this, 'handle_instructor_registration'));
        add_action('admin_post_gda_approve_instructor', array($this, 'approve_instructor'));
        add_action('admin_post_gda_reset_password', array($this, 'reset_student_password'));
    }
    
    /**
     * Handle instructor registration
     */
    public function handle_instructor_registration() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['gda_instructor_register_nonce'], 'gda_instructor_register')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        // Sanitize form data
        $form_data = gda_sanitize_form_data($_POST);
        
        // Validate required fields
        $required_fields = array('first_name', 'last_name', 'email', 'phone', 'date_of_birth');
        foreach ($required_fields as $field) {
            if (empty($form_data[$field])) {
                wp_die(sprintf(__('Required field missing: %s', 'gda'), $field));
            }
        }
        
        // Check if email already exists
        if (email_exists($form_data['email'])) {
            wp_die(__('Email address already exists.', 'gda'));
        }
        
        // Create WordPress user
        $user_data = gda_create_wp_user(
            $form_data['email'],
            $form_data['first_name'],
            $form_data['last_name'],
            'gda_instructor_pending'
        );
        
        if (!$user_data) {
            wp_die(__('Failed to create user account.', 'gda'));
        }
        
        // Store additional instructor data
        $instructor_data = array(
            'phone' => $form_data['phone'],
            'date_of_birth' => $form_data['date_of_birth'],
            'street_address' => $form_data['street_address'],
            'city' => $form_data['city'],
            'state' => $form_data['state'],
            'zip_code' => $form_data['zip_code'],
            'drivers_license' => $form_data['drivers_license'],
            'license_state' => $form_data['license_state'],
            'years_experience' => $form_data['years_experience'],
            'teaching_experience' => $form_data['teaching_experience'],
            'education_level' => $form_data['education_level'],
            'certifications' => $form_data['certifications'],
            'availability' => $form_data['availability'],
            'previous_employers' => $form_data['previous_employers'],
            'why_interested' => $form_data['why_interested'],
            'criminal_history' => $form_data['criminal_history'],
            'license_suspended' => $form_data['license_suspended'],
            'additional_info' => $form_data['additional_info'],
            'application_date' => current_time('mysql')
        );
        
        // Store in user meta
        foreach ($instructor_data as $key => $value) {
            update_user_meta($user_data['user_id'], 'gda_instructor_' . $key, $value);
        }
        
        // Send admin notification
        $mail_handler = GDA_Mail::get_instance();
        $mail_handler->send_instructor_application_notification($user_data['user_id'], $form_data);
        
        // Send confirmation to instructor
        $mail_handler->send_instructor_application_confirmation($user_data['user_id'], $form_data);
        
        wp_redirect(home_url('/register-instructor/?success=1'));
        exit;
    }
    
    /**
     * Approve instructor
     */
    public function approve_instructor() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_approve_instructor'], 'gda_approve_instructor')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $user_id = intval($_POST['user_id']);
        
        if (!$user_id) {
            wp_die(__('Invalid user ID.', 'gda'));
        }
        
        $user = get_user_by('id', $user_id);
        if (!$user || $user->roles[0] !== 'gda_instructor_pending') {
            wp_die(__('User not found or not a pending instructor.', 'gda'));
        }
        
        // Change role to approved instructor
        $user->set_role('gda_instructor');
        
        // Send approval email
        $mail_handler = GDA_Mail::get_instance();
        $mail_handler->send_instructor_approval_notification($user_id);
        
        wp_redirect(admin_url('admin.php?page=gda-admin&action=instructors&approved=1'));
        exit;
    }
    
    /**
     * Reset student password
     */
    public function reset_student_password() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_reset_password'], 'gda_reset_password')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $user_id = intval($_POST['user_id']);
        
        if (!$user_id) {
            wp_die(__('Invalid user ID.', 'gda'));
        }
        
        $user = get_user_by('id', $user_id);
        if (!$user) {
            wp_die(__('User not found.', 'gda'));
        }
        
        // Generate new password
        $new_password = wp_generate_password(12, false);
        wp_set_password($new_password, $user_id);
        
        // Send password reset email
        $mail_handler = GDA_Mail::get_instance();
        $mail_handler->send_password_reset_email($user, $new_password);
        
        wp_redirect(admin_url('admin.php?page=gda-admin&action=view&id=' . $user_id . '&password_reset=1'));
        exit;
    }
    
    /**
     * Get pending instructors
     */
    public function get_pending_instructors() {
        $users = get_users(array(
            'role' => 'gda_instructor_pending',
            'orderby' => 'registered',
            'order' => 'DESC'
        ));
        
        return $users;
    }
    
    /**
     * Get approved instructors
     */
    public function get_approved_instructors() {
        $users = get_users(array(
            'role' => 'gda_instructor',
            'orderby' => 'registered',
            'order' => 'DESC'
        ));
        
        return $users;
    }
    
    /**
     * Get students
     */
    public function get_students($limit = 50, $offset = 0) {
        $users = get_users(array(
            'role' => 'gda_student',
            'number' => $limit,
            'offset' => $offset,
            'orderby' => 'registered',
            'order' => 'DESC'
        ));
        
        return $users;
    }
    
    /**
     * Get user by role
     */
    public function get_users_by_role($role, $limit = 50, $offset = 0) {
        return get_users(array(
            'role' => $role,
            'number' => $limit,
            'offset' => $offset,
            'orderby' => 'registered',
            'order' => 'DESC'
        ));
    }
    
    /**
     * Get user statistics
     */
    public function get_user_stats() {
        $stats = array();
        
        $stats['students'] = count(get_users(array('role' => 'gda_student')));
        $stats['instructors_pending'] = count(get_users(array('role' => 'gda_instructor_pending')));
        $stats['instructors_approved'] = count(get_users(array('role' => 'gda_instructor')));
        $stats['admins'] = count(get_users(array('role' => 'gda_admin')));
        
        return $stats;
    }
    
    /**
     * Get instructor data
     */
    public function get_instructor_data($user_id) {
        $data = array();
        
        $meta_keys = array(
            'phone', 'date_of_birth', 'street_address', 'city', 'state', 'zip_code',
            'drivers_license', 'license_state', 'years_experience', 'teaching_experience',
            'education_level', 'certifications', 'availability', 'previous_employers',
            'why_interested', 'criminal_history', 'license_suspended', 'additional_info',
            'application_date'
        );
        
        foreach ($meta_keys as $key) {
            $data[$key] = get_user_meta($user_id, 'gda_instructor_' . $key, true);
        }
        
        return $data;
    }
}
