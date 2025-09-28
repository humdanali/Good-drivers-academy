<?php
/**
 * Instructor dashboard template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$current_user = wp_get_current_user();
$btw_handler = GDA_BTW::get_instance();
$user_btw_slots = $btw_handler->get_user_btw_slots($current_user->ID);
$registrations_handler = GDA_Registrations::get_instance();
$all_registrations = $registrations_handler->get_all_registrations(10);
?>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav.php'; ?>

<div class="row">
    <div class="col-12">
        <h2><?php _e('Instructor Dashboard', 'gda'); ?></h2>
        <p class="lead"><?php printf(__('Welcome back, %s!', 'gda'), $current_user->first_name); ?></p>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count($user_btw_slots); ?></div>
            <div class="gda-kpi-label"><?php _e('Total Sessions', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count(array_filter($user_btw_slots, function($s) { return $s->status === 'booked'; })); ?></div>
            <div class="gda-kpi-label"><?php _e('Scheduled', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count(array_filter($user_btw_slots, function($s) { return $s->status === 'completed'; })); ?></div>
            <div class="gda-kpi-label"><?php _e('Completed', 'gda'); ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="gda-kpi">
            <div class="gda-kpi-number"><?php echo count(array_filter($user_btw_slots, function($s) { return $s->status === 'open'; })); ?></div>
            <div class="gda-kpi-label"><?php _e('Available', 'gda'); ?></div>
        </div>
    </div>
</div>

<!-- My BTW Sessions -->
<div class="row">
    <div class="col-12">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('My BTW Sessions', 'gda'); ?></h3>
            </div>
            
            <?php if (empty($user_btw_slots)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-calendar bi-3x text-muted mb-3"></i>
                    <h5><?php _e('No sessions scheduled', 'gda'); ?></h5>
                    <p class="text-muted"><?php _e('Create a new session slot to get started.', 'gda'); ?></p>
                    <button type="button" class="btn btn-gda-primary" data-bs-toggle="modal" data-bs-target="#createSlotModal">
                        <?php _e('Create Session Slot', 'gda'); ?>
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
                                <th><?php _e('Student', 'gda'); ?></th>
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
                                    <?php if ($slot->assigned_registration_id): ?>
                                        <?php 
                                        $registration = gda_get_registration($slot->assigned_registration_id);
                                        if ($registration) {
                                            $form_data = json_decode($registration->data, true);
                                            echo esc_html($form_data['first_name'] . ' ' . $form_data['last_name']);
                                        }
                                        ?>
                                    <?php else: ?>
                                        <span class="text-muted"><?php _e('Not assigned', 'gda'); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($slot->status === 'booked'): ?>
                                        <button type="button" class="btn btn-sm btn-success" 
                                                onclick="markCompleted(<?php echo $slot->id; ?>)">
                                            <i class="bi bi-check"></i> <?php _e('Complete', 'gda'); ?>
                                        </button>
                                    <?php elseif ($slot->status === 'open'): ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="cancelSlot(<?php echo $slot->id; ?>)">
                                            <i class="bi bi-x"></i> <?php _e('Cancel', 'gda'); ?>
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

<!-- Recent Registrations -->
<div class="row">
    <div class="col-12">
        <div class="gda-card">
            <div class="gda-card-header">
                <h3 class="gda-card-title"><?php _e('Recent Registrations', 'gda'); ?></h3>
            </div>
            
            <?php if (empty($all_registrations)): ?>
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
                                <th><?php _e('Submitted', 'gda'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_registrations as $registration): ?>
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
                                    <?php echo gda_format_date($registration->submitted_at); ?>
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

<!-- Create Slot Modal -->
<div class="modal fade" id="createSlotModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php _e('Create Session Slot', 'gda'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <div class="modal-body">
                    <?php wp_nonce_field('gda_create_btw_slot', 'gda_create_btw_slot'); ?>
                    <input type="hidden" name="action" value="gda_create_btw_slot">
                    <input type="hidden" name="instructor_id" value="<?php echo $current_user->ID; ?>">
                    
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <?php _e('Cancel', 'gda'); ?>
                    </button>
                    <button type="submit" class="btn btn-gda-primary">
                        <?php _e('Create Slot', 'gda'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function markCompleted(slotId) {
    if (confirm('<?php _e('Mark this session as completed?', 'gda'); ?>')) {
        // Create a form to submit the completion
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo esc_url(admin_url('admin-post.php')); ?>';
        
        const nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'gda_complete_btw';
        nonce.value = '<?php echo wp_create_nonce('gda_complete_btw'); ?>';
        form.appendChild(nonce);
        
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'gda_complete_btw';
        form.appendChild(action);
        
        const slotIdInput = document.createElement('input');
        slotIdInput.type = 'hidden';
        slotIdInput.name = 'slot_id';
        slotIdInput.value = slotId;
        form.appendChild(slotIdInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function cancelSlot(slotId) {
    if (confirm('<?php _e('Cancel this session slot?', 'gda'); ?>')) {
        // Create a form to submit the cancellation
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo esc_url(admin_url('admin-post.php')); ?>';
        
        const nonce = document.createElement('input');
        nonce.type = 'hidden';
        nonce.name = 'gda_cancel_slot';
        nonce.value = '<?php echo wp_create_nonce('gda_cancel_slot'); ?>';
        form.appendChild(nonce);
        
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'gda_cancel_slot';
        form.appendChild(action);
        
        const slotIdInput = document.createElement('input');
        slotIdInput.type = 'hidden';
        slotIdInput.name = 'slot_id';
        slotIdInput.value = slotId;
        form.appendChild(slotIdInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include GDA_PLUGIN_DIR . 'templates/partials-nav-end.php'; ?>
