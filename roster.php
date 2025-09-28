<?php
/**
 * Roster PDF template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$roster_handler = GDA_Roster::get_instance();
$filters = array();

if (!empty($_GET['status'])) {
    $filters['status'] = sanitize_text_field($_GET['status']);
}
if (!empty($_GET['course_slug'])) {
    $filters['course_slug'] = sanitize_text_field($_GET['course_slug']);
}
if (!empty($_GET['date_from'])) {
    $filters['date_from'] = sanitize_text_field($_GET['date_from']);
}
if (!empty($_GET['date_to'])) {
    $filters['date_to'] = sanitize_text_field($_GET['date_to']);
}

$roster = $roster_handler->get_roster($filters);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php _e('GDA Roster', 'gda'); ?> - <?php echo date('Y-m-d'); ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.3;
            margin: 0;
            padding: 15px;
            color: #333;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #0A3145;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #0A3145;
            font-size: 20px;
            margin: 0;
            font-weight: bold;
        }
        
        .header h2 {
            color: #BF0C1F;
            font-size: 14px;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        
        .filters {
            background: #F7F9FB;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 9px;
        }
        
        .filters h3 {
            color: #0A3145;
            margin: 0 0 5px 0;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th {
            background-color: #0A3145;
            color: white;
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            font-size: 9px;
            border: 1px solid #0A3145;
        }
        
        td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            font-size: 9px;
            vertical-align: top;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 2px;
            font-size: 8px;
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
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 8px;
            color: #666;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .summary {
            background: #e9ecef;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 9px;
        }
        
        .summary h3 {
            color: #0A3145;
            margin: 0 0 5px 0;
            font-size: 11px;
        }
        
        .course-title {
            font-weight: bold;
            color: #0A3145;
        }
        
        .student-name {
            font-weight: bold;
        }
        
        .course-number {
            font-family: monospace;
            font-size: 8px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Good Drivers Academy</h1>
        <h2><?php _e('Student Roster', 'gda'); ?></h2>
    </div>
    
    <div class="summary">
        <h3><?php _e('Report Summary', 'gda'); ?></h3>
        <p><strong><?php _e('Generated:', 'gda'); ?></strong> <?php echo date('F j, Y g:i A'); ?></p>
        <p><strong><?php _e('Total Records:', 'gda'); ?></strong> <?php echo count($roster); ?></p>
        <?php if (!empty($filters)): ?>
        <p><strong><?php _e('Filters Applied:', 'gda'); ?></strong> 
            <?php 
            $filter_text = array();
            if (!empty($filters['status'])) {
                $filter_text[] = __('Status: ', 'gda') . ucfirst($filters['status']);
            }
            if (!empty($filters['course_slug'])) {
                $course = gda_get_course($filters['course_slug']);
                $filter_text[] = __('Course: ', 'gda') . ($course ? $course->title : $filters['course_slug']);
            }
            if (!empty($filters['date_from'])) {
                $filter_text[] = __('From: ', 'gda') . $filters['date_from'];
            }
            if (!empty($filters['date_to'])) {
                $filter_text[] = __('To: ', 'gda') . $filters['date_to'];
            }
            echo implode(', ', $filter_text);
            ?>
        </p>
        <?php endif; ?>
    </div>
    
    <?php if (empty($roster)): ?>
        <div style="text-align: center; padding: 40px; color: #666;">
            <h3><?php _e('No records found', 'gda'); ?></h3>
            <p><?php _e('No registrations match the current filters.', 'gda'); ?></p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;"><?php _e('ID', 'gda'); ?></th>
                    <th style="width: 12%;"><?php _e('Course Number', 'gda'); ?></th>
                    <th style="width: 20%;"><?php _e('Course', 'gda'); ?></th>
                    <th style="width: 18%;"><?php _e('Student Name', 'gda'); ?></th>
                    <th style="width: 15%;"><?php _e('Email', 'gda'); ?></th>
                    <th style="width: 8%;"><?php _e('Status', 'gda'); ?></th>
                    <th style="width: 10%;"><?php _e('Amount', 'gda'); ?></th>
                    <th style="width: 9%;"><?php _e('Submitted', 'gda'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roster as $index => $row): ?>
                    <?php if ($index > 0 && $index % 25 == 0): ?>
                        </tbody>
                        </table>
                        <div class="page-break"></div>
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 8%;"><?php _e('ID', 'gda'); ?></th>
                                    <th style="width: 12%;"><?php _e('Course Number', 'gda'); ?></th>
                                    <th style="width: 20%;"><?php _e('Course', 'gda'); ?></th>
                                    <th style="width: 18%;"><?php _e('Student Name', 'gda'); ?></th>
                                    <th style="width: 15%;"><?php _e('Email', 'gda'); ?></th>
                                    <th style="width: 8%;"><?php _e('Status', 'gda'); ?></th>
                                    <th style="width: 10%;"><?php _e('Amount', 'gda'); ?></th>
                                    <th style="width: 9%;"><?php _e('Submitted', 'gda'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                    <?php endif; ?>
                    
                    <tr>
                        <td><?php echo $row->id; ?></td>
                        <td>
                            <span class="course-number"><?php echo esc_html($row->course_number); ?></span>
                        </td>
                        <td>
                            <span class="course-title"><?php echo esc_html($row->course_title); ?></span>
                        </td>
                        <td>
                            <?php 
                            $form_data = json_decode($row->data, true);
                            $student_name = $form_data['first_name'] . ' ' . $form_data['last_name'];
                            ?>
                            <span class="student-name"><?php echo esc_html($student_name); ?></span>
                        </td>
                        <td><?php echo esc_html($row->user_email); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $row->status; ?>">
                                <?php echo ucfirst($row->status); ?>
                            </span>
                        </td>
                        <td><?php echo gda_format_currency($row->price_cents); ?></td>
                        <td><?php echo gda_format_date($row->submitted_at, 'M j, Y'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <div class="footer">
        <p><?php _e('This roster was generated electronically by Good Drivers Academy on', 'gda'); ?> <?php echo date('F j, Y g:i A'); ?></p>
        <p><?php _e('For questions or concerns, please contact us at', 'gda'); ?> <?php echo get_option('admin_email'); ?></p>
        <p><?php _e('Page', 'gda'); ?> <span class="page-number"></span> <?php _e('of', 'gda'); ?> <span class="total-pages"></span></p>
    </div>
</body>
</html>
