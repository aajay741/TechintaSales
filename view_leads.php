<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Handle delete lead
if (isset($_POST['delete_lead'])) {
    $lead_id = $_POST['lead_id'];
    
    try {
        // Delete related follow-ups first (if you have followups table)
        // $pdo->prepare("DELETE FROM followups WHERE lead_id = ?")->execute([$lead_id]);
        
        // Delete the lead
        $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
        $stmt->execute([$lead_id]);
        
        $_SESSION['success_message'] = "Lead deleted successfully!";
        header("Location: view_leads.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error deleting lead: " . $e->getMessage();
        header("Location: view_leads.php");
        exit();
    }
}

// Get leads data
$leads = $pdo->query("SELECT l.*, c.course_name, u.full_name as counselor_name 
                     FROM leads l 
                     LEFT JOIN courses c ON l.interested_course_id = c.id 
                     LEFT JOIN users u ON l.assigned_to = u.id 
                     ORDER BY l.created_at DESC")->fetchAll();

$courses = $pdo->query("SELECT * FROM courses WHERE is_active = 1")->fetchAll();

// Get statistics counts
$total_leads = $pdo->query("SELECT COUNT(*) as count FROM leads")->fetch()['count'];
$new_leads = $pdo->query("SELECT COUNT(*) as count FROM leads WHERE status = 'new' OR status IS NULL")->fetch()['count'];
$contacted_leads = $pdo->query("SELECT COUNT(*) as count FROM leads WHERE status = 'contacted'")->fetch()['count'];
$qualified_leads = $pdo->query("SELECT COUNT(*) as count FROM leads WHERE status = 'qualified'")->fetch()['count'];
$converted_leads = $pdo->query("SELECT COUNT(*) as count FROM leads WHERE status = 'converted'")->fetch()['count'];

// Get today's leads count
$todays_leads = $pdo->query("SELECT COUNT(*) as count FROM leads WHERE DATE(created_at) = CURDATE()")->fetch()['count'];

// Get leads by course counts
$course_counts = $pdo->query("
    SELECT c.course_name, COUNT(l.id) as lead_count 
    FROM courses c 
    LEFT JOIN leads l ON c.id = l.interested_course_id 
    WHERE c.is_active = 1 
    GROUP BY c.id, c.course_name
")->fetchAll();

require_once 'header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="header-content">
        <div class="header-title">
            <h1>Leads</h1>
        </div>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="showFilters()">
                <i class="fas fa-filter"></i> Filter
            </button>
            <button class="btn btn-secondary" onclick="importLeads()">
                <i class="fas fa-upload"></i> Import
            </button>
            <a href="leads.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Lead
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-container">
    <div class="stats-row">
        <div class="stat-card total">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_leads; ?></h3>
                <p>Total Leads</p>
            </div>
        </div>
        <div class="stat-card new">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $new_leads; ?></h3>
                <p>New Leads</p>
            </div>
        </div>
        <div class="stat-card contacted">
            <div class="stat-icon">
                <i class="fas fa-phone"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $contacted_leads; ?></h3>
                <p>Contacted</p>
            </div>
        </div>
        <div class="stat-card qualified">
            <div class="stat-icon">
                <i class="fas fa-bullseye"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $qualified_leads; ?></h3>
                <p>Qualified</p>
            </div>
        </div>
        <div class="stat-card converted">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $converted_leads; ?></h3>
                <p>Converted</p>
            </div>
        </div>
        <div class="stat-card today">
            <div class="stat-icon">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $todays_leads; ?></h3>
                <p>Today's Leads</p>
            </div>
        </div>
    </div>
</div>


<!-- Search and Filter Bar -->
<div class="search-filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Search leads by name, email, phone...">
    </div>
    <div class="filter-options">
        <select id="statusFilter">
            <option value="">All Statuses</option>
            <option value="new">New</option>
            <option value="contacted">Contacted</option>
            <option value="qualified">Qualified</option>
            <option value="converted">Converted</option>
        </select>
        <select id="courseFilter">
            <option value="">All Courses</option>
            <?php foreach($courses as $course): ?>
                <option value="<?php echo $course['id']; ?>"><?php echo htmlspecialchars($course['course_name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<!-- Main Content with Side Panel -->
<div class="main-content-with-panel">
    <!-- All Leads Table -->
    <div class="table-section">
            <?php if (empty($leads)): ?>
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <h3>No Leads Found</h3>
                    <p>Start by adding your first lead.</p>
                    <a href="leads.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add First Lead
                    </a>
                </div>
            <?php else: ?>
                <table class="leads-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Lead Name</th>
                            <th>Phone Number</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($leads as $lead): ?>
                        <tr>
                            <td><strong class="lead-id">#<?php echo $lead['id']; ?></strong></td>
                            <td>
                                <div class="lead-name-cell">
                                
                                    <strong><?php echo htmlspecialchars($lead['lead_name']); ?></strong>
                                </div>
                            </td>
                            <td class="contact-info">
                           <strong><?php echo htmlspecialchars($lead['phone']); ?></strong>

                            </td>
                            <td><strong><?php echo htmlspecialchars($lead['course_name'] ?? 'N/A'); ?></strong></td>
                            <td>
                                <span class="status-<?php echo $lead['status'] ?? 'new'; ?>">
                                    <?php echo ucfirst($lead['status'] ?? 'new'); ?>
                                </span>
                            </td>

                            <td><strong><?php echo date('M d, Y', strtotime($lead['created_at'])); ?></strong></td>
                            <td>
                                <div class="action-buttons">
                                    <button onclick="viewLead(<?php echo $lead['id']; ?>)" 
                                            class="action-btn view" 
                                            title="View Lead">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <button onclick="confirmDelete(<?php echo $lead['id']; ?>, '<?php echo htmlspecialchars(addslashes($lead['lead_name'])); ?>')" 
                                            class="action-btn delete" 
                                            title="Delete Lead">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
    </div>

    <!-- Lead Details Panel -->
    <div id="leadDetailsPanel" class="lead-details-panel">

        <div class="panel-content">
            <div class="loading-state" id="loadingState">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Loading lead details...</p>
            </div>
            <div class="lead-details" id="leadDetails" style="display: none;">
                <!-- Lead details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirm Delete</h3>
            <span class="close" onclick="closeDeleteModal()">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete lead: <strong id="deleteLeadName"></strong>?</p>
            <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <form id="deleteForm" method="POST" style="display: inline;">
                <input type="hidden" name="lead_id" id="deleteLeadId">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                <button type="submit" name="delete_lead" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete Lead
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function searchLeads(query) {
        console.log('Searching for:', query);
        const rows = document.querySelectorAll('.leads-table tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query.toLowerCase()) ? '' : 'none';
        });
    }

    function showFilters() {
        alert('Showing filters...');
        // Your existing filter logic
    }

    function importLeads() {
        const fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.accept = '.csv';
        fileInput.style.display = 'none';
        fileInput.onchange = function(e) {
            const file = e.target.files[0];
            if (file) {
                alert('Importing file: ' + file.name);
            }
        };
        document.body.appendChild(fileInput);
        fileInput.click();
        document.body.removeChild(fileInput);
    }

    // View lead functionality
    function viewLead(leadId) {
        // Show loading state
        document.getElementById('loadingState').style.display = 'block';
        document.getElementById('leadDetails').style.display = 'none';
        
        // Show the panel
        document.getElementById('leadDetailsPanel').classList.add('active');
        
        // Fetch lead details via AJAX
        fetch('get_lead_details.php?lead_id=' + leadId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayLeadDetails(data.lead);
                } else {
                    alert('Error loading lead details: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading lead details');
            });
    }

    function displayLeadDetails(lead) {
        const detailsContainer = document.getElementById('leadDetails');
        
        // Format the lead details HTML
        detailsContainer.innerHTML = `
            <div class="lead-header">
                 <button class="close-panel" onclick="closeLeadPanel()">
                <i class="fas fa-times"></i>
            </button>
                <div class="lead-title">
                    <h1>${lead.lead_name}</h1>
                    
                    <span class="status-badge status-${lead.status || 'new'}">${(lead.status || 'new').charAt(0).toUpperCase() + (lead.status || 'new').slice(1)}</span>

                </div>
            </div>
            
            <div class="lead-section">
                <h4><i class="fas fa-info-circle"></i> Basic Information</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Lead ID:</label>
                        <span>#${lead.id}</span>
                    </div>
                    <div class="info-item">
                        <label>Email:</label>
                        <span>${lead.email || 'N/A'}</span>
                    </div>
                    <div class="info-item">
                        <label>Phone:</label>
                        <span>${lead.phone || 'N/A'}</span>
                    </div>
                    <div class="info-item">
                        <label>Course:</label>
                        <span>${lead.course_name || 'N/A'}</span>
                    </div>
                    <div class="info-item">
                        <label>Counselor:</label>
                        <span>${lead.counselor_name || 'Unassigned'}</span>
                    </div>
                    <div class="info-item">
                        <label>Created:</label>
                        <span>${new Date(lead.created_at).toLocaleDateString()}</span>
                    </div>
                </div>
            </div>
            
            ${lead.source ? `
            <div class="lead-section">
                <h4><i class="fas fa-source"></i> Source Information</h4>
                <div class="info-item">
                    <label>Source:</label>
                    <span>${lead.source}</span>
                </div>
            </div>
            ` : ''}
            
            ${lead.notes ? `
            <div class="lead-section">
                <h4><i class="fas fa-sticky-note"></i> Notes</h4>
                <div class="notes-content">
                    ${lead.notes}
                </div>
            </div>
            ` : ''}
            
            <div class="lead-actions">
                <a href="followup.php?lead_id=${lead.id}" class="btn btn-primary">
                    <i class="fas fa-comment-dots"></i> Add Follow-up
                </a>
                <a href="convert.php?lead_id=${lead.id}" class="btn btn-success">
                    <i class="fas fa-check-circle"></i> Convert Lead
                </a>
                <a href="leads.php?edit=${lead.id}" class="btn btn-secondary">
                    <i class="fas fa-edit"></i> Edit Lead
                </a>
            </div>
        `;
        
        // Hide loading and show details
        document.getElementById('loadingState').style.display = 'none';
        detailsContainer.style.display = 'block';
    }

    function closeLeadPanel() {
        document.getElementById('leadDetailsPanel').classList.remove('active');
    }

    // Delete lead functionality
    function confirmDelete(leadId, leadName) {
        document.getElementById('deleteLeadId').value = leadId;
        document.getElementById('deleteLeadName').textContent = leadName;
        document.getElementById('deleteModal').style.display = 'block';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target === modal) {
            closeDeleteModal();
        }
    }

    // Add real-time search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                searchLeads(e.target.value);
            });
        }
        
        // Add filter functionality
        const statusFilter = document.getElementById('statusFilter');
        const courseFilter = document.getElementById('courseFilter');
        
        if (statusFilter) {
            statusFilter.addEventListener('change', filterLeads);
        }
        
        if (courseFilter) {
            courseFilter.addEventListener('change', filterLeads);
        }
    });

    function filterLeads() {
        const statusValue = document.getElementById('statusFilter').value;
        const courseValue = document.getElementById('courseFilter').value;
        
        const rows = document.querySelectorAll('.leads-table tbody tr');
        rows.forEach(row => {
            const statusCell = row.querySelector('.status-new, .status-contacted, .status-qualified, .status-converted');
            const courseCell = row.cells[3]; // Course column
            
            let statusMatch = true;
            let courseMatch = true;
            
            if (statusValue) {
                const rowStatus = statusCell.className.replace('status-', '');
                statusMatch = rowStatus === statusValue;
            }
            
            if (courseValue) {
                // This would need to be adjusted based on how course IDs are stored in the table
                courseMatch = courseCell.textContent.includes(courseValue);
            }
            
            row.style.display = statusMatch && courseMatch ? '' : 'none';
        });
    }
