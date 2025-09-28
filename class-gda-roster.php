<?php
/**
 * Roster management and exports
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Roster {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_post_gda_export_csv', array($this, 'export_csv'));
        add_action('admin_post_gda_export_xlsx', array($this, 'export_xlsx'));
        add_action('admin_post_gda_export_registration_pdf', array($this, 'export_registration_pdf'));
        add_action('admin_post_gda_export_roster_pdf', array($this, 'export_roster_pdf'));
        add_action('admin_post_gda_delete_registration', array($this, 'delete_registration'));
        add_action('admin_post_gda_upload_official_signature', array($this, 'upload_official_signature'));
    }
    
    /**
     * Get roster data
     */
    public function get_roster($filters = array()) {
        global $wpdb;
        
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        $courses_table = $wpdb->prefix . 'gda_courses';
        $users_table = $wpdb->prefix . 'users';
        
        $where_conditions = array('1=1');
        $where_values = array();
        
        // Status filter
        if (!empty($filters['status'])) {
            $where_conditions[] = 'r.status = %s';
            $where_values[] = $filters['status'];
        }
        
        // Course filter
        if (!empty($filters['course_slug'])) {
            $where_conditions[] = 'r.course_slug = %s';
            $where_values[] = $filters['course_slug'];
        }
        
        // Date range filter
        if (!empty($filters['date_from'])) {
            $where_conditions[] = 'r.submitted_at >= %s';
            $where_values[] = $filters['date_from'] . ' 00:00:00';
        }
        
        if (!empty($filters['date_to'])) {
            $where_conditions[] = 'r.submitted_at <= %s';
            $where_values[] = $filters['date_to'] . ' 23:59:59';
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $sql = "SELECT r.*, c.title as course_title, c.price_cents, 
                       u.display_name, u.user_email, u.user_registered
                FROM {$registrations_table} r 
                LEFT JOIN {$courses_table} c ON r.course_slug = c.slug 
                LEFT JOIN {$users_table} u ON r.user_id = u.ID 
                WHERE {$where_clause}
                ORDER BY r.submitted_at DESC";
        
        if (!empty($where_values)) {
            $sql = $wpdb->prepare($sql, $where_values);
        }
        
        return $wpdb->get_results($sql);
    }
    
    /**
     * Export CSV
     */
    public function export_csv() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        $filters = $this->get_export_filters();
        $roster = $this->get_roster($filters);
        
        $filename = 'gda-roster-' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // CSV headers
        fputcsv($output, array(
            'ID', 'Course Number', 'Course Title', 'Student Name', 'Email', 
            'Status', 'Submitted Date', 'Paid Date', 'Amount'
        ));
        
        // CSV data
        foreach ($roster as $row) {
            $form_data = json_decode($row->data, true);
            $student_name = $form_data['first_name'] . ' ' . $form_data['last_name'];
            $amount = $row->price_cents > 0 ? gda_format_currency($row->price_cents) : 'Free';
            
            fputcsv($output, array(
                $row->id,
                $row->course_number,
                $row->course_title,
                $student_name,
                $row->user_email,
                ucfirst($row->status),
                gda_format_date($row->submitted_at),
                gda_format_date($row->paid_at),
                $amount
            ));
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Export XLSX
     */
    public function export_xlsx() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        $filters = $this->get_export_filters();
        $roster = $this->get_roster($filters);
        
        $filename = 'gda-roster-' . date('Y-m-d') . '.xlsx';
        
        // Create temporary file
        $temp_file = tempnam(sys_get_temp_dir(), 'gda_export_');
        
        // Create ZIP file (XLSX is a ZIP file)
        $zip = new ZipArchive();
        if ($zip->open($temp_file, ZipArchive::CREATE) !== TRUE) {
            wp_die(__('Failed to create export file.', 'gda'));
        }
        
        // Create worksheet XML
        $worksheet_xml = $this->generate_worksheet_xml($roster);
        $zip->addFromString('xl/worksheets/sheet1.xml', $worksheet_xml);
        
        // Create workbook XML
        $workbook_xml = $this->generate_workbook_xml();
        $zip->addFromString('xl/workbook.xml', $workbook_xml);
        
        // Create shared strings XML
        $shared_strings_xml = $this->generate_shared_strings_xml($roster);
        $zip->addFromString('xl/sharedStrings.xml', $shared_strings_xml);
        
        // Create content types XML
        $content_types_xml = $this->generate_content_types_xml();
        $zip->addFromString('[Content_Types].xml', $content_types_xml);
        
        // Create rels XML
        $rels_xml = $this->generate_rels_xml();
        $zip->addFromString('_rels/.rels', $rels_xml);
        
        $zip->close();
        
        // Send file
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($temp_file));
        
        readfile($temp_file);
        unlink($temp_file);
        exit;
    }
    
    /**
     * Export registration PDF
     */
    public function export_registration_pdf() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        $registration_id = intval($_GET['reg']);
        if (!$registration_id) {
            wp_die(__('Invalid registration ID.', 'gda'));
        }
        
        $registration = gda_get_registration($registration_id);
        if (!$registration) {
            wp_die(__('Registration not found.', 'gda'));
        }
        
        // Include Dompdf
        require_once GDA_PLUGIN_DIR . 'vendor/dompdf/autoload.inc.php';
        
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->setPaper('A4', 'portrait');
        
        // Generate HTML
        ob_start();
        include GDA_PLUGIN_DIR . 'templates/pdf/registration.php';
        $html = ob_get_clean();
        
        $dompdf->loadHtml($html);
        $dompdf->render();
        
        $filename = 'registration-' . $registration->course_number . '.pdf';
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        echo $dompdf->output();
        exit;
    }
    
    /**
     * Export roster PDF
     */
    public function export_roster_pdf() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        $filters = $this->get_export_filters();
        $roster = $this->get_roster($filters);
        
        // Include Dompdf
        require_once GDA_PLUGIN_DIR . 'vendor/dompdf/autoload.inc.php';
        
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->setPaper('A4', 'landscape');
        
        // Generate HTML
        ob_start();
        include GDA_PLUGIN_DIR . 'templates/pdf/roster.php';
        $html = ob_get_clean();
        
        $dompdf->loadHtml($html);
        $dompdf->render();
        
        $filename = 'gda-roster-' . date('Y-m-d') . '.pdf';
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        echo $dompdf->output();
        exit;
    }
    
    /**
     * Delete registration
     */
    public function delete_registration() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_delete_registration'], 'gda_delete_registration')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $registration_id = intval($_POST['registration_id']);
        
        if (!$registration_id) {
            wp_die(__('Invalid registration ID.', 'gda'));
        }
        
        global $wpdb;
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        
        // Delete registration
        $result = $wpdb->delete($registrations_table, array('id' => $registration_id));
        
        if ($result) {
            wp_redirect(admin_url('admin.php?page=gda-admin&deleted=1'));
        } else {
            wp_die(__('Failed to delete registration.', 'gda'));
        }
    }
    
    /**
     * Upload official signature
     */
    public function upload_official_signature() {
        if (!current_user_can('gda_manage')) {
            wp_die(__('You do not have permission to perform this action.', 'gda'));
        }
        
        if (!wp_verify_nonce($_POST['gda_upload_official_signature'], 'gda_upload_official_signature')) {
            wp_die(__('Security check failed.', 'gda'));
        }
        
        $registration_id = intval($_POST['registration_id']);
        
        if (!$registration_id) {
            wp_die(__('Invalid registration ID.', 'gda'));
        }
        
        // Handle file upload
        if (!isset($_FILES['official_signature']) || $_FILES['official_signature']['error'] !== UPLOAD_ERR_OK) {
            wp_die(__('No file uploaded.', 'gda'));
        }
        
        $file = $_FILES['official_signature'];
        
        // Validate file type
        if (!gda_validate_signature_file($file)) {
            wp_die(__('Invalid file type. Please upload an image file.', 'gda'));
        }
        
        // Upload file
        $upload = wp_handle_upload($file, array('test_form' => false));
        
        if (isset($upload['error'])) {
            wp_die(__('Upload failed: ', 'gda') . $upload['error']);
        }
        
        // Create attachment
        $attachment = array(
            'post_mime_type' => $upload['type'],
            'post_title' => sanitize_file_name($file['name']),
            'post_content' => '',
            'post_status' => 'inherit'
        );
        
        $attachment_id = wp_insert_attachment($attachment, $upload['file']);
        
        if (is_wp_error($attachment_id)) {
            wp_die(__('Failed to create attachment.', 'gda'));
        }
        
        // Generate attachment metadata
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attachment_data = wp_generate_attachment_metadata($attachment_id, $upload['file']);
        wp_update_attachment_metadata($attachment_id, $attachment_data);
        
        // Update registration
        global $wpdb;
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        
        $wpdb->update(
            $registrations_table,
            array('official_signature_id' => $attachment_id),
            array('id' => $registration_id)
        );
        
        wp_redirect(admin_url('admin.php?page=gda-admin&action=view&id=' . $registration_id . '&signature_uploaded=1'));
        exit;
    }
    
    /**
     * Get export filters from request
     */
    private function get_export_filters() {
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
        
        return $filters;
    }
    
    /**
     * Generate worksheet XML for XLSX
     */
    private function generate_worksheet_xml($roster) {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<sheetData>';
        
        // Headers
        $xml .= '<row r="1">';
        $xml .= '<c r="A1" t="s"><v>0</v></c>'; // ID
        $xml .= '<c r="B1" t="s"><v>1</v></c>'; // Course Number
        $xml .= '<c r="C1" t="s"><v>2</v></c>'; // Course Title
        $xml .= '<c r="D1" t="s"><v>3</v></c>'; // Student Name
        $xml .= '<c r="E1" t="s"><v>4</v></c>'; // Email
        $xml .= '<c r="F1" t="s"><v>5</v></c>'; // Status
        $xml .= '<c r="G1" t="s"><v>6</v></c>'; // Submitted Date
        $xml .= '<c r="H1" t="s"><v>7</v></c>'; // Paid Date
        $xml .= '<c r="I1" t="s"><v>8</v></c>'; // Amount
        $xml .= '</row>';
        
        // Data rows
        $row_num = 2;
        foreach ($roster as $row) {
            $form_data = json_decode($row->data, true);
            $student_name = $form_data['first_name'] . ' ' . $form_data['last_name'];
            $amount = $row->price_cents > 0 ? gda_format_currency($row->price_cents) : 'Free';
            
            $xml .= '<row r="' . $row_num . '">';
            $xml .= '<c r="A' . $row_num . '"><v>' . $row->id . '</v></c>';
            $xml .= '<c r="B' . $row_num . '" t="s"><v>9</v></c>'; // Course Number
            $xml .= '<c r="C' . $row_num . '" t="s"><v>10</v></c>'; // Course Title
            $xml .= '<c r="D' . $row_num . '" t="s"><v>11</v></c>'; // Student Name
            $xml .= '<c r="E' . $row_num . '" t="s"><v>12</v></c>'; // Email
            $xml .= '<c r="F' . $row_num . '" t="s"><v>13</v></c>'; // Status
            $xml .= '<c r="G' . $row_num . '" t="s"><v>14</v></c>'; // Submitted Date
            $xml .= '<c r="H' . $row_num . '" t="s"><v>15</v></c>'; // Paid Date
            $xml .= '<c r="I' . $row_num . '" t="s"><v>16</v></c>'; // Amount
            $xml .= '</row>';
            
            $row_num++;
        }
        
        $xml .= '</sheetData>';
        $xml .= '</worksheet>';
        
        return $xml;
    }
    
    /**
     * Generate workbook XML for XLSX
     */
    private function generate_workbook_xml() {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <sheets>
        <sheet name="Roster" sheetId="1" r:id="rId1"/>
    </sheets>
</workbook>';
    }
    
    /**
     * Generate shared strings XML for XLSX
     */
    private function generate_shared_strings_xml($roster) {
        $strings = array(
            'ID', 'Course Number', 'Course Title', 'Student Name', 'Email', 
            'Status', 'Submitted Date', 'Paid Date', 'Amount'
        );
        
        // Add data strings
        foreach ($roster as $row) {
            $strings[] = $row->course_number;
            $strings[] = $row->course_title;
            $form_data = json_decode($row->data, true);
            $strings[] = $form_data['first_name'] . ' ' . $form_data['last_name'];
            $strings[] = $row->user_email;
            $strings[] = ucfirst($row->status);
            $strings[] = gda_format_date($row->submitted_at);
            $strings[] = gda_format_date($row->paid_at);
            $strings[] = $row->price_cents > 0 ? gda_format_currency($row->price_cents) : 'Free';
        }
        
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $xml .= '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($strings) . '" uniqueCount="' . count($strings) . '">';
        
        foreach ($strings as $string) {
            $xml .= '<si><t>' . htmlspecialchars($string) . '</t></si>';
        }
        
        $xml .= '</sst>';
        
        return $xml;
    }
    
    /**
     * Generate content types XML for XLSX
     */
    private function generate_content_types_xml() {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
</Types>';
    }
    
    /**
     * Generate rels XML for XLSX
     */
    private function generate_rels_xml() {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
    }
}
