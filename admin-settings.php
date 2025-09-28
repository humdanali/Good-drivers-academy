<?php
/**
 * Admin settings page template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$settings = gda_get_all_settings();
?>

<div class="wrap">
    <h1><?php _e('GDA Settings', 'gda'); ?></h1>
    
    <?php if (isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('Settings saved successfully!', 'gda'); ?></p>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('gda_save_settings', 'gda_settings_nonce'); ?>
        <input type="hidden" name="action" value="gda_save_settings">
        
        <div class="nav-tab-wrapper">
            <a href="#stripe" class="nav-tab nav-tab-active"><?php _e('Stripe', 'gda'); ?></a>
            <a href="#smtp" class="nav-tab"><?php _e('SMTP', 'gda'); ?></a>
            <a href="#recaptcha" class="nav-tab"><?php _e('reCAPTCHA', 'gda'); ?></a>
            <a href="#branding" class="nav-tab"><?php _e('Branding', 'gda'); ?></a>
        </div>
        
        <!-- Stripe Settings -->
        <div id="stripe" class="tab-content">
            <h2><?php _e('Stripe Payment Settings', 'gda'); ?></h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('Test Mode', 'gda'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="stripe_test_mode" value="1" 
                                   <?php checked($settings['stripe_test_mode'] ?? true); ?>>
                            <?php _e('Enable test mode', 'gda'); ?>
                        </label>
                        <p class="description"><?php _e('Use test keys for development and testing.', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Test Publishable Key', 'gda'); ?></th>
                    <td>
                        <input type="text" name="stripe_publishable_test" class="regular-text" 
                               value="<?php echo esc_attr($settings['stripe_publishable_test'] ?? ''); ?>">
                        <p class="description"><?php _e('Your Stripe test publishable key (pk_test_...)', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Test Secret Key', 'gda'); ?></th>
                    <td>
                        <input type="password" name="stripe_secret_test" class="regular-text" 
                               value="<?php echo esc_attr($settings['stripe_secret_test'] ?? ''); ?>">
                        <p class="description"><?php _e('Your Stripe test secret key (sk_test_...)', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Test Webhook Secret', 'gda'); ?></th>
                    <td>
                        <input type="password" name="stripe_webhook_secret_test" class="regular-text" 
                               value="<?php echo esc_attr($settings['stripe_webhook_secret_test'] ?? ''); ?>">
                        <p class="description"><?php _e('Your Stripe test webhook secret (whsec_...)', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Live Publishable Key', 'gda'); ?></th>
                    <td>
                        <input type="text" name="stripe_publishable_live" class="regular-text" 
                               value="<?php echo esc_attr($settings['stripe_publishable_live'] ?? ''); ?>">
                        <p class="description"><?php _e('Your Stripe live publishable key (pk_live_...)', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Live Secret Key', 'gda'); ?></th>
                    <td>
                        <input type="password" name="stripe_secret_live" class="regular-text" 
                               value="<?php echo esc_attr($settings['stripe_secret_live'] ?? ''); ?>">
                        <p class="description"><?php _e('Your Stripe live secret key (sk_live_...)', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Live Webhook Secret', 'gda'); ?></th>
                    <td>
                        <input type="password" name="stripe_webhook_secret_live" class="regular-text" 
                               value="<?php echo esc_attr($settings['stripe_webhook_secret_live'] ?? ''); ?>">
                        <p class="description"><?php _e('Your Stripe live webhook secret (whsec_...)', 'gda'); ?></p>
                    </td>
                </tr>
            </table>
            
            <div class="notice notice-info">
                <p><strong><?php _e('Webhook URL:', 'gda'); ?></strong> <code><?php echo home_url('/?gda_stripe_webhook=1'); ?></code></p>
                <p><?php _e('Configure this URL in your Stripe dashboard under Webhooks.', 'gda'); ?></p>
            </div>
        </div>
        
        <!-- SMTP Settings -->
        <div id="smtp" class="tab-content" style="display: none;">
            <h2><?php _e('SMTP Email Settings', 'gda'); ?></h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('SMTP Host', 'gda'); ?></th>
                    <td>
                        <input type="text" name="smtp_host" class="regular-text" 
                               value="<?php echo esc_attr($settings['smtp_host'] ?? ''); ?>">
                        <p class="description"><?php _e('Your SMTP server hostname', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('SMTP Port', 'gda'); ?></th>
                    <td>
                        <input type="number" name="smtp_port" class="small-text" 
                               value="<?php echo esc_attr($settings['smtp_port'] ?? 587); ?>">
                        <p class="description"><?php _e('Usually 587 for TLS or 465 for SSL', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('SMTP Username', 'gda'); ?></th>
                    <td>
                        <input type="text" name="smtp_username" class="regular-text" 
                               value="<?php echo esc_attr($settings['smtp_username'] ?? ''); ?>">
                        <p class="description"><?php _e('Your SMTP username', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('SMTP Password', 'gda'); ?></th>
                    <td>
                        <input type="password" name="smtp_password" class="regular-text" 
                               value="<?php echo esc_attr($settings['smtp_password'] ?? ''); ?>">
                        <p class="description"><?php _e('Your SMTP password', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('From Name', 'gda'); ?></th>
                    <td>
                        <input type="text" name="smtp_from_name" class="regular-text" 
                               value="<?php echo esc_attr($settings['smtp_from_name'] ?? get_bloginfo('name')); ?>">
                        <p class="description"><?php _e('Name to use as sender', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('From Email', 'gda'); ?></th>
                    <td>
                        <input type="email" name="smtp_from_email" class="regular-text" 
                               value="<?php echo esc_attr($settings['smtp_from_email'] ?? get_option('admin_email')); ?>">
                        <p class="description"><?php _e('Email address to use as sender', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Encryption', 'gda'); ?></th>
                    <td>
                        <select name="smtp_encryption">
                            <option value="none" <?php selected($settings['smtp_encryption'] ?? 'tls', 'none'); ?>><?php _e('None', 'gda'); ?></option>
                            <option value="ssl" <?php selected($settings['smtp_encryption'] ?? 'tls', 'ssl'); ?>><?php _e('SSL', 'gda'); ?></option>
                            <option value="tls" <?php selected($settings['smtp_encryption'] ?? 'tls', 'tls'); ?>><?php _e('TLS', 'gda'); ?></option>
                        </select>
                        <p class="description"><?php _e('Encryption method for SMTP', 'gda'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        
        <!-- reCAPTCHA Settings -->
        <div id="recaptcha" class="tab-content" style="display: none;">
            <h2><?php _e('reCAPTCHA Settings', 'gda'); ?></h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('Enable reCAPTCHA', 'gda'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="recaptcha_enabled" value="1" 
                                   <?php checked($settings['recaptcha_enabled'] ?? false); ?>>
                            <?php _e('Enable reCAPTCHA on forms', 'gda'); ?>
                        </label>
                        <p class="description"><?php _e('Add reCAPTCHA protection to registration forms', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Site Key', 'gda'); ?></th>
                    <td>
                        <input type="text" name="recaptcha_site_key" class="regular-text" 
                               value="<?php echo esc_attr($settings['recaptcha_site_key'] ?? ''); ?>">
                        <p class="description"><?php _e('Your reCAPTCHA site key', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Secret Key', 'gda'); ?></th>
                    <td>
                        <input type="password" name="recaptcha_secret_key" class="regular-text" 
                               value="<?php echo esc_attr($settings['recaptcha_secret_key'] ?? ''); ?>">
                        <p class="description"><?php _e('Your reCAPTCHA secret key', 'gda'); ?></p>
                    </td>
                </tr>
            </table>
            
            <div class="notice notice-info">
                <p><?php _e('Get your reCAPTCHA keys from', 'gda'); ?> <a href="https://www.google.com/recaptcha/admin" target="_blank"><?php _e('Google reCAPTCHA', 'gda'); ?></a></p>
            </div>
        </div>
        
        <!-- Branding Settings -->
        <div id="branding" class="tab-content" style="display: none;">
            <h2><?php _e('Branding Settings', 'gda'); ?></h2>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('Official Default Name', 'gda'); ?></th>
                    <td>
                        <input type="text" name="official_default_name" class="regular-text" 
                               value="<?php echo esc_attr($settings['official_default_name'] ?? ''); ?>">
                        <p class="description"><?php _e('Default name for school official signatures', 'gda'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Enable Official Signature Field', 'gda'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="enable_official_signature" value="1" 
                                   <?php checked($settings['enable_official_signature'] ?? true); ?>>
                            <?php _e('Show official signature field in forms', 'gda'); ?>
                        </label>
                        <p class="description"><?php _e('Allow admins to upload official signatures', 'gda'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        
        <?php submit_button(__('Save Settings', 'gda')); ?>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    $('.nav-tab').click(function(e) {
        e.preventDefault();
        
        $('.nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');
        
        $('.tab-content').hide();
        $($(this).attr('href')).show();
    });
});
</script>

<style>
.tab-content {
    margin-top: 20px;
}

.nav-tab-wrapper {
    margin-bottom: 0;
}

.form-table th {
    width: 200px;
}
</style>
