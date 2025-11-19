<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Techinta IT Training - Lead Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">




<style>
:root {
    --primary-color: #01075f;
    --primary-light: #E6F2FF;
    --secondary-color: #5856D6;
    --accent-gradient: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    --text-dark: #1D1D1F;
    --text-light: #86868B;
    --text-muted: #8E8E93;
    --bg-white: #FFFFFF;
    --bg-light: #F8F9FA;
    --bg-lighter: #FCFCFC;
    --hover-bg: #F2F2F7;
    --border-color: #E5E5E7;
    --border-light: #F0F0F0;
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
    --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
    --radius-sm: 6px;
    --radius-md: 8px;
    --radius-lg: 12px;
}

* {
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    background-color: var(--bg-light);
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: var(--text-dark);
    font-weight: 400;
    line-height: 1.5;
    font-size: 15px; /* Increased from 14px */
}

/* Premium Layout - Completely Flush */
.app-container {
    display: flex;
    height: 100vh;
    overflow: hidden;
}

/* Sidebar - More compact */
.sidebar {
    width: 85px;
    height: 100vh;
    background: var(--primary-color);
    display: flex;
    flex-direction: column;
    border-right: 1px solid var(--border-light);
    position: relative;
    z-index: 100;
    flex-shrink: 0;
}

/* Hide elements that aren't needed */
.sidebar small,
.sidebar .logo-text,
.sidebar .summary-box,
.sidebar small.section-label {
    display: none;
}

.sidebar .logo {
    padding: 16px 0;
    justify-content: center;
}

/* Logo - More compact */
.sidebar .logo {
    padding: 16px 0 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    border-bottom: 1px solid var(--border-light);
    margin-bottom: 6px;
}

.sidebar .logo-icon {
    width: 44px;
    height: 44px;
    border-radius: 6px;
    background: #ffffff ;
    color: var(--primary-color);
    font-weight: 600;
    font-size: 14px; /* Increased from 13px */
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow-sm);
    flex-shrink: 0;
}

/* Navigation - More compact */
.sidebar .nav-section {
    padding: 4px 0;
}

.sidebar .nav-link {
    color: #ffffff;
    padding: 8px 6px;
    margin: 3px 4px;
    border-radius: var(--radius-sm);
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    font-weight: 500;
    font-size: 12px; /* Increased from 11px */
    text-decoration: none;
    position: relative;
    border: none;
    background: transparent;
    line-height: 1.2;
    min-height: 55px;
    text-align: center;
}

.sidebar .nav-link i {
    width: 18px;
    text-align: center;
    color: var(--text-muted);
    font-size: 17px; /* Increased from 16px */
    transition: all 0.25s ease;
    flex-shrink: 0;
}

.sidebar .nav-link span {
    font-size: 11px; /* Increased from 10px */
    text-align: center;
    font-weight: 500;
    line-height: 1.2;
}

.sidebar .nav-link:hover {
    background: #ffffff;
    color: var(--primary-color);
}

.sidebar .nav-link:hover i {
    color: var(--primary-color);
}

.sidebar .nav-link.active {
    background: #ffffff;
    color:  var(--primary-color);
}

.sidebar .nav-link.active i {
    color: var(--primary-color);
}

/* Remove collapse button */
.collapse-toggle-inside {
    display: none;
}

/* Main Content - Full height without header */
.main-content {
    flex: 1;
    background-color: #ffffff;
    height: 100vh;
    overflow-y: auto;
    margin: 0;
    padding: 0;
    border: 0;
}

.content-area {
    padding: 0;
    height: 100%;
    overflow-y: auto;
}

/* Enhanced Main Content for Leads Pages */
.main-content-with-header {
    flex: 1;
    background-color: var(--bg-light);
    height: 100vh;
    overflow-y: auto;
    margin: 0;
    padding: 0;
}

.content-area-with-header {
    padding: 0;
    min-height: 100%;
}

