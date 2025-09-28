<?php
/**
 * Registration PDF template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$registration = gda_get_registration($_GET['reg']);
if (!$registration) {
    wp_die(__('Registration not found.', 'gda'));
}

$form_data = json_decode($registration->data, true);
$course = gda_get_course($registration->course_slug);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo esc_html($course->title); ?> - <?php echo esc_html($registration->course_number); ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #0A3145;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #0A3145;
            font-size: 24px;
            margin: 0;
            font-weight: bold;
        }
        
        .header h2 {
            color: #BF0C1F;
            font-size: 18px;
            margin: 10px 0 0 0;
            font-weight: normal;
        }
        
        .course-info {
            background: #F7F9FB;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .course-info h3 {
            color: #0A3145;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            width: 30%;
            font-weight: bold;
            padding: 5px 10px 5px 0;
            vertical-align: top;
        }
        
        .info-value {
            display: table-cell;
            padding: 5px 0;
        }
        
        .signatures {
            margin-top: 30px;
            page-break-inside: avoid;
        }
        
        .signature-section {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        
        .signature-section h4 {
            color: #0A3145;
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        
        .signature-image {
            max-width: 200px;
            max-height: 100px;
            border: 1px solid #ccc;
            margin: 10px 0;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .consent-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        
        .consent-info h4 {
            color: #856404;
            margin: 0 0 10px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Good Drivers Academy</h1>
        <h2><?php echo esc_html($course->title); ?></h2>
    </div>
    
    <div class="course-info">
        <h3><?php _e('Registration Information', 'gda'); ?></h3>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label"><?php _e('Course Number:', 'gda'); ?></div>
                <div class="info-value"><strong><?php echo esc_html($registration->course_number); ?></strong></div>
            </div>
            <div class="info-row">
                <div class="info-label"><?php _e('Status:', 'gda'); ?></div>
                <div class="info-value">
                    <span class="status-badge status-<?php echo $registration->status; ?>">
                        <?php echo ucfirst($registration->status); ?>
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label"><?php _e('Submitted:', 'gda'); ?></div>
                <div class="info-value"><?php echo gda_format_date($registration->submitted_at, 'F j, Y g:i A'); ?></div>
            </div>
            <?php if ($registration->paid_at): ?>
            <div class="info-row">
                <div class="info-label"><?php _e('Paid:', 'gda'); ?></div>
                <div class="info-value"><?php echo gda_format_date($registration->paid_at, 'F j, Y g:i A'); ?></div>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <div class="info-label"><?php _e('Amount:', 'gda'); ?></div>
                <div class="info-value"><?php echo gda_format_currency($course->price_cents); ?></div>
            </div>
        </div>
    </div>
    
    <div class="info-grid">
        <h3><?php _e('Student Information', 'gda'); ?></h3>
        <div class="info-row">
            <div class="info-label"><?php _e('Name:', 'gda'); ?></div>
            <div class="info-value">
                <strong><?php echo esc_html($form_data['first_name'] . ' ' . $form_data['last_name']); ?></strong>
                <?php if (!empty($form_data['middle_name'])): ?>
                    <?php echo esc_html(' ' . $form_data['middle_name']); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($form_data['email'])): ?>
        <div class="info-row">
            <div class="info-label"><?php _e('Email:', 'gda'); ?></div>
            <div class="info-value"><?php echo esc_html($form_data['email']); ?></div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($form_data['date_of_birth'])): ?>
        <div class="info-row">
            <div class="info-label"><?php _e('Date of Birth:', 'gda'); ?></div>
            <div class="info-value"><?php echo esc_html($form_data['date_of_birth']); ?></div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($form_data['street_address'])): ?>
        <div class="info-row">
            <div class="info-label"><?php _e('Address:', 'gda'); ?></div>
            <div class="info-value">
                <?php echo esc_html($form_data['street_address']); ?>
                <?php if (!empty($form_data['apt_number'])): ?>
                    <?php echo esc_html(', Apt ' . $form_data['apt_number']); ?>
                <?php endif; ?>
                <br>
                <?php if (!empty($form_data['city'])): ?>
                    <?php echo esc_html($form_data['city']); ?>
                <?php endif; ?>
                <?php if (!empty($form_data['state'])): ?>
                    <?php echo esc_html(', ' . $form_data['state']); ?>
                <?php endif; ?>
                <?php if (!empty($form_data['zip_code'])): ?>
                    <?php echo esc_html(' ' . $form_data['zip_code']); ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($form_data['phone']) || !empty($form_data['cell_phone'])): ?>
        <div class="info-row">
            <div class="info-label"><?php _e('Phone:', 'gda'); ?></div>
            <div class="info-value">
                <?php if (!empty($form_data['cell_phone'])): ?>
                    <?php echo esc_html($form_data['cell_phone']); ?>
                <?php elseif (!empty($form_data['phone'])): ?>
                    <?php echo esc_html($form_data['phone']); ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="consent-info">
        <h4><?php _e('Consent Information', 'gda'); ?></h4>
        <p><strong><?php _e('IP Address:', 'gda'); ?></strong> <?php echo esc_html($registration->ip_address); ?></p>
        <p><strong><?php _e('Submission Time:', 'gda'); ?></strong> <?php echo gda_format_date($registration->submitted_at, 'F j, Y g:i A'); ?></p>
        <p><strong><?php _e('Electronic Consent:', 'gda'); ?></strong> <?php _e('By submitting this form electronically, the student (and parent/guardian if applicable) consents to the terms and conditions of Good Drivers Academy.', 'gda'); ?></p>
    </div>
    
    <div class="signatures">
        <h3><?php _e('Signatures', 'gda'); ?></h3>
        
        <?php if ($registration->student_signature_id): ?>
        <div class="signature-section">
            <h4><?php _e('Student Signature', 'gda'); ?></h4>
            <?php 
            $student_signature_url = gda_get_signature_url($registration->student_signature_id);
            if ($student_signature_url): ?>
                <img src="<?php echo esc_url($student_signature_url); ?>" class="signature-image" alt="<?php _e('Student Signature', 'gda'); ?>">
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($registration->parent_signature_id): ?>
        <div class="signature-section">
            <h4><?php _e('Parent/Guardian Signature', 'gda'); ?></h4>
            <?php 
            $parent_signature_url = gda_get_signature_url($registration->parent_signature_id);
            if ($parent_signature_url): ?>
                <img src="<?php echo esc_url($parent_signature_url); ?>" class="signature-image" alt="<?php _e('Parent Signature', 'gda'); ?>">
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($registration->official_signature_id): ?>
        <div class="signature-section">
            <h4><?php _e('School Official Signature', 'gda'); ?></h4>
            <?php 
            $official_signature_url = gda_get_signature_url($registration->official_signature_id);
            if ($official_signature_url): ?>
                <img src="<?php echo esc_url($official_signature_url); ?>" class="signature-image" alt="<?php _e('Official Signature', 'gda'); ?>">
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="footer">
        <p><?php _e('This document was generated electronically by Good Drivers Academy on', 'gda'); ?> <?php echo date('F j, Y g:i A'); ?></p>
        <p><?php _e('For questions or concerns, please contact us at', 'gda'); ?> <?php echo get_option('admin_email'); ?></p>
    </div>
</body>
</html>
