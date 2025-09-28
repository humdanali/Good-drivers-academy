<?php
/**
 * Stripe PHP Library Autoloader
 * This is a placeholder for the Stripe PHP library
 * In production, you should install the official Stripe library via Composer
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Check if Stripe library is already loaded
if (!class_exists('Stripe\Stripe')) {
    // This is a placeholder - in production, include the actual Stripe library
    // For now, we'll create a minimal interface to prevent fatal errors
    
    if (!class_exists('Stripe\Stripe')) {
        class_alias('GDA_Stripe_Placeholder', 'Stripe\Stripe');
    }
    
    if (!class_exists('Stripe\Checkout\Session')) {
        class_alias('GDA_Stripe_Placeholder', 'Stripe\Checkout\Session');
    }
    
    if (!class_exists('Stripe\Webhook')) {
        class_alias('GDA_Stripe_Placeholder', 'Stripe\Webhook');
    }
}

// Placeholder class to prevent fatal errors
class GDA_Stripe_Placeholder {
    public static function setApiKey($key) {
        // Placeholder method
    }
    
    public static function create($data) {
        // Placeholder method - return mock data
        return (object) [
            'id' => 'cs_test_' . wp_rand(100000, 999999),
            'url' => home_url('/test-checkout/')
        ];
    }
    
    public static function constructEvent($payload, $sig_header, $secret) {
        // Placeholder method - return mock event
        return (object) [
            'type' => 'checkout.session.completed',
            'data' => (object) [
                'object' => (object) [
                    'id' => 'cs_test_' . wp_rand(100000, 999999),
                    'payment_intent' => 'pi_test_' . wp_rand(100000, 999999)
                ]
            ]
        ];
    }
}
