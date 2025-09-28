<?php
/**
 * Plugin activation handler
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class GDA_Activator {
    
    /**
     * Activate plugin
     */
    public static function activate() {
        self::create_tables();
        self::create_roles();
        self::create_pages();
        self::seed_courses();
        self::schedule_events();
    }
    
    /**
     * Create database tables
     */
    private static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Courses table
        $courses_table = $wpdb->prefix . 'gda_courses';
        $courses_sql = "CREATE TABLE $courses_table (
            id int(11) NOT NULL AUTO_INCREMENT,
            slug varchar(50) NOT NULL,
            title varchar(255) NOT NULL,
            price_cents int(11) NOT NULL DEFAULT 0,
            active tinyint(1) NOT NULL DEFAULT 1,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug)
        ) $charset_collate;";
        
        // Registrations table
        $registrations_table = $wpdb->prefix . 'gda_registrations';
        $registrations_sql = "CREATE TABLE $registrations_table (
            id int(11) NOT NULL AUTO_INCREMENT,
            course_slug varchar(50) NOT NULL,
            course_number varchar(20) NOT NULL,
            status enum('pending','paid') NOT NULL DEFAULT 'pending',
            user_id int(11) DEFAULT NULL,
            data longtext NOT NULL,
            student_signature_id int(11) DEFAULT NULL,
            parent_signature_id int(11) DEFAULT NULL,
            official_signature_id int(11) DEFAULT NULL,
            ip_address varchar(45) NOT NULL,
            submitted_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            paid_at datetime DEFAULT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY course_number (course_number),
            KEY course_slug (course_slug),
            KEY user_id (user_id),
            KEY status (status)
        ) $charset_collate;";
        
        // Payments table
        $payments_table = $wpdb->prefix . 'gda_payments';
        $payments_sql = "CREATE TABLE $payments_table (
            id int(11) NOT NULL AUTO_INCREMENT,
            registration_id int(11) NOT NULL,
            stripe_session_id varchar(255) DEFAULT NULL,
            stripe_payment_intent varchar(255) DEFAULT NULL,
            amount_cents int(11) NOT NULL,
            currency varchar(3) NOT NULL DEFAULT 'usd',
            mode enum('test','live') NOT NULL DEFAULT 'test',
            status varchar(50) NOT NULL DEFAULT 'pending',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY registration_id (registration_id),
            KEY stripe_session_id (stripe_session_id)
        ) $charset_collate;";
        
        // BTW Slots table
        $btw_slots_table = $wpdb->prefix . 'gda_btw_slots';
        $btw_slots_sql = "CREATE TABLE $btw_slots_table (
            id int(11) NOT NULL AUTO_INCREMENT,
            instructor_user_id int(11) NOT NULL,
            start_dt datetime NOT NULL,
            end_dt datetime NOT NULL,
            location varchar(255) NOT NULL,
            mode varchar(50) NOT NULL DEFAULT 'in_person',
            assigned_registration_id int(11) DEFAULT NULL,
            status enum('open','booked','completed','cancelled') NOT NULL DEFAULT 'open',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY instructor_user_id (instructor_user_id),
            KEY assigned_registration_id (assigned_registration_id),
            KEY start_dt (start_dt),
            KEY status (status)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        dbDelta($courses_sql);
        dbDelta($registrations_sql);
        dbDelta($payments_sql);
        dbDelta($btw_slots_sql);
    }
    
    /**
     * Create user roles
     */
    private static function create_roles() {
        // Student role
        add_role('gda_student', __('Student', 'gda'), array(
            'read' => true,
            'gda_view_own_registrations' => true,
            'gda_request_btw' => true,
        ));
        
        // Pending instructor role
        add_role('gda_instructor_pending', __('Pending Instructor', 'gda'), array(
            'read' => true,
        ));
        
        // Instructor role
        add_role('gda_instructor', __('Instructor', 'gda'), array(
            'read' => true,
            'gda_view_students' => true,
            'gda_manage_btw' => true,
            'gda_view_roster' => true,
        ));
        
        // Admin role
        add_role('gda_admin', __('GDA Admin', 'gda'), array(
            'read' => true,
            'gda_manage' => true,
            'gda_view_all' => true,
            'gda_export_data' => true,
            'gda_manage_users' => true,
        ));
        
        // Add GDA manage capability to administrators
        $admin_role = get_role('administrator');
        if ($admin_role) {
            $admin_role->add_cap('gda_manage');
        }
    }
    
    /**
     * Create pages
     */
    private static function create_pages() {
        $pages = array(
            array(
                'title' => 'Courses',
                'slug' => 'courses',
                'content' => '[gda_courses]',
                'template' => 'page'
            ),
            array(
                'title' => 'Student Dashboard',
                'slug' => 'student-dashboard',
                'content' => '[gda_dashboard role="student"]',
                'template' => 'page'
            ),
            array(
                'title' => 'Instructor Dashboard',
                'slug' => 'instructor-dashboard',
                'content' => '[gda_dashboard role="instructor"]',
                'template' => 'page'
            ),
            array(
                'title' => 'Admin Dashboard',
                'slug' => 'admin-dashboard',
                'content' => '[gda_dashboard role="admin"]',
                'template' => 'page'
            ),
            array(
                'title' => 'Register - Drivers Education',
                'slug' => 'register-drivers-ed',
                'content' => '[gda_register course="drivers-ed"]',
                'template' => 'page'
            ),
            array(
                'title' => 'Register - Driver Improvement Program',
                'slug' => 'register-dip',
                'content' => '[gda_register course="dip"]',
                'template' => 'page'
            ),
            array(
                'title' => 'Register - 3-Hour Safe & Sober',
                'slug' => 'register-safe-sober',
                'content' => '[gda_register course="safe-sober"]',
                'template' => 'page'
            ),
            array(
                'title' => 'Register - Private Driving Lesson',
                'slug' => 'register-private-lesson',
                'content' => '[gda_register course="private-lesson"]',
                'template' => 'page'
            ),
            array(
                'title' => 'Register as Instructor',
                'slug' => 'register-instructor',
                'content' => '[gda_instructor_register]',
                'template' => 'page'
            ),
            array(
                'title' => 'Login',
                'slug' => 'login',
                'content' => '[gda_login]',
                'template' => 'page'
            ),
            array(
                'title' => 'How to Login',
                'slug' => 'how-to-login',
                'content' => '[gda_login_instructions]',
                'template' => 'page'
            )
        );
        
        foreach ($pages as $page_data) {
            $page = get_page_by_path($page_data['slug']);
            if (!$page) {
                wp_insert_post(array(
                    'post_title' => $page_data['title'],
                    'post_name' => $page_data['slug'],
                    'post_content' => $page_data['content'],
                    'post_status' => 'publish',
                    'post_type' => 'page',
                    'post_author' => 1
                ));
            }
        }
    }
    
    /**
     * Seed courses
     */
    private static function seed_courses() {
        global $wpdb;
        
        $courses_table = $wpdb->prefix . 'gda_courses';
        
        $courses = array(
            array(
                'slug' => 'drivers-ed',
                'title' => 'Driver\'s Education',
                'price_cents' => 34000
            ),
            array(
                'slug' => 'dip',
                'title' => 'Driver Improvement Program',
                'price_cents' => 12500
            ),
            array(
                'slug' => 'safe-sober',
                'title' => '3-Hour Safe & Sober',
                'price_cents' => 8000
            ),
            array(
                'slug' => 'private-lesson',
                'title' => 'Private Driving Lesson',
                'price_cents' => 0
            )
        );
        
        foreach ($courses as $course) {
            $existing = $wpdb->get_var($wpdb->prepare(
                "SELECT id FROM $courses_table WHERE slug = %s",
                $course['slug']
            ));
            
            if (!$existing) {
                $wpdb->insert($courses_table, $course);
            }
        }
    }
    
    /**
     * Schedule events
     */
    private static function schedule_events() {
        if (!wp_next_scheduled('gda_daily_cleanup')) {
            wp_schedule_event(time(), 'daily', 'gda_daily_cleanup');
        }
    }
}