</script>

<style>
    /* Global Styles */
    :root {
        --primary-dark: #0d47a1;
        --primary-light: #42a5f5;
        --secondary-color: #546e7a;
        --success-color: #2e7d32;
        --warning-color: #f57c00;
        --danger-color: #d32f2f;
        --light-gray: #f5f5f5;
        --medium-gray: #e0e0e0;
        --dark-gray: #424242;
        --text-color: #333;
        --text-light: #757575;
        --white: #ffffff;
        --shadow: 0 2px 10px rgba(0,0,0,0.1);
        --border-radius: 6px;
    }
    
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
        color: var(--text-color);
        line-height: 1.6;
    }
    
    /* Page Header */
    .page-header {
        background: var(--white);
        padding: 16px; 
        margin-bottom: 20px;
    }
    
    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .header-title h1 {
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 5px;
    }
    
    .header-title p {
        color: var(--text-light);
        font-size: 0.9rem;
    }
    
    .header-actions {
        display: flex;
        gap: 10px;
    }
    
    /* Button Styles */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: none;
        border-radius: var(--border-radius);
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    
    .btn-primary {
        background-color: var(--primary-color);
        color: var(--white);
    }
    
    .btn-primary:hover {
        background-color: var(--primary-dark);
    }
    
    .btn-secondary {
        background-color: var(--light-gray);
        color: var(--text-color);
        border: 1px solid var(--medium-gray);
    }
    
    .btn-secondary:hover {
        background-color: var(--medium-gray);
    }
    
    .btn-success {
        background-color: var(--success-color);
        color: var(--white);
    }
    
    .btn-success:hover {
        background-color: #1b5e20;
    }
    
    .btn-danger {
        background-color: var(--danger-color);
        color: var(--white);
    }
    
    .btn-danger:hover {
        background-color: #b71c1c;
    }
    
    /* Statistics Styles */
    .stats-container {
        padding: 0 30px 20px;
    }
    
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: var(--white);
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        transition: transform 0.2s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
    }
    
    .stat-card.total { border-top-color: var(--primary-color); }
    .stat-card.new { border-top-color: var(--danger-color); }
    .stat-card.contacted { border-top-color: var(--warning-color); }
    .stat-card.qualified { border-top-color: #9c27b0; }
    .stat-card.converted { border-top-color: var(--success-color); }
    .stat-card.today { border-top-color: #00acc1; }
    
    .stat-icon {
        font-size: 2rem;
        margin-right: 15px;
        opacity: 0.8;
    }
    
    .stat-card.total .stat-icon { color: var(--primary-color); }
    .stat-card.new .stat-icon { color: var(--danger-color); }
    .stat-card.contacted .stat-icon { color: var(--warning-color); }
    .stat-card.qualified .stat-icon { color: #9c27b0; }
    .stat-card.converted .stat-icon { color: var(--success-color); }
    .stat-card.today .stat-icon { color: #00acc1; }
    
    .stat-info h3 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: bold;
        color: var(--dark-gray);
    }
    
    .stat-info p {
        margin: 5px 0 0 0;
        color: var(--text-light);
        font-size: 0.9rem;
    }
    
    .stats-section {
        background: var(--white);
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: var(--shadow);
        margin: 0 30px 20px;
    }
    
    .stats-section h3 {
        margin: 0 0 15px 0;
        color: var(--dark-gray);
        font-size: 1.1rem;
        font-weight: 600;
    }
    
    .course-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 10px;
    }
    
    .course-stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 15px;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border-left: 3px solid var(--primary-color);
    }
    
    .course-name {
        font-weight: 500;
        color: var(--text-color);
    }
    
    .course-count {
        background: var(--primary-color);
        color: var(--white);
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: bold;
    }
    
    .no-data {
        text-align: center;
        color: var(--text-light);
        font-style: italic;
        padding: 20px;
    }
    
    /* Search and Filter Bar */
    .search-filter-bar {
        display: flex;
        gap: 15px;
        padding: 0 30px 20px;
        align-items: center;
    }
    
    .search-box {
        position: relative;
        flex: 1;
        max-width: 400px;
    }
    
    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }
    
    .search-box input {
        width: 100%;
        padding: 10px 15px 10px 40px;
        border: 1px solid var(--medium-gray);
        border-radius: var(--border-radius);
        font-size: 0.9rem;
        transition: border-color 0.2s;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: var(--primary-color);
    }
    
    .filter-options {
        display: flex;
        gap: 10px;
    }
    
    .filter-options select {
        padding: 10px 15px;
        border: 1px solid var(--medium-gray);
        border-radius: var(--border-radius);
        font-size: 0.9rem;
        background-color: var(--white);
        cursor: pointer;
    }
    
    /* Main Content Layout */
    .main-content-with-panel {
        display: flex;
        gap: 20px;
        padding: 0 30px 30px;
        align-items: flex-start;
    }
    
    .table-section {
        flex: 3;
        min-width: 0;
    }
    

    
    /* Table Styles */
    .leads-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .leads-table thead {
        background-color: var(--light-gray);
    }
    
    .leads-table th {
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        color: var(--dark-gray);
        font-size: 0.9rem;
        border-bottom: 1px solid var(--medium-gray);
    }
    
    .leads-table td {
        padding: 15px 12px;
        border-bottom: 1px solid var(--medium-gray);
    }
    
    .leads-table tbody tr {
        transition: background-color 0.2s;
    }
    
    .leads-table tbody tr:hover {
        background-color: #f9f9f9;
    }
    
    .lead-id {
        color: var(--text-light);
    }
    
    .lead-name-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .counselor-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
   
    .contact-info {
        font-size: 0.9rem;
    }
 
    /* Status Badges */
    .status-new, .status-badge.status-new {
        background-color: #ffebee;
        color: var(--danger-color);
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .status-contacted, .status-badge.status-contacted {
        background-color: #fff3e0;
        color: var(--warning-color);
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .status-qualified, .status-badge.status-qualified {
        background-color: #f3e5f5;
        color: #9c27b0;
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .status-converted, .status-badge.status-converted {
        background-color: #e8f5e9;
        color: var(--success-color);
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 5px;
    }
    
    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.8rem;
        text-decoration: none;
        transition: background-color 0.2s;
    }
    
    .action-btn.view {
        background-color: #7E68FFFF;
        color: var(--white);
    }
    
    .action-btn.view:hover {
        background-color: var(--primary-dark);
    }
    
   
    
    .action-btn.delete {
        background-color: #FF5757FF;
        color: var(--white);
    }
    
    .action-btn.delete:hover {
        background-color: #FF8080FF;
    }
    
    /* Empty State */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        color: var(--text-light);
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: var(--medium-gray);
    }
    
    .empty-state h3 {
        margin-bottom: 10px;
        color: var(--dark-gray);
    }
    
    .empty-state p {
        margin-bottom: 20px;
    }
    
    /* Lead Details Panel */
    .lead-details-panel {
        flex: 1;
        min-width: 350px;
        max-width: 25%;
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        display: none;
        height: fit-content;
        position: sticky;
        top: 20px;
    }
    
    .lead-details-panel.active {
        display: block;
    }
    
    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid var(--medium-gray);
    }
    
    .panel-header h3 {
        margin: 0;
        color: var(--dark-gray);
        font-size: 1.2rem;
        font-weight: 600;
    }
    
    .close-panel {
        background: none;
        border: none;
        font-size: 1.2rem;
        color: var(--text-light);
        cursor: pointer;
        padding: 5px;
    }
    
    .close-panel:hover {
        color: var(--danger-color);
    }
    
    .panel-content {
        padding: 0;
    }
    
    .loading-state {
        padding: 40px 20px;
        text-align: center;
        color: var(--text-light);
    }
    
    .loading-state i {
        font-size: 2rem;
        margin-bottom: 10px;
    }
    
    .lead-details {
        padding: 20px;
    }
    
    .lead-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--medium-gray);
    }
    
    .lead-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: var(--primary-color);
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: bold;
    }
    
    .lead-title {
        flex: 1;
    }
    
    .lead-title h2 {
        margin: 0 0 5px 0;
        color: var(--dark-gray);
        font-size: 1.3rem;
    }
    
    .lead-section {
        margin-bottom: 25px;
    }
    
    .lead-section h4 {
        margin: 0 0 15px 0;
        color: var(--dark-gray);
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .lead-section h4 i {
        color: var(--primary-color);
    }
    
    .info-grid {
        display: grid;
        gap: 12px;
    }
    
    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid var(--light-gray);
    }
    
    .info-item label {
        font-weight: 600;
        color: var(--text-light);
        font-size: 0.9rem;
    }
    
    .info-item span {
        color: var(--text-color);
        text-align: right;
        font-weight: 500;
    }
    
    .notes-content {
        background: var(--light-gray);
        padding: 15px;
        border-radius: var(--border-radius);
        border-left: 3px solid var(--primary-color);
        font-size: 0.9rem;
        line-height: 1.5;
        color: var(--text-color);
    }
    
    .lead-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid var(--medium-gray);
    }
    
    .lead-actions .btn {
        width: 100%;
        text-align: center;
        justify-content: center;
    }
    
    /* Modal Styles */
    .modal {
        position: centered fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-content {
        background-color: var(--white);
        border-radius: var(--border-radius);
        width: 90%;
        max-width: 500px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    
    .modal-header {
        padding: 20px;
        border-bottom: 1px solid var(--medium-gray);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        margin: 0;
        color: var(--dark-gray);
        font-weight: 600;
    }
    
    .close {
        color: var(--text-light);
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
    }
    
    .close:hover {
        color: var(--text-color);
    }
    
    .modal-body {
        padding: 20px;
    }
    
    .modal-footer {
        padding: 20px;
        border-top: 1px solid var(--medium-gray);
        text-align: right;
    }
    
    .text-warning {
        color: var(--warning-color);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
    }
    
    /* Responsive Design */
    @media (max-width: 1024px) {
        .main-content-with-panel {
            flex-direction: column;
        }
        
        .lead-details-panel {
            max-width: 100%;
            position: static;
        }
        
        .table-section {
            width: 100%;
        }
        
        .stats-row {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 15px 20px;
        }
        
        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .header-actions {
            width: 100%;
            justify-content: flex-end;
        }
        
        .stats-container, .search-filter-bar, .main-content-with-panel {
            padding-left: 20px;
            padding-right: 20px;
        }
        
        .stats-row {
            grid-template-columns: 1fr 1fr;
        }
        
        .search-filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-box {
            max-width: 100%;
        }
        
        .filter-options {
            justify-content: space-between;
        }
        
        .leads-table {
            display: block;
            overflow-x: auto;
        }
    }
    
    @media (max-width: 480px) {
        .stats-row {
            grid-template-columns: 1fr;
        }
        
        .header-actions {
            flex-direction: column;
            width: 100%;
        }
        
        .header-actions .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>