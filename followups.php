<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$lead_id = isset($_GET['lead_id']) ? intval($_GET['lead_id']) : 0;

// Get lead details
$lead = null;
if ($lead_id) {
    $stmt = $pdo->prepare("SELECT l.*, c.course_name, u.full_name as counselor_name 
                          FROM leads l 
                          LEFT JOIN courses c ON l.interested_course_id = c.id 
                          LEFT JOIN users u ON l.assigned_to = u.id 
                          WHERE l.id = ?");
    $stmt->execute([$lead_id]);
    $lead = $stmt->fetch();
}

// Handle add follow-up
if (isset($_POST['add_followup'])) {
    $followup_date = $_POST['followup_date'];
    $followup_time = $_POST['followup_time'];
    $followup_type = $_POST['followup_type'];
    $notes = $_POST['notes'];
    $status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO followups (lead_id, followup_date, followup_time, type, notes, status, created_by) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$lead_id, $followup_date, $followup_time, $followup_type, $notes, $status, $_SESSION['user_id']]);
        
        // Update lead status if provided
        if ($status && $lead_id) {
            $update_stmt = $pdo->prepare("UPDATE leads SET status = ? WHERE id = ?");
            $update_stmt->execute([$status, $lead_id]);
        }
        
        $_SESSION['success_message'] = "Follow-up added successfully!";
        header("Location: followup.php?lead_id=" . $lead_id);
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error adding follow-up: " . $e->getMessage();
    }
}

