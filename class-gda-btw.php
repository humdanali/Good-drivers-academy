<?php
/**
 * Behind the Wheel scheduling handler
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_BTW {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_post_gda_request_btw', array($this, 'handle_btw_request'));
        add_action('admin_post_gda_approve_btw', array($this, 'approve_btw_slot'));
        add_action('admin_post_gda_decline_btw', array($this, 'decline_btw_slot'));
        add_action('admin_post_gda_cancel_btw', array($this, 'cancel_btw_slot'));
        add_action('admin_post_gda_create_btw_slot', array($this, 'create_btw_slot'));
    }
    
    /**
     * Handle BTW slot request
     */
    public function handle_btw_request() {
        if (!is_user_logged_in()) {
            wp_die(__('You must be logged in to request a BTW slot.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_request_btw'], 'gda_request_btw')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $user_id = get_current_user_id();
        $start_dt = sanitize_text_field($_POST['start_dt']);
        $end_dt = sanitize_text_field($_POST['end_dt']);
        $location = sanitize_text_field($_POST['location']);
        $mode = sanitize_text_field($_POST['mode']);
        $notes = sanitize_textarea_field($_POST['notes']);
        
        // Validate required fields
        if (empty($start_dt) || empty($end_dt) || empty($location)) {
            wp_die(__('Please fill in all required fields.', 'gda'));
        }
        
        // Validate date format and future date
        $start_date = DateTime::createFromFormat('Y-m-d H:i', $start_dt);
        $end_date = DateTime::createFromFormat('Y-m-d H:i', $end_dt);
        
        if (!$start_date || !$end_date) {
            wp_die(__('Invalid date format.', 'gda'));
        }
        
        if ($start_date < new DateTime()) {
            wp_die(__('Start date must be in the future.', 'gda'));
        }
        
        if ($end_date <= $start_date) {
            wp_die(__('End time must be after start time.', 'gda'));
        }
        
        // Create BTW slot request
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        $slot_data = array(
            'instructor_user_id' => 0, // Will be assigned by admin
            'start_dt' => $start_dt,
            'end_dt' => $end_dt,
            'location' => $location,
            'mode' => $mode,
            'assigned_registration_id' => null,
            'status' => 'open',
            'created_at' => current_time('mysql')
        );
        
        $result = $wpdb->insert($btw_slots_table, $slot_data);
        
        if ($result === false) {
            wp_die(__('Failed to create BTW slot request.', 'gda'));
        }
        
        $slot_id = $wpdb->insert_id;
        
        // Store request notes in meta
        update_option('gda_btw_request_' . $slot_id, array(
            'user_id' => $user_id,
            'notes' => $notes,
            'requested_at' => current_time('mysql')
        ));
        
        // Send notification emails
        $mail_handler = GDA_Mail::get_instance();
        $mail_handler->send_btw_request_notification($slot_id, $user_id);
        
        wp_redirect(home_url('/student-dashboard/?btw_requested=1'));
        exit;
    }
    
    /**
     * Approve BTW slot
     */
    public function approve_btw_slot() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_approve_btw'], 'gda_approve_btw')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $slot_id = intval($_POST['slot_id']);
        $instructor_id = intval($_POST['instructor_id']);
        
        if (!$slot_id || !$instructor_id) {
            wp_die(__('Invalid slot or instructor ID.', 'gda'));
        }
        
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        // Update slot
        $result = $wpdb->update(
            $btw_slots_table,
            array(
                'instructor_user_id' => $instructor_id,
                'status' => 'booked'
            ),
            array('id' => $slot_id)
        );
        
        if ($result === false) {
            wp_die(__('Failed to approve BTW slot.', 'gda'));
        }
        
        // Get request details
        $request_data = get_option('gda_btw_request_' . $slot_id);
        if ($request_data) {
            // Send approval notification
            $mail_handler = GDA_Mail::get_instance();
            $mail_handler->send_btw_approval_notification($slot_id, $request_data['user_id']);
        }
        
        wp_redirect(admin_url('admin.php?page=gda-admin&action=btw&approved=1'));
        exit;
    }
    
    /**
     * Decline BTW slot
     */
    public function decline_btw_slot() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_decline_btw'], 'gda_decline_btw')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $slot_id = intval($_POST['slot_id']);
        $reason = sanitize_textarea_field($_POST['reason']);
        
        if (!$slot_id) {
            wp_die(__('Invalid slot ID.', 'gda'));
        }
        
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        // Update slot status
        $result = $wpdb->update(
            $btw_slots_table,
            array('status' => 'cancelled'),
            array('id' => $slot_id)
        );
        
        if ($result === false) {
            wp_die(__('Failed to decline BTW slot.', 'gda'));
        }
        
        // Get request details
        $request_data = get_option('gda_btw_request_' . $slot_id);
        if ($request_data) {
            // Send decline notification
            $mail_handler = GDA_Mail::get_instance();
            $mail_handler->send_btw_decline_notification($slot_id, $request_data['user_id'], $reason);
        }
        
        wp_redirect(admin_url('admin.php?page=gda-admin&action=btw&declined=1'));
        exit;
    }
    
    /**
     * Cancel BTW slot
     */
    public function cancel_btw_slot() {
        if (!is_user_logged_in()) {
            wp_die(__('You must be logged in to cancel a BTW slot.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_cancel_btw'], 'gda_cancel_btw')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $slot_id = intval($_POST['slot_id']);
        $reason = sanitize_textarea_field($_POST['reason']);
        
        if (!$slot_id) {
            wp_die(__('Invalid slot ID.', 'gda'));
        }
        
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        // Get slot details
        $slot = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$btw_slots_table} WHERE id = %d",
            $slot_id
        ));
        
        if (!$slot) {
            wp_die(__('BTW slot not found.', 'gda'));
        }
        
        // Check if cancellation is within 24 hours
        $start_time = new DateTime($slot->start_dt);
        $now = new DateTime();
        $hours_until_start = $now->diff($start_time)->h + ($now->diff($start_time)->days * 24);
        
        $cancellation_fee = 0;
        if ($hours_until_start < 24) {
            $cancellation_fee = 5000; // $50.00 in cents
        }
        
        // Update slot status
        $result = $wpdb->update(
            $btw_slots_table,
            array('status' => 'cancelled'),
            array('id' => $slot_id)
        );
        
        if ($result === false) {
            wp_die(__('Failed to cancel BTW slot.', 'gda'));
        }
        
        // Handle cancellation fee
        if ($cancellation_fee > 0) {
            $stripe_handler = GDA_Stripe::get_instance();
            $checkout_url = $stripe_handler->create_cancellation_fee_session($slot_id, $cancellation_fee);
            
            if ($checkout_url) {
                wp_redirect($checkout_url);
                exit;
            }
        }
        
        // Send cancellation notification
        $mail_handler = GDA_Mail::get_instance();
        $mail_handler->send_btw_cancellation_notification($slot_id, get_current_user_id(), $reason);
        
        wp_redirect(home_url('/student-dashboard/?btw_cancelled=1'));
        exit;
    }
    
    /**
     * Create BTW slot (admin)
     */
    public function create_btw_slot() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_create_btw_slot'], 'gda_create_btw_slot')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $instructor_id = intval($_POST['instructor_id']);
        $start_dt = sanitize_text_field($_POST['start_dt']);
        $end_dt = sanitize_text_field($_POST['end_dt']);
        $location = sanitize_text_field($_POST['location']);
        $mode = sanitize_text_field($_POST['mode']);
        
        // Validate required fields
        if (empty($instructor_id) || empty($start_dt) || empty($end_dt) || empty($location)) {
            wp_die(__('Please fill in all required fields.', 'gda'));
        }
        
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        $slot_data = array(
            'instructor_user_id' => $instructor_id,
            'start_dt' => $start_dt,
            'end_dt' => $end_dt,
            'location' => $location,
            'mode' => $mode,
            'assigned_registration_id' => null,
            'status' => 'open',
            'created_at' => current_time('mysql')
        );
        
        $result = $wpdb->insert($btw_slots_table, $slot_data);
        
        if ($result === false) {
            wp_die(__('Failed to create BTW slot.', 'gda'));
        }
        
        wp_redirect(admin_url('admin.php?page=gda-admin&action=btw&created=1'));
        exit;
    }
    
    /**
     * Get BTW slots
     */
    public function get_btw_slots($filters = array()) {
        global $wpdb;
        
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        $users_table = $wpdb->prefix . 'users';
        
        $where_conditions = array('1=1');
        $where_values = array();
        
        // Status filter
        if (!empty($filters['status'])) {
            $where_conditions[] = 's.status = %s';
            $where_values[] = $filters['status'];
        }
        
        // Instructor filter
        if (!empty($filters['instructor_id'])) {
            $where_conditions[] = 's.instructor_user_id = %d';
            $where_values[] = $filters['instructor_id'];
        }
        
        // Date range filter
        if (!empty($filters['date_from'])) {
            $where_conditions[] = 's.start_dt >= %s';
            $where_values[] = $filters['date_from'] . ' 00:00:00';
        }
        
        if (!empty($filters['date_to'])) {
            $where_conditions[] = 's.start_dt <= %s';
            $where_values[] = $filters['date_to'] . ' 23:59:59';
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $sql = "SELECT s.*, u.display_name as instructor_name, u.user_email as instructor_email
                FROM {$btw_slots_table} s 
                LEFT JOIN {$users_table} u ON s.instructor_user_id = u.ID 
                WHERE {$where_clause}
                ORDER BY s.start_dt ASC";
        
        if (!empty($where_values)) {
            $sql = $wpdb->prepare($sql, $where_values);
        }
        
        return $wpdb->get_results($sql);
    }
    
    /**
     * Get user's BTW slots
     */
    public function get_user_btw_slots($user_id = null) {
        if (!$user_id) {
            $user_id = get_current_user_id();
        }
        
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$btw_slots_table} 
             WHERE instructor_user_id = %d 
             ORDER BY start_dt ASC",
            $user_id
        ));
    }
    
    /**
     * Get available BTW slots
     */
    public function get_available_btw_slots() {
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        return $wpdb->get_results(
            "SELECT * FROM {$btw_slots_table} 
             WHERE status = 'open' 
             AND start_dt > NOW() 
             ORDER BY start_dt ASC"
        );
    }
    
    /**
     * Check if cancellation fee applies
     */
    public function get_cancellation_fee($slot_id) {
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        
        $slot = $wpdb->get_row($wpdb->prepare(
            "SELECT start_dt FROM {$btw_slots_table} WHERE id = %d",
            $slot_id
        ));
        
        if (!$slot) {
            return 0;
        }
        
        $start_time = new DateTime($slot->start_dt);
        $now = new DateTime();
        $hours_until_start = $now->diff($start_time)->h + ($now->diff($start_time)->days * 24);
        
        return $hours_until_start < 24 ? 5000 : 0; // $50.00 in cents
    }
}
