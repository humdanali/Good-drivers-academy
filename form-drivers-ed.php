<?php
/**
 * Driver's Education registration form
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$course = gda_get_course('drivers-ed');
if (!$course) {
    echo '<div class="alert alert-danger">' . __('Course not found.', 'gda') . '</div>';
    return;
}
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php echo esc_html($course->title); ?></h2>
        <p class="lead"><?php _e('Complete the form below to register for Driver\'s Education.', 'gda'); ?></p>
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
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="city" class="form-label"><?php _e('City', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="city" name="city" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="county" class="form-label"><?php _e('County', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="county" name="county" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="state" class="form-label"><?php _e('State', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="state" name="state" required>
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
                        <label for="birth_certificate" class="form-label"><?php _e('Birth Certificate File # / Passport # / Learner\'s Permit # / State ID #', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="birth_certificate" name="birth_certificate" required>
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
                            <label for="location" class="form-label"><?php _e('Location', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="location" name="location" value="Catonsville" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="starting_date" class="form-label"><?php _e('Starting Date', 'gda'); ?> *</label>
                            <input type="date" class="form-control" id="starting_date" name="starting_date" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"><?php _e('Session Time', 'gda'); ?> *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="session_time" id="morning" value="morning" required>
                                <label class="form-check-label" for="morning"><?php _e('Morning', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="session_time" id="evening" value="evening" required>
                                <label class="form-check-label" for="evening"><?php _e('Evening', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="session_time" id="weekend" value="weekend" required>
                                <label class="form-check-label" for="weekend"><?php _e('Weekend', 'gda'); ?></label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"><?php _e('How did you hear about our School?', 'gda'); ?> *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hear_about" id="phone_book" value="phone_book" required>
                                <label class="form-check-label" for="phone_book"><?php _e('Phone Book', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hear_about" id="word_of_mouth" value="word_of_mouth" required>
                                <label class="form-check-label" for="word_of_mouth"><?php _e('Word of Mouth', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hear_about" id="school_paper" value="school_paper" required>
                                <label class="form-check-label" for="school_paper"><?php _e('School Paper', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hear_about" id="flyer" value="flyer" required>
                                <label class="form-check-label" for="flyer"><?php _e('Flyer', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="hear_about" id="others" value="others" required>
                                <label class="form-check-label" for="others"><?php _e('Others', 'gda'); ?></label>
                            </div>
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
                            <label for="payment_method" class="form-label"><?php _e('Method of Payment', 'gda'); ?> *</label>
                            <select class="form-control" id="payment_method" name="payment_method" required>
                                <option value=""><?php _e('Select Payment Method', 'gda'); ?></option>
                                <option value="cash"><?php _e('Cash', 'gda'); ?></option>
                                <option value="check"><?php _e('Check', 'gda'); ?></option>
                                <option value="visa"><?php _e('Visa', 'gda'); ?></option>
                                <option value="mastercard"><?php _e('Master Card', 'gda'); ?></option>
                                <option value="amex"><?php _e('AM-Express', 'gda'); ?></option>
                                <option value="money_order"><?php _e('Money Order', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label"><?php _e('Payment Plan Selected', 'gda'); ?> *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_plan" id="plan_1" value="1" required>
                                <label class="form-check-label" for="plan_1"><?php _e('Plan 1', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_plan" id="plan_2" value="2" required>
                                <label class="form-check-label" for="plan_2"><?php _e('Plan 2', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_plan" id="plan_3" value="3" required>
                                <label class="form-check-label" for="plan_3"><?php _e('Plan 3', 'gda'); ?></label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="total_fee" class="form-label"><?php _e('Total Fee', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="total_fee" name="total_fee" 
                                   value="<?php echo gda_format_currency($course->price_cents); ?>" readonly>
                        </div>
                    </div>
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
                            <label for="parent_signature" class="form-label"><?php _e('Parent/Guardian Signature', 'gda'); ?> *</label>
                            <input type="file" class="form-control gda-signature-upload" id="parent_signature" name="parent_signature" accept="image/*" required>
                            <div class="gda-signature-preview" style="display: none;"></div>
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
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="terms_accepted" name="terms_accepted" required>
                    <label class="form-check-label" for="terms_accepted">
                        <?php _e('I have read and agree to the Terms and Conditions', 'gda'); ?>
                    </label>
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
