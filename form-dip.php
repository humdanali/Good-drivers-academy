<?php
/**
 * Driver Improvement Program registration form
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$course = gda_get_course('dip');
if (!$course) {
    echo '<div class="alert alert-danger">' . __('Course not found.', 'gda') . '</div>';
    return;
}
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php echo esc_html($course->title); ?></h2>
        <p class="lead"><?php _e('Complete the form below to register for the Driver Improvement Program.', 'gda'); ?></p>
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
                            <label for="license_number" class="form-label"><?php _e('License # / Passport # / Govt. Issued ID #', 'gda'); ?> *</label>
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
                            <label for="social_security" class="form-label"><?php _e('Social Security #', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="social_security" name="social_security" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="completion_date" class="form-label"><?php _e('Completion Date', 'gda'); ?> *</label>
                            <input type="date" class="form-control" id="completion_date" name="completion_date" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label"><?php _e('E-Mail', 'gda'); ?> *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="amount_paid" class="form-label"><?php _e('Amount Paid', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="amount_paid" name="amount_paid" 
                                   value="<?php echo gda_format_currency($course->price_cents); ?>" readonly>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="receipt_number" class="form-label"><?php _e('Receipt #', 'gda'); ?></label>
                            <input type="text" class="form-control" id="receipt_number" name="receipt_number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="initial_date" class="form-label"><?php _e('Initial/Date', 'gda'); ?></label>
                            <input type="text" class="form-control" id="initial_date" name="initial_date">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- DIP Waiver -->
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Driver\'s Improvement Program Waiver', 'gda'); ?></h4>
                <div class="alert alert-warning">
                    <p><strong><?php _e('Important Notice:', 'gda'); ?></strong></p>
                    <p><?php _e('This is to acknowledge that I have been ordered through the Court systems, by the order of a judge or by the order of my employer to take Driver\'s Improvement Program. I acknowledge that, as of today, MVA has not sent me a letter to take this course, nor I have any documentation from MVA to take this course. I understand that Friendly Driving Academy is not responsible for submitting any data for D.I.P course to M.V.A or any other organization. I will be given a hard copy of the certificate from Good Drivers Academy upon completion of the course.', 'gda'); ?></p>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="dip_waiver_accepted" name="dip_waiver_accepted" required>
                    <label class="form-check-label" for="dip_waiver_accepted">
                        <?php _e('I acknowledge and understand the above waiver', 'gda'); ?>
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Provider Notice -->
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Good Drivers Academy Provider Notice to ALL Attendees', 'gda'); ?></h4>
                <div class="alert alert-info">
                    <p><strong><?php _e('Important Information:', 'gda'); ?></strong></p>
                    <p><?php _e('This is to inform all the DIP attendees that Good Drivers Academy will submit & transmit the Driver\'s Improvement completion information to MVA within 24 hours of completing the program. The M.V.A may not remove a suspension, or reinstate the participant\'s driving privileges, until Friendly Driving Academy submits the program completion information updates to M.V.A.', 'gda'); ?></p>
                    <p><strong><?php _e('This Also means that, if your driving privileges are suspended, completion of this class DOES NOT authorize you to drive. Please check with M.V.A prior to getting behind the wheel.', 'gda'); ?></strong></p>
                    <p><?php _e('Good Drivers Academy will transmit the DIP completion information to the MVA within 24 hours of completing the program.', 'gda'); ?></p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="client_initial_1" class="form-label"><?php _e('Client Initial', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="client_initial_1" name="client_initial_1" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="client_initial_2" class="form-label"><?php _e('Client Initial', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="client_initial_2" name="client_initial_2" required>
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
                            <label for="client_signature" class="form-label"><?php _e('Client Signature', 'gda'); ?> *</label>
                            <input type="file" class="form-control gda-signature-upload" id="client_signature" name="client_signature" accept="image/*" required>
                            <div class="gda-signature-preview" style="display: none;"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="gda-signature-area">
                            <label for="school_official_signature" class="form-label"><?php _e('School Official Name & Signature', 'gda'); ?> *</label>
                            <input type="file" class="form-control gda-signature-upload" id="school_official_signature" name="school_official_signature" accept="image/*" required>
                            <div class="gda-signature-preview" style="display: none;"></div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="client_signature_date" class="form-label"><?php _e('Date', 'gda'); ?> *</label>
                            <input type="date" class="form-control" id="client_signature_date" name="client_signature_date" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="school_official_date" class="form-label"><?php _e('Date', 'gda'); ?> *</label>
                            <input type="date" class="form-control" id="school_official_date" name="school_official_date" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="electronic_submission_date" class="form-label"><?php _e('Electronic Submission Date', 'gda'); ?> *</label>
                            <input type="date" class="form-control" id="electronic_submission_date" name="electronic_submission_date" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="submitted_by" class="form-label"><?php _e('Submitted By', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="submitted_by" name="submitted_by" required>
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
