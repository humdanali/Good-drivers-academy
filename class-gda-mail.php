<?php
/**
 * Email handling and SMTP configuration
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Mail {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('phpmailer_init', array($this, 'configure_smtp'));
    }
    
    /**
     * Configure SMTP settings
     */
    public function configure_smtp($phpmailer) {
        $smtp_host = gda_get_setting('smtp_host');
        $smtp_port = gda_get_setting('smtp_port', 587);
        $smtp_username = gda_get_setting('smtp_username');
        $smtp_password = gda_get_setting('smtp_password');
        $smtp_encryption = gda_get_setting('smtp_encryption', 'tls');
        $from_name = gda_get_setting('smtp_from_name', get_bloginfo('name'));
        $from_email = gda_get_setting('smtp_from_email', get_option('admin_email'));
        
        if (empty($smtp_host) || empty($smtp_username) || empty($smtp_password)) {
            return;
        }
        
        $phpmailer->isSMTP();
        $phpmailer->Host = $smtp_host;
        $phpmailer->Port = $smtp_port;
        $phpmailer->SMTPAuth = true;
        $phpmailer->Username = $smtp_username;
        $phpmailer->Password = $smtp_password;
        
        if ($smtp_encryption === 'ssl') {
            $phpmailer->SMTPSecure = 'ssl';
        } elseif ($smtp_encryption === 'tls') {
            $phpmailer->SMTPSecure = 'tls';
        }
        
        $phpmailer->setFrom($from_email, $from_name);
    }
    
    /**
     * Send student welcome email
     */
    public function send_student_welcome_email($user_data, $form_data) {
        $subject = sprintf(__('Welcome to %s - Your Account Details', 'gda'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Hello %s,

Welcome to %s! Your account has been created successfully.

Your login details:
Username: %s
Password: %s
Login URL: %s

Please keep these credentials safe and change your password after your first login.

If you have any questions, please don\'t hesitate to contact us.

Best regards,
%s Team', 'gda'),
            $form_data['first_name'],
            get_bloginfo('name'),
            $user_data['username'],
            $user_data['password'],
            wp_login_url(),
            get_bloginfo('name')
        );
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($form_data['email'], $subject, $message, $headers);
    }
    
    /**
     * Send admin registration notification
     */
    public function send_admin_registration_notification($registration_id) {
        $registration = gda_get_registration($registration_id);
        if (!$registration) {
            return;
        }
        
        $form_data = json_decode($registration->data, true);
        $course = gda_get_course($registration->course_slug);
        
        $subject = sprintf(__('New Registration: %s - %s', 'gda'), $registration->course_number, $course->title);
        
        $message = sprintf(
            __('A new registration has been received:

Registration Details:
- Course Number: %s
- Course: %s
- Student: %s %s
- Email: %s
- Status: %s
- Amount: %s
- Submitted: %s

View registration: %s', 'gda'),
            $registration->course_number,
            $course->title,
            $form_data['first_name'],
            $form_data['last_name'],
            $form_data['email'],
            ucfirst($registration->status),
            gda_format_currency($course->price_cents),
            gda_format_date($registration->submitted_at),
            admin_url('admin.php?page=gda-admin&action=view&id=' . $registration_id)
        );
        
        $admin_email = get_option('admin_email');
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($admin_email, $subject, $message, $headers);
    }
    
    /**
     * Send instructor application notification
     */
    public function send_instructor_application_notification($user_id, $form_data) {
        $subject = sprintf(__('New Instructor Application: %s %s', 'gda'), $form_data['first_name'], $form_data['last_name']);
        
        $message = sprintf(
            __('A new instructor application has been received:

Applicant Details:
- Name: %s %s
- Email: %s
- Phone: %s
- Experience: %s
- Education: %s

View application: %s', 'gda'),
            $form_data['first_name'],
            $form_data['last_name'],
            $form_data['email'],
            $form_data['phone'],
            $form_data['years_experience'],
            $form_data['education_level'],
            admin_url('admin.php?page=gda-admin&action=instructors')
        );
        
        $admin_email = get_option('admin_email');
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($admin_email, $subject, $message, $headers);
    }
    
    /**
     * Send instructor application confirmation
     */
    public function send_instructor_application_confirmation($user_id, $form_data) {
        $subject = sprintf(__('Application Received - %s', 'gda'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Hello %s,

Thank you for your interest in becoming an instructor at %s.

Your application has been received and is currently under review. We will contact you within 3-5 business days with our decision.

If you have any questions, please don\'t hesitate to contact us.

Best regards,
%s Team', 'gda'),
            $form_data['first_name'],
            get_bloginfo('name'),
            get_bloginfo('name')
        );
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($form_data['email'], $subject, $message, $headers);
    }
    
    /**
     * Send instructor approval notification
     */
    public function send_instructor_approval_notification($user_id) {
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return;
        }
        
        $subject = sprintf(__('Congratulations! Your Instructor Application Has Been Approved - %s', 'gda'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Hello %s,

Congratulations! Your instructor application has been approved.

You can now access your instructor dashboard at: %s

Please log in with your existing credentials and complete your instructor profile.

If you have any questions, please don\'t hesitate to contact us.

Best regards,
%s Team', 'gda'),
            $user->first_name,
            home_url('/instructor-dashboard/'),
            get_bloginfo('name')
        );
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($user->user_email, $subject, $message, $headers);
    }
    
    /**
     * Send password reset email
     */
    public function send_password_reset_email($user, $new_password) {
        $subject = sprintf(__('Password Reset - %s', 'gda'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Hello %s,

Your password has been reset by an administrator.

Your new login details:
Username: %s
Password: %s
Login URL: %s

Please change your password after your first login.

Best regards,
%s Team', 'gda'),
            $user->first_name,
            $user->user_login,
            $new_password,
            wp_login_url(),
            get_bloginfo('name')
        );
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($user->user_email, $subject, $message, $headers);
    }
    
    /**
     * Send BTW request notification
     */
    public function send_btw_request_notification($slot_id, $user_id) {
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return;
        }
        
        $subject = sprintf(__('New BTW Slot Request from %s', 'gda'), $user->display_name);
        
        $message = sprintf(
            __('A new BTW slot request has been received:

Student: %s
Email: %s
Slot ID: %s

View request: %s', 'gda'),
            $user->display_name,
            $user->user_email,
            $slot_id,
            admin_url('admin.php?page=gda-admin&action=btw')
        );
        
        $admin_email = get_option('admin_email');
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($admin_email, $subject, $message, $headers);
    }
    
    /**
     * Send BTW approval notification
     */
    public function send_btw_approval_notification($slot_id, $user_id) {
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return;
        }
        
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        $slot = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$btw_slots_table} WHERE id = %d",
            $slot_id
        ));
        
        if (!$slot) {
            return;
        }
        
        $subject = sprintf(__('BTW Slot Approved - %s', 'gda'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Hello %s,

Your BTW slot request has been approved.

Slot Details:
- Date: %s
- Time: %s - %s
- Location: %s
- Mode: %s

Please arrive 10 minutes early for your session.

Best regards,
%s Team', 'gda'),
            $user->first_name,
            date('M j, Y', strtotime($slot->start_dt)),
            date('g:i A', strtotime($slot->start_dt)),
            date('g:i A', strtotime($slot->end_dt)),
            $slot->location,
            ucfirst($slot->mode),
            get_bloginfo('name')
        );
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($user->user_email, $subject, $message, $headers);
    }
    
    /**
     * Send BTW decline notification
     */
    public function send_btw_decline_notification($slot_id, $user_id, $reason) {
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return;
        }
        
        $subject = sprintf(__('BTW Slot Request Declined - %s', 'gda'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Hello %s,

Your BTW slot request has been declined.

Reason: %s

Please contact us if you have any questions or would like to request a different time slot.

Best regards,
%s Team', 'gda'),
            $user->first_name,
            $reason,
            get_bloginfo('name')
        );
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($user->user_email, $subject, $message, $headers);
    }
    
    /**
     * Send BTW cancellation notification
     */
    public function send_btw_cancellation_notification($slot_id, $user_id, $reason) {
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return;
        }
        
        global $wpdb;
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        $slot = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$btw_slots_table} WHERE id = %d",
            $slot_id
        ));
        
        if (!$slot) {
            return;
        }
        
        $subject = sprintf(__('BTW Slot Cancelled - %s', 'gda'), get_bloginfo('name'));
        
        $message = sprintf(
            __('Hello %s,

Your BTW slot has been cancelled.

Slot Details:
- Date: %s
- Time: %s - %s
- Location: %s

Reason: %s

Please contact us if you would like to schedule a new session.

Best regards,
%s Team', 'gda'),
            $user->first_name,
            date('M j, Y', strtotime($slot->start_dt)),
            date('g:i A', strtotime($slot->start_dt)),
            date('g:i A', strtotime($slot->end_dt)),
            $slot->location,
            $reason,
            get_bloginfo('name')
        );
        
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        wp_mail($user->user_email, $subject, $message, $headers);
        
        // Also notify admin
        $admin_subject = sprintf(__('BTW Slot Cancelled by %s', 'gda'), $user->display_name);
        $admin_message = sprintf(
            __('A BTW slot has been cancelled:

Student: %s
Email: %s
Slot ID: %s
Reason: %s

View details: %s', 'gda'),
            $user->display_name,
            $user->user_email,
            $slot_id,
            $reason,
            admin_url('admin.php?page=gda-admin&action=btw')
        );
        
        $admin_email = get_option('admin_email');
        wp_mail($admin_email, $admin_subject, $admin_message, $headers);
    }
}
