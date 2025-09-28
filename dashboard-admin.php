<?php
/**
 * Admin dashboard template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

if (!current_user_can('gda_manage')) {
    wp_die(__('You do not have permission to access this page.', 'gda'));
}

$registrations_handler = GDA_Registrations::get_instance();
$users_handler = GDA_Users::get_instance();
$roster_handler = GDA_Roster::get_instance();
$btw_handler = GDA_BTW::get_instance();

// Get statistics
$total_registrations = $registrations_handler->get_registration_count();
$paid_registrations = $registrations_handler->get_registration_count('paid');
$pending_registrations = $registrations_handler->get_registration_count('pending');
$user_stats = $users_handler->get_user_stats();

// Get recent registrations
$recent_registrations = $registrations_handler->get_all_registrations(10);

// Get pending instructors
$pending_instructors = $users_handler->get_pending_instructors();

// Get BTW slots
$btw_slots = $btw_handler->get_btw_slots(array('status' => 'open'));
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php _e('Admin Dashboard', 'gda'); ?></h2>
        <p class="lead"><?php _e('Manage your Good Drivers Academy system.', 'gda'); ?></p>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo $total_registrations; ?></div>
            <div class="gda-kpi-label"><?php _e('Total Registrations', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo $paid_registrations; ?></div>
            <div class="gda-kpi-label"><?php _e('Paid', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo $pending_registrations; ?></div>
            <div class="gda-kpi-label"><?php _e('Pending', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo $user_stats['students']; ?></div>
            <div class="gda-kpi-label"><?php _e('Students', 'gda'); ?></div>
        </div>
    </div>
</div>

<!-- User Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo $user_stats['instructors_approved']; ?></div>
            <div class="gda-kpi-label"><?php _e('Instructors', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo $user_stats['instructors_pending']; ?></div>
            <div class="gda-kpi-label"><?php _e('Pending Instructors', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count($btw_slots); ?></div>
            <div class="gda-kpi-label"><?php _e('Open BTW Slots', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo $user_stats['admins']; ?></div>
            <div class="gda-kpi-label"><?php _e('Admins', 'gda'); ?></div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row mb-4">
    <div class="col-12">
        <div class="gda-quick-links">
            <h4><?php _e('Quick Links', 'gda'); ?></h4>
            <div class="d-flex flex-wrap">
                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=roster')); ?>" 
                   class="btn btn-outline-primary me-2 mb-2">
                    <i class="bi bi-table"></i> <?php _e('View Roster', 'gda'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=export_csv')); ?>" 
                   class="btn btn-outline-success me-2 mb-2">
                    <i class="bi bi-download"></i> <?php _e('Export CSV', 'gda'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=export_xlsx')); ?>" 
                   class="btn btn-outline-success me-2 mb-2">
                    <i class="bi bi-file-earmark-spreadsheet"></i> <?php _e('Export XLSX', 'gda'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=export_roster_pdf')); ?>" 
                   class="btn btn-outline-danger me-2 mb-2">
                    <i class="bi bi-file-pdf"></i> <?php _e('Export PDF', 'gda'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=instructors')); ?>" 
                   class="btn btn-outline-info me-2 mb-2">
                    <i class="bi bi-people"></i> <?php _e('Manage Instructors', 'gda'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=btw')); ?>" 
                   class="btn btn-outline-warning me-2 mb-2">
                    <i class="bi bi-car-front"></i> <?php _e('BTW Sessions', 'gda'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-settings')); ?>" 
                   class="btn btn-outline-secondary me-2 mb-2">
                    <i class="bi bi-gear"></i> <?php _e('Settings', 'gda'); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Registrations -->
<div class="row mb-4">
    <div class="col-12">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('Recent Registrations', 'gda'); ?></h3>
            </div>
            
            <?php if (empty($recent_registrations)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-person-plus bi-3x text-muted mb-3"></i>
                    <h5><?php _e('No registrations yet', 'gda'); ?></h5>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><?php _e('Course', 'gda'); ?></th>
                                <th><?php _e('Student', 'gda'); ?></th>
                                <th><?php _e('Status', 'gda'); ?></th>
                                <th><?php _e('Amount', 'gda'); ?></th>
                                <th><?php _e('Submitted', 'gda'); ?></th>
                                <th><?php _e('Actions', 'gda'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_registrations as $registration): ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($registration->course_title); ?></strong><br>
                                    <small class="text-muted"><?php echo esc_html($registration->course_number); ?></small>
                                </td>
                                <td>
                                    <?php 
                                    $form_data = json_decode($registration->data, true);
                                    echo esc_html($form_data['first_name'] . ' ' . $form_data['last_name']);
                                    ?>
                                </td>
                                <td>
                                    <span class="badge <?php echo gda_get_status_badge_class($registration->status); ?>">
                                        <?php echo ucfirst($registration->status); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo gda_format_currency($registration->price_cents); ?>
                                </td>
                                <td>
                                    <?php echo gda_format_date($registration->submitted_at); ?>
                                </td>
                                <td>
                                    <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=view&id=' . $registration->id)); ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> <?php _e('View', 'gda'); ?>
                                    </a>
                                    <?php if ($registration->status === 'pending'): ?>
                                        <button type="button" class="btn btn-sm btn-success" 
                                                onclick="markPaid(<?php echo $registration->id; ?>)">
                                            <i class="bi bi-check"></i> <?php _e('Mark Paid', 'gda'); ?>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Pending Instructors -->
<?php if (!empty($pending_instructors)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('Pending Instructor Applications', 'gda'); ?></h3>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><?php _e('Name', 'gda'); ?></th>
                            <th><?php _e('Email', 'gda'); ?></th>
                            <th><?php _e('Experience', 'gda'); ?></th>
                            <th><?php _e('Applied', 'gda'); ?></th>
                            <th><?php _e('Actions', 'gda'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_instructors as $instructor): ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html($instructor->display_name); ?></strong>
                            </td>
                            <td><?php echo esc_html($instructor->user_email); ?></td>
                            <td>
                                <?php 
                                $instructor_data = $users_handler->get_instructor_data($instructor->ID);
                                echo esc_html($instructor_data['years_experience'] ?? 'N/A');
                                ?>
                            </td>
                            <td>
                                <?php echo gda_format_date($instructor->user_registered); ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-success" 
                                        onclick="approveInstructor(<?php echo $instructor->ID; ?>)">
                                    <i class="bi bi-check"></i> <?php _e('Approve', 'gda'); ?>
                                </button>
                                <a href="<?php echo esc_url(admin_url('admin.php?page=gda-admin&action=view_instructor&id=' . $instructor->ID)); ?>" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> <?php _e('View', 'gda'); ?>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- BTW Sessions -->
<div class="row">
    <div class="col-12">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('Open BTW Sessions', 'gda'); ?></h3>
            </div>
            
            <?php if (empty($btw_slots)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-calendar bi-3x text-muted mb-3"></i>
                    <h5><?php _e('No open BTW sessions', 'gda'); ?></h5>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><?php _e('Date & Time', 'gda'); ?></th>
                                <th><?php _e('Instructor', 'gda'); ?></th>
                                <th><?php _e('Location', 'gda'); ?></th>
                                <th><?php _e('Mode', 'gda'); ?></th>
                                <th><?php _e('Actions', 'gda'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($btw_slots as $slot): ?>
                            <tr>
                                <td>
                                    <strong><?php echo date('M j, Y', strtotime($slot->start_dt)); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo date('g:i A', strtotime($slot->start_dt)); ?> - 
                                        <?php echo date('g:i A', strtotime($slot->end_dt)); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php echo esc_html($slot->instructor_name ?? 'Unassigned'); ?>
                                </td>
                                <td><?php echo esc_html($slot->location); ?></td>
                                <td><?php echo ucfirst($slot->mode); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-success" 
                                            onclick="approveBTW(<?php echo $slot->id; ?>)">
                                        <i class="bi bi-check"></i> <?php _e('Approve', 'gda'); ?>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="declineBTW(<?php echo $slot->id; ?>)">
                                        <i class="bi bi-x"></i> <?php _e('Decline', 'gda'); ?>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function markPaid(registrationId) {
    if (confirm('<?php _e('Mark this registration as paid and create student account?', 'gda'); ?>')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo esc_url(admin_url('admin-post.php')); ?>';
        
        const nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'gda_mark_paid_manual';
        nonce.value = '<?php echo wp_create_nonce('gda_mark_paid_manual'); ?>';
        form.appendChild(nonce);
        
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'gda_mark_paid_manual';
        form.appendChild(action);
        
        const registrationIdInput = document.createElement('input');
        registrationIdInput.type = 'hidden';
        registrationIdInput.name = 'registration_id';
        registrationIdInput.value = registrationId;
        form.appendChild(registrationIdInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function approveInstructor(instructorId) {
    if (confirm('<?php _e('Approve this instructor application?', 'gda'); ?>')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo esc_url(admin_url('admin-post.php')); ?>';
        
        const nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'gda_approve_instructor';
        nonce.value = '<?php echo wp_create_nonce('gda_approve_instructor'); ?>';
        form.appendChild(nonce);
        
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'gda_approve_instructor';
        form.appendChild(action);
        
        const instructorIdInput = document.createElement('input');
        instructorIdInput.type = 'hidden';
        instructorIdInput.name = 'user_id';
        instructorIdInput.value = instructorId;
        form.appendChild(instructorIdInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function approveBTW(slotId) {
    if (confirm('<?php _e('Approve this BTW session?', 'gda'); ?>')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo esc_url(admin_url('admin-post.php')); ?>';
        
        const nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'gda_approve_btw';
        nonce.value = '<?php echo wp_create_nonce('gda_approve_btw'); ?>';
        form.appendChild(nonce);
        
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'gda_approve_btw';
        form.appendChild(action);
        
        const slotIdInput = document.createElement('input');
        slotIdInput.type = 'hidden';
        slotIdInput.name = 'slot_id';
        slotIdInput.value = slotId;
        form.appendChild(slotIdInput);
        
        const instructorIdInput = document.createElement('input');
        instructorIdInput.type = 'hidden';
        instructorIdInput.name = 'instructor_id';
        instructorIdInput.value = '1'; // Default instructor
        form.appendChild(instructorIdInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function declineBTW(slotId) {
    const reason = prompt('<?php _e('Please provide a reason for declining:', 'gda'); ?>');
    if (reason) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo esc_url(admin_url('admin-post.php')); ?>';
        
        const nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'gda_decline_btw';
        nonce.value = '<?php echo wp_create_nonce('gda_decline_btw'); ?>';
        form.appendChild(nonce);
        
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'gda_decline_btw';
        form.appendChild(action);
        
        const slotIdInput = document.createElement('input');
        slotIdInput.type = 'hidden';
        slotIdInput.name = 'slot_id';
        slotIdInput.value = slotId;
        form.appendChild(slotIdInput);
        
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'reason';
        reasonInput.value = reason;
        form.appendChild(reasonInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav-end.php'; ?>