/* Enhanced Section Cards */
.section-card {
    background: var(--bg-white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-light);
    margin: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.section-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-1px);
}

.section-title {
    font-size: 17px; /* Increased from 16px */
    font-weight: 600;
    color: var(--text-dark);
    margin: 0;
    padding: 18px 20px; /* Increased padding */
    border-bottom: 1px solid var(--border-light);
    background: var(--bg-white);
    display: flex;
    align-items: center;
    gap: 8px;
    line-height: 1.3;
}

.section-title i {
    color: var(--primary-color);
    font-size: 15px; /* Increased from 14px */
}

.section-title-with-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 20px; /* Increased padding */
    border-bottom: 1px solid var(--border-light);
    background: var(--bg-white);
}

.section-title-with-actions h2 {
    font-size: 17px; /* Increased from 16px */
    font-weight: 600;
    color: var(--text-dark);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    line-height: 1.3;
}

.section-title-with-actions h2 i {
    color: var(--primary-color);
    font-size: 15px; /* Increased from 14px */
}

.section-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

/* Enhanced Header Buttons */
.header-btn {
    padding: 9px 14px; /* Increased padding */
    border-radius: var(--radius-md);
    font-size: 13px; /* Increased from 12px */
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid var(--border-color);
    background: var(--bg-white);
    color: var(--text-dark);
    cursor: pointer;
    line-height: 1.2;
}

.header-btn:hover {
    background: var(--hover-bg);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.header-btn.primary {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.header-btn.primary:hover {
    background: #0056CC;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 122, 255, 0.3);
}

.header-btn.info {
    background: var(--primary-light);
    color: var(--primary-color);
    border-color: var(--primary-light);
}

.header-btn.info:hover {
    background: var(--primary-color);
    color: white;
}

/* Enhanced Form Styles */
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px; /* Increased gap */
    padding: 22px; /* Increased padding */
}

.form-grid > div {
    display: flex;
    flex-direction: column;
}

.form-grid label {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 8px; /* Increased margin */
    font-size: 14px; /* Increased from 13px */
    display: flex;
    align-items: center;
    gap: 6px;
    line-height: 1.3;
}

.form-grid label i {
    color: var(--primary-color);
    width: 15px; /* Increased width */
    font-size: 13px; /* Increased from 12px */
}

.form-grid label.required::after {
    content: "*";
    color: #ff3b30;
    margin-left: 3px; /* Increased margin */
}

.form-grid input,
.form-grid select,
.form-grid textarea {
    padding: 11px 14px; /* Increased padding */
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    font-size: 14px; /* Increased from 13px */
    transition: all 0.3s ease;
    background: var(--bg-white);
    font-weight: 500;
    line-height: 1.4;
    font-family: inherit;
}

.form-grid input:focus,
.form-grid select:focus,
.form-grid textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px var(--primary-light);
    transform: translateY(-1px);
}

.form-grid input::placeholder,
.form-grid textarea::placeholder {
    color: var(--text-muted);
    font-weight: 400;
}

/* Button Section */
.button-section {
    padding: 22px; /* Increased padding */
    border-top: 1px solid var(--border-light);
    display: flex;
    gap: 14px; /* Increased gap */
    justify-content: flex-end;
    background: var(--bg-lighter);
}

.btn {
    padding: 11px 22px; /* Increased padding */
    border-radius: var(--radius-md);
    font-size: 14px; /* Increased from 13px */
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 7px; /* Increased gap */
    border: none;
    cursor: pointer;
    line-height: 1.3;
    min-height: 40px; /* Increased height */
}

.btn-primary {
    background: var(--primary-color);
    color: white;
    box-shadow: var(--shadow-sm);
}

