<?php
/**
 * Navigation partial - Sidebar and Topbar
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$current_user = wp_get_current_user();
$user_role = gda_get_current_user_role();
?>

<!-- Topbar -->
<div class="gda-topbar">
    <div class="gda-container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="mb-0">
                    <i class="bi bi-car-front me-2"></i>
                    <?php _e('Good Drivers Academy', 'gda'); ?>
                </h1>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="badge bg-light text-dark">
                    <?php echo esc_html(sprintf(__('Version %s', 'gda'), GDA_VERSION)); ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="gda-container">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="gda-sidebar">
                <h4 class="mb-3"><?php _e('Quick Links', 'gda'); ?></h4>
                
                <ul class="gda-nav">
                    <!-- Public Links -->
                    <li>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('courses'))); ?>">
                            <i class="bi bi-book me-2"></i>
                            <?php _e('Courses', 'gda'); ?>
                        </a>
                    </li>
                    
                    <!-- Registration Links -->
                    <li>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('register-drivers-ed'))); ?>">
                            <i class="bi bi-pencil-square me-2"></i>
                            <?php _e('Register - Drivers Ed', 'gda'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('register-dip'))); ?>">
                            <i class="bi bi-pencil-square me-2"></i>
                            <?php _e('Register - DIP', 'gda'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('register-safe-sober'))); ?>">
                            <i class="bi bi-pencil-square me-2"></i>
                            <?php _e('Register - Safe & Sober', 'gda'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('register-private-lesson'))); ?>">
                            <i class="bi bi-pencil-square me-2"></i>
                            <?php _e('Register - Private Lesson', 'gda'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('register-instructor'))); ?>">
                            <i class="bi bi-person-plus me-2"></i>
                            <?php _e('Register as Instructor', 'gda'); ?>
                        </a>
                    </li>
                    
                    <?php if (is_user_logged_in()): ?>
                        <!-- User-specific links -->
                        <?php if (in_array($user_role, array('gda_student', 'administrator'))): ?>
                        <li>
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('student-dashboard'))); ?>">
                                <i class="bi bi-person-circle me-2"></i>
                                <?php _e('Student Dashboard', 'gda'); ?>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array($user_role, array('gda_instructor', 'gda_admin', 'administrator'))): ?>
                        <li>
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('instructor-dashboard'))); ?>">
                                <i class="bi bi-person-badge me-2"></i>
                                <?php _e('Instructor Dashboard', 'gda'); ?>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php if (in_array($user_role, array('gda_admin', 'administrator'))): ?>
                        <li>
                            <a href="<?php echo esc_url(get_permalink(get_page_by_path('admin-dashboard'))); ?>">
                                <i class="bi bi-gear me-2"></i>
                                <?php _e('Admin Dashboard', 'gda'); ?>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <li>
                            <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                <?php _e('Logout', 'gda'); ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo esc_url(wp_login_url()); ?>">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                <?php _e('Login', 'gda'); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="gda-content">
