<?php
require_once 'config/database.php';

// Define dynamic header content
$headerTitle = 'Dashboard Overview';
$headerSubtitle = 'Welcome back, ' . ($_SESSION['user_name'] ?? 'User');
$headerActions = '
    <button class="header-btn" onclick="refreshData()">
        <i class="fas fa-sync-alt"></i>
        <span>Refresh</span>
    </button>
    <button class="header-btn primary" onclick="exportReport()">
        <i class="fas fa-download"></i>
        <span>Export</span>
    </button>
';

require_once 'header.php';
?>

<div class="container-fluid">
    <!-- Your dashboard content -->
    
</div>

<script>
function refreshData() {
    alert('Refreshing data...');
    // Your refresh logic
}

function exportReport() {
    alert('Exporting report...');
    // Your export logic
}
</script>