.btn-primary:hover {
    background: #0056CC;
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-secondary {
    background: var(--bg-white);
    color: var(--text-dark);
    border: 1px solid var(--border-color);
}

.btn-secondary:hover {
    background: var(--hover-bg);
    transform: translateY(-1px);
}

/* Enhanced Table Styles */
.table-container {
    padding: 0 22px 22px; /* Increased padding */
}

.leads-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--bg-white);
    border-radius: var(--radius-md);
    overflow: hidden;
    font-size: 14px; /* Increased from 13px */
    box-shadow: var(--shadow-sm);
}

.leads-table thead {
    background: linear-gradient(135deg, var(--bg-lighter), #f8fafc);
}

.leads-table th {
    padding: 16px 14px; /* Increased padding */
    text-align: left;
    font-weight: 600;
    color: var(--text-dark);
    font-size: 12px; /* Increased from 11px */
    text-transform: uppercase;
    letter-spacing: 0.3px; /* Increased spacing */
    border-bottom: 1px solid var(--border-light);
    line-height: 1.2;
}

.leads-table td {
    padding: 16px 14px; /* Increased padding */
    border-bottom: 1px solid var(--border-light);
    font-size: 14px; /* Increased from 13px */
    color: var(--text-dark);
    font-weight: 500;
    line-height: 1.4;
}

.leads-table tbody tr {
    transition: all 0.3s ease;
}

.leads-table tbody tr:hover {
    background: var(--hover-bg);
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}

.leads-table tbody tr:last-child td {
    border-bottom: none;
}

/* Enhanced Status Badges */
.status-new {
    background: var(--primary-light);
    color: var(--primary-color);
    padding: 5px 12px; /* Increased padding */
    border-radius: 12px;
    font-size: 12px; /* Increased from 11px */
    font-weight: 600;
    display: inline-block;
    min-width: 65px; /* Increased width */
    text-align: center;
    line-height: 1.2;
}

.status-contacted {
    background: #FFF3CD;
    color: #856404;
    padding: 5px 12px; /* Increased padding */
    border-radius: 12px;
    font-size: 12px; /* Increased from 11px */
    font-weight: 600;
    display: inline-block;
    min-width: 65px; /* Increased width */
    text-align: center;
    line-height: 1.2;
}

.status-converted {
    background: #D4EDDA;
    color: #155724;
    padding: 5px 12px; /* Increased padding */
    border-radius: 12px;
    font-size: 12px; /* Increased from 11px */
    font-weight: 600;
    display: inline-block;
    min-width: 65px; /* Increased width */
    text-align: center;
    line-height: 1.2;
}

/* Enhanced Action Buttons */
.action-buttons {
    display: flex;
    gap: 7px; /* Increased gap */
}

.action-btn {
    padding: 7px 12px; /* Increased padding */
    border-radius: var(--radius-sm);
    font-size: 12px; /* Increased from 11px */
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px; /* Increased gap */
    min-width: 85px; /* Increased width */
    justify-content: center;
    line-height: 1.2;
    border: 1px solid transparent;
}

.action-btn.followup {
    background: var(--primary-light);
    color: var(--primary-color);
    border-color: var(--primary-light);
}

.action-btn.followup:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0, 122, 255, 0.3);
}

.action-btn.convert {
    background: #D4EDDA;
    color: #155724;
    border-color: #C3E6CB;
}

.action-btn.convert:hover {
    background: #155724;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(21, 87, 36, 0.3);
}

/* Enhanced Contact Info */
.contact-info {
    font-size: 14px; /* Increased from 13px */
    font-weight: 500;
    line-height: 1.4;
}

.contact-info small {
    color: var(--text-muted);
    font-size: 12px; /* Increased from 11px */
    font-weight: 400;
    display: block;
}

/* ID Styling */
.lead-id {
    font-size: 14px; /* Increased from 13px */
    font-weight: 600;
    color: var(--primary-color);
}

/* Notes Section */
.notes-section {
    padding: 0 22px; /* Increased padding */
    margin-bottom: 18px; /* Increased margin */
}

.notes-section label {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 8px; /* Increased margin */
    font-size: 14px; /* Increased from 13px */
    display: flex;
    align-items: center;
    gap: 6px;
    line-height: 1.3;
}

