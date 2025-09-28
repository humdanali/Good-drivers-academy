<?php
/**
 * Instructor registration form
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php _e('Register as Instructor', 'gda'); ?></h2>
        <p class="lead"><?php _e('Join our team of professional driving instructors. Complete the form below to apply.', 'gda'); ?></p>
    </div>
</div>

<form class="gda-form" method="post" enctype="multipart/form-data">
    <?php wp_nonce_field('gda_instructor_register', 'gda_instructor_register_nonce'); ?>
    <input type="hidden" name="action" value="gda_instructor_register">
    
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Personal Information', 'gda'); ?></h4>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="first_name" class="form-label"><?php _e('First Name', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="middle_name" class="form-label"><?php _e('Middle Name', 'gda'); ?></label>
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
                            <label for="email" class="form-label"><?php _e('Email Address', 'gda'); ?> *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone" class="form-label"><?php _e('Phone Number', 'gda'); ?> *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label"><?php _e('Date of Birth', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="date_of_birth" name="date_of_birth" 
                                   placeholder="MM/DD/YYYY" data-date-format="mm/dd/yyyy" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="social_security" class="form-label"><?php _e('Social Security Number', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="social_security" name="social_security" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="street_address" class="form-label"><?php _e('Street Address', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="street_address" name="street_address" required>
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
                            <label for="state" class="form-label"><?php _e('State', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="state" name="state" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="zip_code" class="form-label"><?php _e('Zip Code', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="zip_code" name="zip_code" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Professional Information', 'gda'); ?></h4>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="drivers_license" class="form-label"><?php _e('Driver\'s License Number', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="drivers_license" name="drivers_license" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="license_state" class="form-label"><?php _e('License State', 'gda'); ?> *</label>
                            <input type="text" class="form-control" id="license_state" name="license_state" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="years_experience" class="form-label"><?php _e('Years of Driving Experience', 'gda'); ?> *</label>
                            <select class="form-control" id="years_experience" name="years_experience" required>
                                <option value=""><?php _e('Select Years', 'gda'); ?></option>
                                <option value="1-2"><?php _e('1-2 Years', 'gda'); ?></option>
                                <option value="3-5"><?php _e('3-5 Years', 'gda'); ?></option>
                                <option value="6-10"><?php _e('6-10 Years', 'gda'); ?></option>
                                <option value="10+"><?php _e('10+ Years', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="teaching_experience" class="form-label"><?php _e('Teaching Experience', 'gda'); ?> *</label>
                            <select class="form-control" id="teaching_experience" name="teaching_experience" required>
                                <option value=""><?php _e('Select Experience', 'gda'); ?></option>
                                <option value="none"><?php _e('No Teaching Experience', 'gda'); ?></option>
                                <option value="some"><?php _e('Some Teaching Experience', 'gda'); ?></option>
                                <option value="extensive"><?php _e('Extensive Teaching Experience', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="education_level" class="form-label"><?php _e('Education Level', 'gda'); ?> *</label>
                            <select class="form-control" id="education_level" name="education_level" required>
                                <option value=""><?php _e('Select Education Level', 'gda'); ?></option>
                                <option value="high_school"><?php _e('High School Diploma', 'gda'); ?></option>
                                <option value="associates"><?php _e('Associate\'s Degree', 'gda'); ?></option>
                                <option value="bachelors"><?php _e('Bachelor\'s Degree', 'gda'); ?></option>
                                <option value="masters"><?php _e('Master\'s Degree', 'gda'); ?></option>
                                <option value="doctorate"><?php _e('Doctorate', 'gda'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="certifications" class="form-label"><?php _e('Certifications', 'gda'); ?></label>
                            <input type="text" class="form-control" id="certifications" name="certifications" 
                                   placeholder="<?php _e('List any relevant certifications', 'gda'); ?>">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="availability" class="form-label"><?php _e('Availability', 'gda'); ?> *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="availability[]" id="morning" value="morning">
                                <label class="form-check-label" for="morning"><?php _e('Morning (9:00 AM - 12:00 PM)', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="availability[]" id="afternoon" value="afternoon">
                                <label class="form-check-label" for="afternoon"><?php _e('Afternoon (12:00 PM - 5:00 PM)', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="availability[]" id="evening" value="evening">
                                <label class="form-check-label" for="evening"><?php _e('Evening (5:00 PM - 8:00 PM)', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="availability[]" id="weekend" value="weekend">
                                <label class="form-check-label" for="weekend"><?php _e('Weekend', 'gda'); ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="previous_employers" class="form-label"><?php _e('Previous Employers', 'gda'); ?></label>
                            <textarea class="form-control" id="previous_employers" name="previous_employers" rows="3" 
                                      placeholder="<?php _e('List your previous employers and positions', 'gda'); ?>"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="why_interested" class="form-label"><?php _e('Why are you interested in becoming a driving instructor?', 'gda'); ?> *</label>
                            <textarea class="form-control" id="why_interested" name="why_interested" rows="4" required></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Background Check Information', 'gda'); ?></h4>
                
                <div class="alert alert-info">
                    <h6><?php _e('Important:', 'gda'); ?></h6>
                    <p><?php _e('All instructors must pass a background check. Please answer the following questions honestly.', 'gda'); ?></p>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label"><?php _e('Have you ever been convicted of a crime?', 'gda'); ?> *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="criminal_history" id="no_crime" value="no" required>
                                <label class="form-check-label" for="no_crime"><?php _e('No', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="criminal_history" id="yes_crime" value="yes" required>
                                <label class="form-check-label" for="yes_crime"><?php _e('Yes', 'gda'); ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label"><?php _e('Have you ever had your driver\'s license suspended or revoked?', 'gda'); ?> *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="license_suspended" id="no_suspension" value="no" required>
                                <label class="form-check-label" for="no_suspension"><?php _e('No', 'gda'); ?></label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="license_suspended" id="yes_suspension" value="yes" required>
                                <label class="form-check-label" for="yes_suspension"><?php _e('Yes', 'gda'); ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="additional_info" class="form-label"><?php _e('Additional Information', 'gda'); ?></label>
                            <textarea class="form-control" id="additional_info" name="additional_info" rows="3" 
                                      placeholder="<?php _e('Please provide any additional information you think is relevant', 'gda'); ?>"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="gda-card">
                <h4><?php _e('Terms and Conditions', 'gda'); ?></h4>
                
                <div class="alert alert-warning">
                    <h6><?php _e('Important Information:', 'gda'); ?></h6>
                    <ul class="mb-0">
                        <li><?php _e('All applications are subject to approval.', 'gda'); ?></li>
                        <li><?php _e('A background check will be performed.', 'gda'); ?></li>
                        <li><?php _e('You must maintain a clean driving record.', 'gda'); ?></li>
                        <li><?php _e('Training will be provided upon approval.', 'gda'); ?></li>
                        <li><?php _e('You will be required to sign a contract.', 'gda'); ?></li>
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
    
    <div class="row">
        <div class="col-12 text-center">
            <button type="submit" class="btn btn-gda-primary btn-lg">
                <i class="bi bi-person-plus me-2"></i>
                <?php _e('Submit Application', 'gda'); ?>
            </button>
        </div>
    </div>
</form>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav-end.php'; ?>
