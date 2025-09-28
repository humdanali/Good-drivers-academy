<?php
/**
 * Courses listing template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;
$courses_table = $wpdb->prefix . 'gda_courses';
$courses = $wpdb->get_results("SELECT * FROM {$courses_table} WHERE active = 1 ORDER BY title");
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php _e('Available Courses', 'gda'); ?></h2>
        <p class="lead"><?php _e('Choose from our comprehensive driver education programs designed to help you become a safe and responsible driver.', 'gda'); ?></p>
    </div>
</div>

<div class="row">
    <?php foreach ($courses as $course): ?>
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="gda-card h-100">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php echo esc_html($course->title); ?></h3>
            </div>
            
            <div class="card-body">
                <div class="text-center mb-3">
                    <h4 class="text-gda-primary">
                        <?php echo gda_format_currency($course->price_cents); ?>
                    </h4>
                </div>
                
                <div class="d-grid">
                    <?php
                    $register_url = get_permalink(get_page_by_path('register-' . str_replace('_', '-', $course->slug)));
                    ?>
                    <a href="<?php echo esc_url($register_url); ?>" class="btn btn-gda-primary">
                        <i class="bi bi-pencil-square me-2"></i>
                        <?php _e('Register Now', 'gda'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-info">
            <h5><?php _e('Need Help Choosing?', 'gda'); ?></h5>
            <p class="mb-0">
                <?php _e('Our experienced staff can help you choose the right course for your needs. Contact us for personalized guidance.', 'gda'); ?>
            </p>
        </div>
    </div>
</div>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav-end.php'; ?>