// Handle update follow-up
if (isset($_POST['update_followup'])) {
    $followup_id = $_POST['followup_id'];
    $notes = $_POST['update_notes'];
    $status = $_POST['update_status'];
    $completed = isset($_POST['completed']) ? 1 : 0;
    
    try {
        $stmt = $pdo->prepare("UPDATE followups SET notes = ?, status = ?, completed = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$notes, $status, $completed, $followup_id]);
        
        $_SESSION['success_message'] = "Follow-up updated successfully!";
        header("Location: followup.php?lead_id=" . $lead_id);
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error updating follow-up: " . $e->getMessage();
    }
}

// Handle delete follow-up
if (isset($_POST['delete_followup'])) {
    $followup_id = $_POST['followup_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM followups WHERE id = ?");
        $stmt->execute([$followup_id]);
        
        $_SESSION['success_message'] = "Follow-up deleted successfully!";
        header("Location: followup.php?lead_id=" . $lead_id);
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error deleting follow-up: " . $e->getMessage();
    }
}

// Get follow-ups for this lead
$followups = [];
if ($lead_id) {
    $stmt = $pdo->prepare("SELECT f.*, u.full_name as created_by_name 
                          FROM followups f 
                          LEFT JOIN users u ON f.created_by = u.id 
                          WHERE f.lead_id = ? 
                          ORDER BY f.followup_date DESC, f.followup_time DESC");
    $stmt->execute([$lead_id]);
    $followups = $stmt->fetchAll();
}

// Get today's follow-ups for the current user
$today_followups = $pdo->prepare("
    SELECT f.*, l.lead_name, l.phone, l.email 
    FROM followups f 
    JOIN leads l ON f.lead_id = l.id 
    WHERE f.followup_date = CURDATE() 
    AND (l.assigned_to = ? OR f.created_by = ?)
    AND f.completed = 0
    ORDER BY f.followup_time ASC
");
$today_followups->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$todays_followups = $today_followups->fetchAll();

// Get missed follow-ups (past dates, not completed)
$missed_followups = $pdo->prepare("
    SELECT f.*, l.lead_name, l.phone, l.email 
    FROM followups f 
    JOIN leads l ON f.lead_id = l.id 
    WHERE f.followup_date < CURDATE() 
    AND (l.assigned_to = ? OR f.created_by = ?)
    AND f.completed = 0
    ORDER BY f.followup_date DESC, f.followup_time DESC
");
$missed_followups->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$missed_followups_list = $missed_followups->fetchAll();

// Get upcoming follow-ups (future dates)
$upcoming_followups = $pdo->prepare("
    SELECT f.*, l.lead_name, l.phone, l.email 
    FROM followups f 
    JOIN leads l ON f.lead_id = l.id 
    WHERE f.followup_date > CURDATE() 
    AND (l.assigned_to = ? OR f.created_by = ?)
    AND f.completed = 0
    ORDER BY f.followup_date ASC, f.followup_time ASC
    LIMIT 10
");
$upcoming_followups->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$upcoming_followups_list = $upcoming_followups->fetchAll();

require_once 'header.php';
?>

<div class="followup-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1>Follow-up Management</h1>
            <div class="header-actions">
                <a href="view_leads.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Leads
                </a>
            </div>
        </div>
    </div>

    <!-- Follow-up Overview Cards -->
    <div class="overview-cards">
        <div class="card today">
            <div class="card-content">
                <div class="card-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="card-info">
                    <h3><?php echo count($todays_followups); ?></h3>
                    <p>Today's Follow-ups</p>
                </div>
            </div>
        </div>
        
        <div class="card missed">
            <div class="card-content">
                <div class="card-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="card-info">
                    <h3><?php echo count($missed_followups_list); ?></h3>
                    <p>Missed Follow-ups</p>
                </div>
            </div>
        </div>
        
        <div class="card upcoming">
            <div class="card-content">
                <div class="card-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="card-info">
                    <h3><?php echo count($upcoming_followups_list); ?></h3>
                    <p>Upcoming Follow-ups</p>
                </div>
            </div>
        </div>
        
        <div class="card total">
            <div class="card-content">
                <div class="card-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="card-info">
                    <h3><?php echo count($followups); ?></h3>
                    <p>Total Follow-ups</p>
                </div>
            </div>
        </div>
    </div>

    <div class="followup-content">
        <!-- Left Column: Follow-up Lists -->
        <div class="followup-lists">
            <!-- Today's Follow-ups -->
            <div class="list-section">
                <div class="section-header">
                    <h3><i class="fas fa-calendar-day"></i> Today's Follow-ups</h3>
                    <span class="badge"><?php echo count($todays_followups); ?></span>
                </div>
                <div class="followup-list">
                    <?php if (empty($todays_followups)): ?>
                        <div class="empty-state">
                            <i class="fas fa-check-circle"></i>
                            <p>No follow-ups scheduled for today</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($todays_followups as $followup): ?>
                        <div class="followup-item today">
                            <div class="followup-info">
                                <div class="followup-header">
                                    <h4><?php echo htmlspecialchars($followup['lead_name']); ?></h4>
                                    <span class="time"><?php echo date('g:i A', strtotime($followup['followup_time'])); ?></span>
                                </div>
                                <div class="followup-details">
                                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($followup['phone']); ?></p>
                                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($followup['email']); ?></p>
                                    <p class="notes"><?php echo htmlspecialchars($followup['notes'] ?: 'No notes'); ?></p>
                                </div>
                            </div>
                            <div class="followup-actions">
                                <a href="followup.php?lead_id=<?php echo $followup['lead_id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Missed Follow-ups -->
            <div class="list-section">
                <div class="section-header">
                    <h3><i class="fas fa-exclamation-triangle"></i> Missed Follow-ups</h3>
                    <span class="badge badge-danger"><?php echo count($missed_followups_list); ?></span>
                </div>
                <div class="followup-list">
                    <?php if (empty($missed_followups_list)): ?>
                        <div class="empty-state">
                            <i class="fas fa-check-circle"></i>
                            <p>No missed follow-ups</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($missed_followups_list as $followup): ?>
                        <div class="followup-item missed">
                            <div class="followup-info">
                                <div class="followup-header">
                                    <h4><?php echo htmlspecialchars($followup['lead_name']); ?></h4>
                                    <span class="date"><?php echo date('M d, Y', strtotime($followup['followup_date'])); ?></span>
                                </div>
                                <div class="followup-details">
                                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($followup['phone']); ?></p>
                                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($followup['email']); ?></p>
                                    <p class="notes"><?php echo htmlspecialchars($followup['notes'] ?: 'No notes'); ?></p>
                                </div>
                            </div>
                            <div class="followup-actions">
                                <a href="followup.php?lead_id=<?php echo $followup['lead_id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Upcoming Follow-ups -->
            <div class="list-section">
                <div class="section-header">
                    <h3><i class="fas fa-calendar-alt"></i> Upcoming Follow-ups</h3>
                    <span class="badge"><?php echo count($upcoming_followups_list); ?></span>
                </div>
                <div class="followup-list">
                    <?php if (empty($upcoming_followups_list)): ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-plus"></i>
                            <p>No upcoming follow-ups</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($upcoming_followups_list as $followup): ?>
                        <div class="followup-item upcoming">
                            <div class="followup-info">
                                <div class="followup-header">
                                    <h4><?php echo htmlspecialchars($followup['lead_name']); ?></h4>
                                    <span class="date"><?php echo date('M d, Y', strtotime($followup['followup_date'])); ?></span>
                                </div>
                                <div class="followup-details">
                                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($followup['phone']); ?></p>
                                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($followup['email']); ?></p>
                                    <p class="notes"><?php echo htmlspecialchars($followup['notes'] ?: 'No notes'); ?></p>
                                </div>
                            </div>
                            <div class="followup-actions">
                                <a href="followup.php?lead_id=<?php echo $followup['lead_id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Lead Details and Follow-up Form -->
        <div class="followup-details">
            <?php if ($lead): ?>
                <!-- Lead Information -->
                <div class="lead-card">
                    <div class="card-header">
                        <h3>Lead Information</h3>
                        <span class="status status-<?php echo $lead['status'] ?? 'new'; ?>">
                            <?php echo ucfirst($lead['status'] ?? 'new'); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="lead-info">
                            <div class="info-row">
                                <label>Name:</label>
                                <span><?php echo htmlspecialchars($lead['lead_name']); ?></span>
                            </div>
                            <div class="info-row">
                                <label>Email:</label>
                                <span><?php echo htmlspecialchars($lead['email']); ?></span>
                            </div>
                            <div class="info-row">
                                <label>Phone:</label>
                                <span><?php echo htmlspecialchars($lead['phone']); ?></span>
                            </div>
                            <div class="info-row">
                                <label>Course:</label>
                                <span><?php echo htmlspecialchars($lead['course_name'] ?? 'N/A'); ?></span>
                            </div>
                            <div class="info-row">
                                <label>Counselor:</label>
                                <span><?php echo htmlspecialchars($lead['counselor_name'] ?? 'Unassigned'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add New Follow-up Form -->
                <div class="followup-form-card">
                    <div class="card-header">
                        <h3>Schedule New Follow-up</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="followup-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="followup_date">Follow-up Date *</label>
                                    <input type="date" id="followup_date" name="followup_date" required 
                                           min="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="followup_time">Follow-up Time *</label>
                                    <input type="time" id="followup_time" name="followup_time" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="followup_type">Follow-up Type</label>
                                <select id="followup_type" name="followup_type">
                                    <option value="call">Phone Call</option>
                                    <option value="email">Email</option>
                                    <option value="meeting">Meeting</option>
                                    <option value="message">Message</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Update Lead Status</label>
                                <select id="status" name="status">
                                    <option value="">Keep Current Status</option>
                                    <option value="new">New</option>
                                    <option value="contacted">Contacted</option>
                                    <option value="qualified">Qualified</option>
                                    <option value="converted">Converted</option>
                                    <option value="not_interested">Not Interested</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea id="notes" name="notes" rows="4" placeholder="Add notes about this follow-up..."></textarea>
                            </div>
                            
                            <button type="submit" name="add_followup" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Schedule Follow-up
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-user-plus"></i>
                    <h3>Select a Lead</h3>
                    <p>Choose a lead from the lists or go back to view all leads</p>
                    <a href="view_leads.php" class="btn btn-primary">
                        <i class="fas fa-users"></i> View All Leads
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Follow-up History -->
    <?php if ($lead && !empty($followups)): ?>
    <div class="followup-history">
        <div class="section-header">
            <h3><i class="fas fa-history"></i> Follow-up History</h3>
        </div>
        
        <div class="history-timeline">
            <?php foreach($followups as $followup): ?>
            <div class="timeline-item <?php echo $followup['completed'] ? 'completed' : 'pending'; ?>">
                <div class="timeline-marker">
                    <i class="fas fa-<?php echo $followup['completed'] ? 'check-circle' : 'clock'; ?>"></i>
                </div>
                <div class="timeline-content">
                    <div class="timeline-header">
                        <div class="timeline-info">
                            <h4>
                                <?php echo ucfirst($followup['type']); ?> Follow-up
                                <?php if ($followup['completed']): ?>
                                    <span class="status-badge completed">Completed</span>
                                <?php else: ?>
                                    <span class="status-badge pending">Pending</span>
                                <?php endif; ?>
                            </h4>
                            <div class="timeline-meta">
                                <span class="date">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('M d, Y', strtotime($followup['followup_date'])); ?>
                                </span>
                                <span class="time">
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('g:i A', strtotime($followup['followup_time'])); ?>
                                </span>
                                <span class="creator">
                                    <i class="fas fa-user"></i>
                                    <?php echo htmlspecialchars($followup['created_by_name']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="timeline-actions">
                            <!-- Update Follow-up Form -->
                            <form method="POST" class="inline-form">
                                <input type="hidden" name="followup_id" value="<?php echo $followup['id']; ?>">
                                <input type="hidden" name="update_notes" id="update_notes_<?php echo $followup['id']; ?>" value="<?php echo htmlspecialchars($followup['notes']); ?>">
                                <input type="hidden" name="update_status" id="update_status_<?php echo $followup['id']; ?>" value="<?php echo $followup['status']; ?>">
                                
                                <button type="button" class="btn btn-sm btn-secondary" 
                                        onclick="editFollowup(<?php echo $followup['id']; ?>, '<?php echo htmlspecialchars(addslashes($followup['notes'])); ?>', '<?php echo $followup['status']; ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                
                                <button type="submit" name="update_followup" class="btn btn-sm btn-success" 
                                        onclick="document.getElementById('update_status_<?php echo $followup['id']; ?>').value = 'completed';">
                                    <i class="fas fa-check"></i> Mark Done
                                </button>
                                
                                <button type="submit" name="delete_followup" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this follow-up?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <?php if ($followup['notes']): ?>
                    <div class="timeline-notes">
                        <p><?php echo htmlspecialchars($followup['notes']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Edit Follow-up Modal -->
<div id="editFollowupModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Follow-up</h3>
            <span class="close" onclick="closeEditModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editFollowupForm" method="POST">
                <input type="hidden" name="followup_id" id="edit_followup_id">
                
                <div class="form-group">
                    <label for="edit_notes">Notes</label>
                    <textarea id="edit_notes" name="update_notes" rows="4" placeholder="Update follow-up notes..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit_status">Status</label>
                    <select id="edit_status" name="update_status">
                        <option value="scheduled">Scheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="rescheduled">Rescheduled</option>
                    </select>
                </div>
                
                <div class="form-check">
                    <input type="checkbox" id="edit_completed" name="completed" value="1">
                    <label for="edit_completed">Mark as completed</label>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
            <button type="submit" form="editFollowupForm" name="update_followup" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Follow-up
            </button>
        </div>
    </div>
</div>

<script>
    // Set minimum date to today for new follow-ups
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('followup_date').min = today;
        
        // Set default time to next hour
        const nextHour = new Date();
        nextHour.setHours(nextHour.getHours() + 1);
        document.getElementById('followup_time').value = 
            nextHour.getHours().toString().padStart(2, '0') + ':00';
    });

    function editFollowup(followupId, notes, status) {
        document.getElementById('edit_followup_id').value = followupId;
        document.getElementById('edit_notes').value = notes;
        document.getElementById('edit_status').value = status;
        document.getElementById('editFollowupModal').style.display = 'block';
    }

    function closeEditModal() {
        document.getElementById('editFollowupModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('editFollowupModal');
        if (event.target === modal) {
            closeEditModal();
        }
    }
</script>

<style>
    .followup-page {
        padding: 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 30px;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-content h1 {
        margin: 0;
        color: #2c3e50;
        font-size: 2rem;
    }

    /* Overview Cards */
    .overview-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-left: 4px solid #3498db;
    }

    .card.today { border-left-color: #3498db; }
    .card.missed { border-left-color: #e74c3c; }
    .card.upcoming { border-left-color: #f39c12; }
    .card.total { border-left-color: #27ae60; }

    .card-content {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .card-icon {
        font-size: 2rem;
        opacity: 0.8;
    }

    .card.today .card-icon { color: #3498db; }
    .card.missed .card-icon { color: #e74c3c; }
    .card.upcoming .card-icon { color: #f39c12; }
    .card.total .card-icon { color: #27ae60; }

    .card-info h3 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: bold;
        color: #2c3e50;
    }

    .card-info p {
        margin: 5px 0 0 0;
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    /* Main Content Layout */
    .followup-content {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 30px;
        margin-bottom: 40px;
    }

    /* Follow-up Lists */
    .followup-lists {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .list-section {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: #f8f9fa;
        border-bottom: 1px solid #e1e5e9;
    }

    .section-header h3 {
        margin: 0;
        color: #2c3e50;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .badge {
        background: #3498db;
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: bold;
    }

    .badge-danger {
        background: #e74c3c;
    }

    .followup-list {
        max-height: 300px;
        overflow-y: auto;
    }

    .followup-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 15px 20px;
        border-bottom: 1px solid #f1f2f6;
        transition: background-color 0.2s ease;
    }

    .followup-item:hover {
        background: #f8f9fa;
    }

    .followup-item.missed {
        border-left: 3px solid #e74c3c;
    }

    .followup-item.today {
        border-left: 3px solid #3498db;
    }

    .followup-item.upcoming {
        border-left: 3px solid #f39c12;
    }

    .followup-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .followup-header h4 {
        margin: 0;
        color: #2c3e50;
        font-size: 1rem;
    }

    .time, .date {
        font-size: 0.8rem;
        color: #7f8c8d;
        font-weight: 500;
    }

    .followup-details p {
        margin: 4px 0;
        font-size: 0.85rem;
        color: #5d6d7e;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .followup-details .notes {
        font-style: italic;
        margin-top: 8px;
        color: #7f8c8d;
    }

    .followup-actions {
        flex-shrink: 0;
        margin-left: 15px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.8rem;
    }

    /* Follow-up Details Sidebar */
    .followup-details {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .lead-card, .followup-form-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        border-bottom: 1px solid #e1e5e9;
    }

    .card-header h3 {
        margin: 0;
        color: #2c3e50;
        font-size: 1.1rem;
    }

    .card-body {
        padding: 20px;
    }

    .lead-info {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
    }

    .info-row label {
        font-weight: 600;
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    .info-row span {
        color: #2c3e50;
        font-weight: 500;
    }

    /* Form Styles */
    .followup-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group label {
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 10px;
        border: 1px solid #dce1e7;
        border-radius: 4px;
        font-size: 0.9rem;
        transition: border-color 0.2s ease;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-check input {
        margin: 0;
    }

    /* Follow-up History */
    .followup-history {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .history-timeline {
        padding: 20px;
    }

    .timeline-item {
        display: flex;
        gap: 20px;
        padding: 20px 0;
        border-left: 2px solid #e1e5e9;
        margin-left: 15px;
        position: relative;
    }

    .timeline-item:last-child {
        border-left: 2px solid transparent;
    }

    .timeline-marker {
        position: absolute;
        left: -21px;
        top: 20px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #e1e5e9;
        color: #7f8c8d;
    }

    .timeline-item.completed .timeline-marker {
        border-color: #27ae60;
        color: #27ae60;
    }

    .timeline-item.pending .timeline-marker {
        border-color: #f39c12;
        color: #f39c12;
    }

    .timeline-content {
        flex: 1;
    }

    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .timeline-info h4 {
        margin: 0 0 8px 0;
        color: #2c3e50;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .status-badge {
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 0.7rem;
        font-weight: bold;
        text-transform: uppercase;
    }

    .status-badge.completed {
        background: #d5f4e6;
        color: #27ae60;
    }

    .status-badge.pending {
        background: #fdebd0;
        color: #f39c12;
    }

    .timeline-meta {
        display: flex;
        gap: 15px;
        font-size: 0.8rem;
        color: #7f8c8d;
    }

    .timeline-meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .timeline-actions {
        display: flex;
        gap: 5px;
    }

    .inline-form {
        display: flex;
        gap: 5px;
    }

    .timeline-notes {
        background: #f8f9fa;
        padding: 12px 15px;
        border-radius: 6px;
        border-left: 3px solid #3498db;
    }

    .timeline-notes p {
        margin: 0;
        color: #2c3e50;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    /* Empty States */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .empty-state h3 {
        margin: 0 0 10px 0;
        color: #2c3e50;
    }

    .empty-state p {
        margin: 0 0 20px 0;
    }

    /* Status Styles */
    .status {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: bold;
        text-transform: uppercase;
    }

    .status-new { background: #e8f4fd; color: #3498db; }
    .status-contacted { background: #fef5e7; color: #f39c12; }
    .status-qualified { background: #f4ecf7; color: #9b59b6; }
    .status-converted { background: #eafaf1; color: #27ae60; }
    .status-not_interested { background: #fdedec; color: #e74c3c; }

    /* Modal Styles */
    .modal {
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 0;
        border-radius: 8px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .modal-header {
        padding: 20px;
        border-bottom: 1px solid #e1e5e9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        margin: 0;
        color: #2c3e50;
    }

    .close {
        color: #aaa;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
    }

    .close:hover {
        color: #000;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 20px;
        border-top: 1px solid #e1e5e9;
        text-align: right;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .followup-content {
            grid-template-columns: 1fr;
        }
        
        .followup-details {
            order: -1;
        }
    }

    @media (max-width: 768px) {
        .overview-cards {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .timeline-header {
            flex-direction: column;
            gap: 10px;
        }
        
        .timeline-actions {
            align-self: flex-start;
        }
    }

    @media (max-width: 480px) {
        .overview-cards {
            grid-template-columns: 1fr;
        }
        
        .header-content {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }
    }
</style>