<?php
/**
 * Student dashboard template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$current_user = wp_get_current_user();
$registrations_handler = GDA_Registrations::get_instance();
$registrations = $registrations_handler->get_user_registrations($current_user->ID);
$btw_handler = GDA_BTW::get_instance();
$user_btw_slots = $btw_handler->get_user_btw_slots($current_user->ID);
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php _e('Student Dashboard', 'gda'); ?></h2>
        <p class="lead"><?php printf(__('Welcome back, %s!', 'gda'), $current_user->first_name); ?></p>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count($registrations); ?></div>
            <div class="gda-kpi-label"><?php _e('Total Registrations', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count(array_filter($registrations, function($r) { return $r->status === 'paid'; })); ?></div>
            <div class="gda-kpi-label"><?php _e('Paid Courses', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count(array_filter($registrations, function($r) { return $r->status === 'pending'; })); ?></div>
            <div class="gda-kpi-label"><?php _e('Pending Payments', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count($user_btw_slots); ?></div>
            <div class="gda-kpi-label"><?php _e('BTW Sessions', 'gda'); ?></div>
        </div>
    </div>
</div>

<!-- My Registrations -->
<div class="row">
    <div class="col-12">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('My Registrations', 'gda'); ?></h3>
            </div>
            
            <?php if (empty($registrations)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-book bi-3x text-muted mb-3"></i>
                    <h5><?php _e('No registrations yet', 'gda'); ?></h5>
                    <p class="text-muted"><?php _e('Register for a course to get started.', 'gda'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('courses'))); ?>" class="btn btn-gda-primary">
                        <?php _e('Browse Courses', 'gda'); ?>
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><?php _e('Course', 'gda'); ?></th>
                                <th><?php _e('Course Number', 'gda'); ?></th>
                                <th><?php _e('Status', 'gda'); ?></th>
                                <th><?php _e('Amount', 'gda'); ?></th>
                                <th><?php _e('Submitted', 'gda'); ?></th>
                                <th><?php _e('Actions', 'gda'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registrations as $registration): ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($registration->course_title); ?></strong>
                                </td>
                                <td>
                                    <code><?php echo esc_html($registration->course_number); ?></code>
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

<!-- BTW Sessions -->
<div class="row">
    <div class="col-12">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('Behind the Wheel Sessions', 'gda'); ?></h3>
            </div>
            
            <?php if (empty($user_btw_slots)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-car-front bi-3x text-muted mb-3"></i>
                    <h5><?php _e('No BTW sessions scheduled', 'gda'); ?></h5>
                    <p class="text-muted"><?php _e('Request a BTW session to get started.', 'gda'); ?></p>
                    <button type="button" class="btn btn-gda-primary" data-bs-toggle="modal" data-bs-target="#btwRequestModal">
                        <?php _e('Request BTW Session', 'gda'); ?>
                    </button>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><?php _e('Date & Time', 'gda'); ?></th>
                                <th><?php _e('Location', 'gda'); ?></th>
                                <th><?php _e('Mode', 'gda'); ?></th>
                                <th><?php _e('Status', 'gda'); ?></th>
                                <th><?php _e('Actions', 'gda'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user_btw_slots as $slot): ?>
                            <tr>
                                <td>
                                    <strong><?php echo date('M j, Y', strtotime($slot->start_dt)); ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo date('g:i A', strtotime($slot->start_dt)); ?> - 
                                        <?php echo date('g:i A', strtotime($slot->end_dt)); ?>
                                    </small>
                                </td>
                                <td><?php echo esc_html($slot->location); ?></td>
                                <td><?php echo ucfirst($slot->mode); ?></td>
                                <td>
                                    <span class="badge <?php echo gda_get_status_badge_class($slot->status); ?>">
                                        <?php echo ucfirst($slot->status); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($slot->status === 'booked'): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="cancelBTWSlot(<?php echo $slot->id; ?>)">
                                            <i class="bi bi-x-circle"></i> <?php _e('Cancel', 'gda'); ?>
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

<!-- BTW Request Modal -->
<div class="modal fade" id="btwRequestModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php _e('Request BTW Session', 'gda'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <div class="modal-body">
                    <?php wp_nonce_field('gda_request_btw', 'gda_request_btw'); ?>
                    <input type="hidden" name="action" value="gda_request_btw">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_dt" class="form-label"><?php _e('Start Date & Time', 'gda'); ?> *</label>
                                <input type="datetime-local" class="form-control" id="start_dt" name="start_dt" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_dt" class="form-label"><?php _e('End Date & Time', 'gda'); ?> *</label>
                                <input type="datetime-local" class="form-control" id="end_dt" name="end_dt" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="location" class="form-label"><?php _e('Location', 'gda'); ?> *</label>
                                <input type="text" class="form-control" id="location" name="location" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mode" class="form-label"><?php _e('Mode', 'gda'); ?> *</label>
                                <select class="form-control" id="mode" name="mode" required>
                                    <option value=""><?php _e('Select Mode', 'gda'); ?></option>
                                    <option value="in_person"><?php _e('In Person', 'gda'); ?></option>
                                    <option value="virtual"><?php _e('Virtual', 'gda'); ?></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label"><?php _e('Additional Notes', 'gda'); ?></label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <?php _e('Cancel', 'gda'); ?>
                    </button>
                    <button type="submit" class="btn btn-gda-primary">
                        <?php _e('Submit Request', 'gda'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function cancelBTWSlot(slotId) {
    if (confirm('<?php _e('Are you sure you want to cancel this BTW session?', 'gda'); ?>')) {
        // Create a form to submit the cancellation
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo esc_url(admin_url('admin-post.php')); ?>';
        
        const nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'gda_cancel_btw';
        nonce.value = '<?php echo wp_create_nonce('gda_cancel_btw'); ?>';
        form.appendChild(nonce);
        
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'gda_cancel_btw';
        form.appendChild(action);
        
        const slotIdInput = document.createElement('input');
        slotIdInput.type = 'hidden';
        slotIdInput.name = 'slot_id';
        slotIdInput.value = slotId;
        form.appendChild(slotIdInput);
        
        const reason = document.createElement('input');
        reason.type = 'hidden';
        reason.name = 'reason';
        reason.value = 'Student requested cancellation';
        form.appendChild(reason);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav-end.php'; ?>
