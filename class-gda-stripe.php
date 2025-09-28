<?php
/**
 * Stripe integration handler
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Stripe {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('init', array($this, 'handle_webhook'));
        add_action('admin_post_gda_mark_paid_manual', array($this, 'handle_manual_payment'));
    }
    
    /**
     * Create Stripe checkout session
     */
    public function create_checkout_session($registration_id, $course, $form_data) {
        $publishable_key = gda_get_stripe_publishable_key();
        $secret_key = gda_get_stripe_secret_key();
        
        if (empty($secret_key)) {
            gda_log('Stripe secret key not configured', 'error');
            return false;
        }
        
        // Create Stripe checkout session via API
        $api_url = gda_is_stripe_test_mode() 
            ? 'https://api.stripe.com/v1/checkout/sessions'
            : 'https://api.stripe.com/v1/checkout/sessions';
        
        $success_url = home_url('/student-dashboard/?payment=success&registration=' . $registration_id);
        $cancel_url = home_url('/courses/?payment=cancelled');
        
        $post_data = array(
            'payment_method_types[]' => 'card',
            'line_items[0][price_data][currency]' => 'usd',
            'line_items[0][price_data][product_data][name]' => $course->title,
            'line_items[0][price_data][unit_amount]' => $course->price_cents,
            'line_items[0][quantity]' => 1,
            'mode' => 'payment',
            'success_url' => $success_url,
            'cancel_url' => $cancel_url,
            'metadata[registration_id]' => $registration_id,
            'metadata[course_slug]' => $course->slug,
            'metadata[course_number]' => $form_data['course_number'] ?? '',
        );
        
        $response = wp_remote_post($api_url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $secret_key,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ),
            'body' => http_build_query($post_data),
            'timeout' => 30,
        ));
        
        if (is_wp_error($response)) {
            gda_log('Stripe API request failed: ' . $response->get_error_message(), 'error');
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['error'])) {
            gda_log('Stripe API error: ' . $data['error']['message'], 'error');
            return false;
        }
        
        if (!isset($data['url'])) {
            gda_log('Stripe checkout session created but no URL returned', 'error');
            return false;
        }
        
        // Store session ID in database
        global $wpdb;
        $payments_table = $wpdb->prefix . 'gda_payments';
        
        $wpdb->insert($payments_table, array(
            'registration_id' => $registration_id,
            'stripe_session_id' => $data['id'],
            'amount_cents' => $course->price_cents,
            'currency' => 'usd',
            'mode' => gda_is_stripe_test_mode() ? 'test' : 'live',
            'status' => 'pending',
            'created_at' => current_time('mysql')
        ));
        
        return $data['url'];
    }
    
    /**
     * Handle Stripe webhook
     */
    public function handle_webhook() {
        if (!isset($_GET['gda_stripe_webhook']) || $_GET['gda_stripe_webhook'] !== '1') {
            return;
        }
        
        $payload = file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $webhook_secret = gda_get_stripe_webhook_secret();
        
        // Verify webhook signature
        if (!$this->verify_webhook_signature($payload, $sig_header, $webhook_secret)) {
            gda_log('Webhook signature verification failed', 'error');
            http_response_code(400);
            exit;
        }
        
        $event = json_decode($payload, true);
        
        if (!$event || !isset($event['type'])) {
            gda_log('Invalid webhook payload', 'error');
            http_response_code(400);
            exit;
        }
        
        // Handle the event
        switch ($event['type']) {
            case 'checkout.session.completed':
                $this->handle_checkout_session_completed($event['data']['object']);
                break;
            default:
                gda_log('Unhandled event type: ' . $event['type'], 'info');
        }
        
        http_response_code(200);
        exit;
    }
    
    /**
     * Verify webhook signature
     */
    private function verify_webhook_signature($payload, $sig_header, $webhook_secret) {
        if (empty($webhook_secret)) {
            return true; // Skip verification if no secret configured
        }
        
        $elements = explode(',', $sig_header);
        $signature_data = array();
        
        foreach ($elements as $element) {
            $parts = explode('=', $element, 2);
            if (count($parts) === 2) {
                $signature_data[$parts[0]] = $parts[1];
            }
        }
        
        if (!isset($signature_data['t']) || !isset($signature_data['v1'])) {
            return false;
        }
        
        $expected_signature = hash_hmac('sha256', $signature_data['t'] . '.' . $payload, $webhook_secret);
        
        return hash_equals($expected_signature, $signature_data['v1']);
    }
    
    /**
     * Handle checkout session completed
     */
    private function handle_checkout_session_completed($session) {
        global $wpdb;
        
        $payments_table = $wpdb->prefix . 'gda_payments';
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        
        // Find payment record
        $payment = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$payments_table} WHERE stripe_session_id = %s",
            $session['id']
        ));
        
        if (!$payment) {
            gda_log('Payment record not found for session: ' . $session['id'], 'error');
            return;
        }
        
        // Update payment record
        $wpdb->update(
            $payments_table,
            array(
                'stripe_payment_intent' => $session['payment_intent'] ?? '',
                'status' => 'completed'
            ),
            array('id' => $payment->id)
        );
        
        // Mark registration as paid
        $registrations_handler = GDA_Registrations::get_instance();
        $registrations_handler->mark_registration_paid($payment->registration_id);
        
        gda_log('Payment completed for registration: ' . $payment->registration_id, 'info');
    }
    
    /**
     * Handle manual payment marking
     */
    public function handle_manual_payment() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_mark_paid_manual'], 'gda_mark_paid_manual')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $registration_id = intval($_POST['registration_id']);
        
        if (!$registration_id) {
            wp_die(__('Invalid registration ID.', 'gda'));
        }
        
        // Check if already paid
        global $wpdb;
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        $registration = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$registrations_table} WHERE id = %d",
            $registration_id
        ));
        
        if (!$registration) {
            wp_die(__('Registration not found.', 'gda'));
        }
        
        if ($registration->status === 'paid') {
            wp_die(__('Registration is already paid.', 'gda'));
        }
        
        // Mark as paid
        $registrations_handler = GDA_Registrations::get_instance();
        $result = $registrations_handler->mark_registration_paid($registration_id);
        
        if ($result) {
            // Create manual payment record
            $payments_table = $wpdb->prefix . 'gda_payments';
            $wpdb->insert($payments_table, array(
                'registration_id' => $registration_id,
                'amount_cents' => 0, // Manual payment
                'currency' => 'usd',
                'mode' => 'manual',
                'status' => 'completed',
                'created_at' => current_time('mysql')
            ));
            
            wp_redirect(admin_url('admin.php?page=gda-admin&action=view&id=' . $registration_id . '&marked=paid'));
        } else {
            wp_die(__('Failed to mark registration as paid.', 'gda'));
        }
    }
    
    /**
     * Get payment methods for admin
     */
    public function get_payment_methods() {
        return array(
            'stripe' => __('Stripe', 'gda'),
            'manual' => __('Manual Payment', 'gda'),
            'cash' => __('Cash', 'gda'),
            'check' => __('Check', 'gda')
        );
    }
    
    /**
     * Create payment record
     */
    public function create_payment_record($registration_id, $amount_cents, $method = 'manual', $notes = '') {
        global $wpdb;
        
        $payments_table = $wpdb->prefix . 'gda_payments';
        
        return $wpdb->insert($payments_table, array(
            'registration_id' => $registration_id,
            'amount_cents' => $amount_cents,
            'currency' => 'usd',
            'mode' => $method,
            'status' => 'completed',
            'created_at' => current_time('mysql')
        ));
    }
}
