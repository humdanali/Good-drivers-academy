<?php
/**
 * Handle course registrations
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Registrations {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_post_gda_register', array($this, 'handle_registration'));
        add_action('admin_post_nopriv_gda_register', array($this, 'handle_registration'));
    }
    
    /**
     * Handle registration form submission
     */
    public function handle_registration() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['gda_register_nonce'], 'gda_register')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        // Sanitize form data
        $form_data = gda_sanitize_form_data($_POST);
        $course_slug = sanitize_text_field($form_data['course_slug']);
        
        // Get course
        $course = gda_get_course($course_slug);
        if (!$course) {
            wp_die(__('Course not found.', 'gda'));
        }
        
        // Validate required fields
        $required_fields = array('first_name', 'last_name', 'email', 'date_of_birth');
        foreach ($required_fields as $field) {
            if (empty($form_data[$field])) {
                wp_die(sprintf(__('Required field missing: %s', 'gda'), $field));
            }
        }
        
        // Check if user is under 18
        $is_minor = gda_is_minor($form_data['date_of_birth']);
        
        // Handle signature uploads
        $student_signature_id = $this->handle_signature_upload('student_signature');
        $parent_signature_id = null;
        
        if ($is_minor) {
            $parent_signature_id = $this->handle_signature_upload('parent_signature');
            if (!$parent_signature_id) {
                wp_die(__('Parent signature is required for students under 18.', 'gda'));
            }
        }
        
        if (!$student_signature_id) {
            wp_die(__('Student signature is required.', 'gda'));
        }
        
        // Generate course number
        $course_number = gda_generate_course_number();
        
        // Prepare registration data
        $registration_data = array(
            'course_slug' => $course_slug,
            'course_number' => $course_number,
            'status' => 'pending',
            'data' => json_encode($form_data),
            'student_signature_id' => $student_signature_id,
            'parent_signature_id' => $parent_signature_id,
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'submitted_at' => current_time('mysql')
        );
        
        // Insert registration
        global $wpdb;
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        
        $result = $wpdb->insert($registrations_table, $registration_data);
        
        if ($result === false) {
            wp_die(__('Failed to create registration.', 'gda'));
        }
        
        $registration_id = $wpdb->insert_id;
        
        // Create Stripe checkout session if course has a price
        if ($course->price_cents > 0) {
            $stripe_handler = GDA_Stripe::get_instance();
            $checkout_url = $stripe_handler->create_checkout_session($registration_id, $course, $form_data);
            
            if ($checkout_url) {
                wp_redirect($checkout_url);
                exit;
            } else {
                wp_die(__('Failed to create payment session.', 'gda'));
            }
        } else {
            // Free course - mark as paid immediately
            $this->mark_registration_paid($registration_id);
            wp_redirect(home_url('/student-dashboard/?registered=1'));
            exit;
        }
    }
    
    /**
     * Handle signature file upload
     */
    private function handle_signature_upload($field_name) {
        if (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $file = $_FILES[$field_name];
        
        // Validate file type
        if (!gda_validate_signature_file($file)) {
            return null;
        }
        
        // Upload file
        $upload = wp_handle_upload($file, array('test_form' => false));
        
        if (isset($upload['error'])) {
            return null;
        }
        
        // Create attachment
        $attachment = array(
            'post_mime_type' => $upload['type'],
            'post_title' => sanitize_file_name($file['name']),
            'post_content' => '',
            'post_status' => 'inherit'
        );
        
        $attachment_id = wp_insert_attachment($attachment, $upload['file']);
        
        if (is_wp_error($attachment_id)) {
            return null;
        }
        
        // Generate attachment metadata
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attachment_data = wp_generate_attachment_metadata($attachment_id, $upload['file']);
        wp_update_attachment_metadata($attachment_id, $attachment_data);
        
        return $attachment_id;
    }
    
    /**
     * Mark registration as paid
     */
    public function mark_registration_paid($registration_id) {
        global $wpdb;
        
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        $registration = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$registrations_table} WHERE id = %d",
            $registration_id
        ));
        
        if (!$registration) {
            return false;
        }
        
        // Update registration status
        $wpdb->update(
            $registrations_table,
            array(
                'status' => 'paid',
                'paid_at' => current_time('mysql')
            ),
            array('id' => $registration_id)
        );
        
        // Create WordPress user if not exists
        $form_data = json_decode($registration->data, true);
        $user = gda_get_user_by_email($form_data['email']);
        
        if (!$user) {
            $user_data = gda_create_wp_user(
                $form_data['email'],
                $form_data['first_name'],
                $form_data['last_name'],
                'gda_student'
            );
            
            if ($user_data) {
                // Update registration with user ID
                $wpdb->update(
                    $registrations_table,
                    array('user_id' => $user_data['user_id']),
                    array('id' => $registration_id)
                );
                
                // Send welcome email
                $mail_handler = GDA_Mail::get_instance();
                $mail_handler->send_student_welcome_email($user_data, $form_data);
            }
        } else {
            // Update existing user registration
            $wpdb->update(
                $registrations_table,
                array('user_id' => $user->ID),
                array('id' => $registration_id)
            );
        }
        
        // Send admin notification
        $mail_handler = GDA_Mail::get_instance();
        $mail_handler->send_admin_registration_notification($registration_id);
        
        return true;
    }
    
    /**
     * Get user registrations
     */
    public function get_user_registrations($user_id = null) {
        global $wpdb;
        
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        $courses_table = $wpdb->prefix . 'gda_courses';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT r.*, c.title as course_title, c.price_cents 
             FROM {$registrations_table} r 
             LEFT JOIN {$courses_table} c ON r.course_slug = c.slug 
             WHERE r.user_id = %d 
             ORDER BY r.submitted_at DESC",
            $user_id
        ));
    }
    
    /**
     * Get all registrations (admin)
     */
    public function get_all_registrations($limit = 50, $offset = 0, $status = null) {
        global $wpdb;
        
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        $courses_table = $wpdb->prefix . 'gda_courses';
        
        $where_clause = '';
        if ($status) {
            $where_clause = $wpdb->prepare(" AND r.status = %s", $status);
        }
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT r.*, c.title as course_title, c.price_cents 
             FROM {$registrations_table} r 
             LEFT JOIN {$courses_table} c ON r.course_slug = c.slug 
             WHERE 1=1 {$where_clause}
             ORDER BY r.submitted_at DESC 
             LIMIT %d OFFSET %d",
            $limit,
            $offset
        ));
    }
    
    /**
     * Get registration count
     */
    public function get_registration_count($status = null) {
        global $wpdb;
        
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        
        if ($status) {
            return $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$registrations_table} WHERE status = %s",
                $status
            ));
        }
        
        return $wpdb->get_var("SELECT COUNT(*) FROM {$registrations_table}");
    }
}