.notes-section label i {
    color: var(--primary-color);
    font-size: 13px; /* Increased from 12px */
}

.notes-section textarea {
    width: 100%;
    padding: 14px; /* Increased padding */
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    font-size: 14px; /* Increased from 13px */
    transition: all 0.3s ease;
    background: var(--bg-white);
    font-weight: 500;
    resize: vertical;
    min-height: 85px; /* Increased height */
    line-height: 1.5;
    font-family: inherit;
}

.notes-section textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px var(--primary-light);
    transform: translateY(-1px);
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 22px; /* Increased gap */
    margin: 22px; /* Increased margin */
}

.stat-card {
    background: var(--bg-white);
    padding: 22px; /* Increased padding */
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    text-align: center;
    border-left: 4px solid transparent;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.stat-card i {
    font-size: 26px; /* Increased from 24px */
    margin-bottom: 12px; /* Increased margin */
}

.stat-card .stat-number {
    font-size: 30px; /* Increased from 28px */
    font-weight: 700;
    margin-bottom: 6px; /* Increased margin */
    line-height: 1.2;
}

.stat-card .stat-label {
    color: var(--text-muted);
    font-size: 15px; /* Increased from 14px */
    font-weight: 500;
}

.stat-new { border-left-color: var(--primary-color); }
.stat-contacted { border-left-color: #ff9800; }
.stat-converted { border-left-color: #4caf50; }
.stat-total { border-left-color: #9c27b0; }

/* Success message styling */
.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-radius: var(--radius-md);
    padding: 14px 18px; /* Increased padding */
    margin: 22px; /* Increased margin */
    display: flex;
    align-items: center;
    gap: 9px; /* Increased gap */
    font-size: 14px; /* Increased from 13px */
    font-weight: 500;
}

.alert-success i {
    font-size: 17px; /* Increased from 16px */
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 70px 22px; /* Increased padding */
    color: var(--text-muted);
    line-height: 1.4;
}

.empty-state i {
    font-size: 52px; /* Increased from 48px */
    margin-bottom: 18px; /* Increased margin */
    color: var(--border-color);
}

.empty-state h3 {
    font-size: 17px; /* Increased from 16px */
    margin-bottom: 9px; /* Increased margin */
    color: var(--text-light);
    font-weight: 600;
}

.empty-state p {
    font-size: 14px; /* Increased from 13px */
    margin-bottom: 22px; /* Increased margin */
    font-weight: 400;
}

/* Mobile */
@media (max-width: 992px) {
    .sidebar {
        position: fixed;
        left: -70px;
        z-index: 1050;
        box-shadow: var(--shadow-lg);
    }
    
    .sidebar.active {
        left: 0;
    }
    
    .toggle-sidebar-btn {
        display: block;
        position: fixed;
        top: 12px; /* Increased position */
        left: 12px; /* Increased position */
        z-index: 1100;
        background: var(--bg-white);
        color: var(--primary-color);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-md);
        padding: 7px 9px; /* Increased padding */
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        font-size: 12px; /* Increased from 11px */
        line-height: 1.1;
    }
    
    .toggle-sidebar-btn:hover {
        background: var(--hover-bg);
        transform: scale(1.05);
    }
    
    .main-content,
    .main-content-with-header {
        width: 100%;
    }
    
    .section-card {
        margin: 18px; /* Increased margin */
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 18px; /* Increased gap */
        margin: 18px; /* Increased margin */
    }
    
    .form-grid {
        grid-template-columns: 1fr;
        padding: 18px; /* Increased padding */
        gap: 16px; /* Increased gap */
    }
    
    .table-container {
        padding: 0 18px 18px; /* Increased padding */
        overflow-x: auto;
    }
    
    .leads-table {
        min-width: 700px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 5px; /* Increased gap */
    }
    
    .action-btn {
        min-width: 75px; /* Increased width */
        padding: 6px 9px; /* Increased padding */
        font-size: 11px; /* Increased from 10px */
    }
    
    .section-title,
    .section-title-with-actions {
        padding: 16px 18px; /* Increased padding */
    }
    
    .button-section {
        padding: 18px; /* Increased padding */
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}

/* Smooth animations */
.sidebar, .main-content, .nav-link, .btn, .card, .stat-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Scrollbar styling */
::-webkit-scrollbar {
    width: 5px; /* Increased width */
}

::-webkit-scrollbar-track {
    background: var(--bg-lighter);
}

::-webkit-scrollbar-thumb {
    background: var(--border-color);
    border-radius: 3px; /* Increased radius */
}

::-webkit-scrollbar-thumb:hover {
    background: var(--text-muted);
}

/* Focus states for accessibility */
.nav-link:focus, .btn:focus, input:focus, select:focus, textarea:focus {
    outline: 2px solid var(--primary-light); /* Increased outline */
    outline-offset: 2px; /* Increased offset */
}







.btn-success {
    background: #28a745;
    color: white;
    border: none;
    padding: 11px 22px;
    border-radius: var(--radius-md);
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    line-height: 1.3;
    min-height: 40px;
    box-shadow: var(--shadow-sm);
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.button-section {
    padding: 22px;
    border-top: 1px solid var(--border-light);
    display: flex;
    gap: 14px;
    justify-content: flex-end;
    background: var(--bg-lighter);
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .button-section {
        flex-direction: column;
    }
    
    .button-section .btn {
        width: 100%;
        justify-content: center;
    }
}

/* Success message enhancements */
.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-radius: var(--radius-md);
    padding: 14px 18px;
    margin: 22px;
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 14px;
    font-weight: 500;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}




</style>

























</head>

<body>
<?php if ($isLoggedIn): ?>
    <div class="app-container">
        <!-- Compact Sidebar -->
        <div class="sidebar" id="sidebar">
            <div>
                <div class="logo">
                    <div class="logo-icon">T</div>
                </div>

                <div class="nav-section">
                    <ul class="nav flex-column">
                        <li><a class="nav-link <?php echo $currentPage=='dashboard.php'?'active':''; ?>" href="dashboard.php"><i class="fas fa-chart-pie"></i><span>Dashboard</span></a></li>
                        <li><a class="nav-link <?php echo $currentPage=='leads.php'?'active':''; ?>" href="leads.php"><i class="fas fa-users"></i><span>Leads</span></a></li>
                        <li><a class="nav-link <?php echo $currentPage=='view_leads.php'?'active':''; ?>" href="view_leads.php"><i class="fas fa-users"></i><span>View Leads</span></a></li>
                        <li><a class="nav-link <?php echo $currentPage=='followups.php'?'active':''; ?>" href="followups.php"><i class="fas fa-calendar-check"></i><span>Follow-ups</span></a></li>
                        <li><a class="nav-link <?php echo $currentPage=='general_masters.php'?'active':''; ?>" href="general_masters.php"><i class="fas fa-calendar-check"></i><span>General Masters</span></a></li>

                    </ul>
                </div>
            </div>
        </div>

        <!-- Toggle button for mobile -->
        <button class="toggle-sidebar-btn d-lg-none"><i class="fas fa-bars"></i></button>

        <!-- Main Content - No Header Bar -->
        <div class="main-content" id="mainContent">
            <div class="content-area">
                <!-- Page content will go here -->

<?php else: ?>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>Techinta IT Training
            </a>
        </div>
    </nav>
<?php endif; ?>

<script>
    // Mobile sidebar toggle
    const mobileBtn = document.querySelector('.toggle-sidebar-btn');
    if (mobileBtn) {
        mobileBtn.addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', (event) => {
        if (window.innerWidth < 992) {
            const sidebar = document.getElementById('sidebar');
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = mobileBtn.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        }
    });
</script>
</body>
</html>