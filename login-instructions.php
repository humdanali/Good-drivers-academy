<?php
/**
 * Login instructions template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$login_handler = GDA_Login::get_instance();
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php _e('How to Login', 'gda'); ?></h2>
        <p class="lead"><?php _e('Choose your user type below to see login instructions.', 'gda'); ?></p>
    </div>
</div>

<div class="row">
    <!-- Student Login Instructions -->
    <div class="col-md-4 mb-4">
        <div class="gda-card h-100">
            <div class="gda-card-header">
                <h3 class="gda-card-title">
                    <i class="bi bi-person-fill me-2"></i>
                    <?php _e('Student Login', 'gda'); ?>
                </h3>
            </div>
            <div class="card-body">
                <h5><?php _e('How to Get Access:', 'gda'); ?></h5>
                <ol class="list-group list-group-numbered">
                    <li class="list-group-item"><?php _e('Register for a course', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Complete payment', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Check your email for login credentials', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Login with provided username/password', 'gda'); ?></li>
                </ol>
                
                <div class="mt-3">
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('courses'))); ?>" class="btn btn-gda-primary">
                        <?php _e('Register Now', 'gda'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Instructor Login Instructions -->
    <div class="col-md-4 mb-4">
        <div class="gda-card h-100">
            <div class="gda-card-header">
                <h3 class="gda-card-title">
                    <i class="bi bi-person-badge-fill me-2"></i>
                    <?php _e('Instructor Login', 'gda'); ?>
                </h3>
            </div>
            <div class="card-body">
                <h5><?php _e('How to Get Access:', 'gda'); ?></h5>
                <ol class="list-group list-group-numbered">
                    <li class="list-group-item"><?php _e('Register as instructor', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Wait for admin approval', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Receive approval email', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Login with your credentials', 'gda'); ?></li>
                </ol>
                
                <div class="mt-3">
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('register-instructor'))); ?>" class="btn btn-gda-primary">
                        <?php _e('Register as Instructor', 'gda'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Admin Login Instructions -->
    <div class="col-md-4 mb-4">
        <div class="gda-card h-100">
            <div class="gda-card-header">
                <h3 class="gda-card-title">
                    <i class="bi bi-shield-fill-check me-2"></i>
                    <?php _e('Admin Login', 'gda'); ?>
                </h3>
            </div>
            <div class="card-body">
                <h5><?php _e('How to Access:', 'gda'); ?></h5>
                <ol class="list-group list-group-numbered">
                    <li class="list-group-item"><?php _e('Use WordPress admin credentials', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Login at /wp-admin/', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Or use the login form below', 'gda'); ?></li>
                    <li class="list-group-item"><?php _e('Access GDA admin dashboard', 'gda'); ?></li>
                </ol>
                
                <div class="mt-3">
                    <a href="<?php echo esc_url(admin_url()); ?>" class="btn btn-gda-primary">
                        <?php _e('WordPress Admin', 'gda'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Login Form -->
<div class="row mt-5">
    <div class="col-md-6 mx-auto">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('Login Form', 'gda'); ?></h3>
            </div>
            <div class="card-body">
                <?php echo do_shortcode('[gda_login]'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Help Section -->
<div class="row mt-5">
    <div class="col-12">
        <div class="alert alert-info">
            <h4><i class="bi bi-question-circle me-2"></i><?php _e('Need Help?', 'gda'); ?></h4>
            <p><?php _e('If you\'re having trouble logging in:', 'gda'); ?></p>
            <ul>
                <li><?php _e('Check your email for login credentials', 'gda'); ?></li>
                <li><?php _e('Use the "Forgot Password" link if needed', 'gda'); ?></li>
                <li><?php _e('Contact support if you don\'t have an account yet', 'gda'); ?></li>
            </ul>
        </div>
    </div>
</div>
