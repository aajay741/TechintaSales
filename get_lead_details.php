<?php
// get_lead_details.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if (!isset($_GET['lead_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Lead ID required']);
    exit();
}

$lead_id = $_GET['lead_id'];

try {
    $stmt = $pdo->prepare("
        SELECT l.*, c.course_name, u.full_name as counselor_name 
        FROM leads l 
        LEFT JOIN courses c ON l.interested_course_id = c.id 
        LEFT JOIN users u ON l.assigned_to = u.id 
        WHERE l.id = ?
    ");
    $stmt->execute([$lead_id]);
    $lead = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($lead) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'lead' => $lead]);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Lead not found']);
    }
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}