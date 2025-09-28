<?php
/**
 * Private Driving Lesson registration form
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$course = gda_get_course('private-lesson');
if (!$course) {
    echo '<div class="alert alert-danger">' . __('Course not found.', 'gda') . '</div>';
    return;
}
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php echo esc_html($course->title); ?></h2>
        <p class="lead"><?php _e('Complete the form below to register for Private Driving Lessons.', 'gda'); ?></p>
    </div>
</div>

<form class="gda-form" method="post" enctype="multipart/form-data">
    <?php wp_nonce_field('gda_register', 'gda_register_nonce'); ?>
    <input type="hidden" name="action" value="gda_register">
    <input type="hidden" name="course_slug" value="<?php echo esc_attr($course->slug); ?>">
    
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Student Information', 'gda'); ?></h4>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="first_name" class="form-label"><?php _e('First Name', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="middle_name" class="form-label"><?php _e('Full Middle Name', 'gda'); ?></label>
                            <input type="text" class="form-control" id="middle_name" name="middle_name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="last_name" class="form-label"><?php _e('Last Name', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="street_address" class="form-label"><?php _e('Street Address', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="street_address" name="street_address" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="apt_number" class="form-label"><?php _e('Apt #', 'gda'); ?></label>
                            <input type="text" class="form-control" id="apt_number" name="apt_number">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="zip_code" class="form-label"><?php _e('Zip Code', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="zip_code" name="zip_code" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="city" class="form-label"><?php _e('City', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="city" name="city" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="county" class="form-label"><?php _e('County', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="county" name="county" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="state" class="form-label"><?php _e('State', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="state" name="state" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="zip_code" class="form-label"><?php _e('Zip', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="zip_code" name="zip_code" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="home_phone" class="form-label"><?php _e('Home Phone', 'gda'); ?></label>
                            <input type="tel" class="form-control" id="home_phone" name="home_phone">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="work_phone" class="form-label"><?php _e('Work Phone', 'gda'); ?></label>
                            <input type="tel" class="form-control" id="work_phone" name="work_phone">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="cell_phone" class="form-label"><?php _e('Cell Phone', 'gda'); ?> *</label>
                            <input type="tel" class="form-control" id="cell_phone" name="cell_phone" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="license_number" class="form-label"><?php _e('License # / Learner\'s Permit # / State ID #', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="license_number" name="license_number" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label"><?php _e('Date of Birth', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="date_of_birth" name="date_of_birth" 
                                   placeholder="MM/DD/YYYY" data-date-format="mm/dd/yyyy" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label"><?php _e('Email', 'gda'); ?> *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="lesson_duration" class="form-label"><?php _e('Lesson Duration (hours)', 'gda'); ?> *</label>
                            <select class="form-control" id="lesson_duration" name="lesson_duration" required>
                                <option value=""><?php _e('Select Duration', 'gda'); ?></option>
                                <option value="1"><?php _e('1 Hour', 'gda'); ?></option>
                                <option value="2"><?php _e('2 Hours', 'gda'); ?></option>
                                <option value="3"><?php _e('3 Hours', 'gda'); ?></option>
                                <option value="4"><?php _e('4 Hours', 'gda'); ?></option>
                                <option value="6"><?php _e('6 Hours', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="preferred_date" class="form-label"><?php _e('Preferred Date', 'gda'); ?> *</label>
                            <input type="date" class="form-control" id="preferred_date" name="preferred_date" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="preferred_time" class="form-label"><?php _e('Preferred Time', 'gda'); ?> *</label>
                            <select class="form-control" id="preferred_time" name="preferred_time" required>
                                <option value=""><?php _e('Select Time', 'gda'); ?></option>
                                <option value="morning"><?php _e('Morning (9:00 AM - 12:00 PM)', 'gda'); ?></option>
                                <option value="afternoon"><?php _e('Afternoon (12:00 PM - 5:00 PM)', 'gda'); ?></option>
                                <option value="evening"><?php _e('Evening (5:00 PM - 8:00 PM)', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="pickup_location" class="form-label"><?php _e('Pickup Location', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="pickup_location" name="pickup_location" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="special_requirements" class="form-label"><?php _e('Special Requirements', 'gda'); ?></label>
                            <textarea class="form-control" id="special_requirements" name="special_requirements" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="instructor_preference" class="form-label"><?php _e('Instructor Preference', 'gda'); ?></label>
                            <select class="form-control" id="instructor_preference" name="instructor_preference">
                                <option value=""><?php _e('No Preference', 'gda'); ?></option>
                                <option value="male"><?php _e('Male Instructor', 'gda'); ?></option>
                                <option value="female"><?php _e('Female Instructor', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="vehicle_type" class="form-label"><?php _e('Vehicle Type', 'gda'); ?> *</label>
                            <select class="form-control" id="vehicle_type" name="vehicle_type" required>
                                <option value=""><?php _e('Select Vehicle Type', 'gda'); ?></option>
                                <option value="automatic"><?php _e('Automatic Transmission', 'gda'); ?></option>
                                <option value="manual"><?php _e('Manual Transmission', 'gda'); ?></option>
                                <option value="both"><?php _e('Both (Automatic & Manual)', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="experience_level" class="form-label"><?php _e('Driving Experience Level', 'gda'); ?> *</label>
                            <select class="form-control" id="experience_level" name="experience_level" required>
                                <option value=""><?php _e('Select Experience Level', 'gda'); ?></option>
                                <option value="beginner"><?php _e('Beginner (No Experience)', 'gda'); ?></option>
                                <option value="some_experience"><?php _e('Some Experience', 'gda'); ?></option>
                                <option value="intermediate"><?php _e('Intermediate', 'gda'); ?></option>
                                <option value="advanced"><?php _e('Advanced (License Test Preparation)', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="total_fee" class="form-label"><?php _e('Total Fee (per hour)', 'gda'); ?></label>
                            <input type="text" class="form-control" id="total_fee" name="total_fee" 
                                   value="$75.00" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Terms and Conditions -->
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Terms and Conditions', 'gda'); ?></h4>
                <div class="alert alert-info">
                    <h6><?php _e('Important Information:', 'gda'); ?></h6>
                    <ul class="mb-0">
                        <li><?php _e('All lessons must be paid in advance.', 'gda'); ?></li>
                        <li><?php _e('Cancellations must be made at least 24 hours in advance.', 'gda'); ?></li>
                        <li><?php _e('No-shows will be charged the full lesson fee.', 'gda'); ?></li>
                        <li><?php _e('Students must have a valid learner\'s permit.', 'gda'); ?></li>
                        <li><?php _e('Instructor will contact you to confirm the lesson time and location.', 'gda'); ?></li>
                    </ul>
                </div>
                
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms_accepted" name="terms_accepted" required>
                    <label class="form-check-label" for="terms_accepted">
                        <?php _e('I have read and agree to the Terms and Conditions', 'gda'); ?>
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Signatures Section -->
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Signatures', 'gda'); ?></h4>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="gda-signature-area">
                            <label for="student_signature" class="form-label"><?php _e('Student Signature', 'gda'); ?> *</label>
                            <input type="file" class="form-control gda-signature-upload" id="student_signature" name="student_signature" accept="image/*" required>
                            <div class="gda-signature-preview" style="display: none;"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="gda-signature-area">
                            <label for="parent_signature" class="form-label"><?php _e('Parent/Guardian Signature (if under 18)', 'gda'); ?></label>
                            <input type="file" class="form-control gda-signature-upload" id="parent_signature" name="parent_signature" accept="image/*">
                            <div class="gda-signature-preview" style="display: none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-gda-primary btn-lg">
                <i class="bi bi-credit-card me-2"></i>
                <?php _e('Proceed to Payment', 'gda'); ?>
            </button>
        </div>
    </div>
</form>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav-end.php'; ?>
