<?php
session_start();
include 'connectdb.php';
require_once __DIR__ . '/lib/audit_log.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบ']);
    exit();
}

$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("DELETE FROM bmi_records WHERE user_id = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Prepare failed']);
    exit();
}
$stmt->bind_param("i", $userId);

$ok = $stmt->execute();
$stmt->close();
$affected = $conn->affected_rows;

if ($ok) {
    auditLog($conn, [
        'actor_user_id' => $userId,
        'actor_role' => 'user',
        'target_user_id' => $userId,
        'action' => 'bmi.clear_all',
        'entity' => 'bmi_records',
        'details' => ['deleted_rows' => $affected],
    ]);
}

$conn->close();

if (!$ok) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Clear failed']);
    exit();
}

echo json_encode(['success' => true, 'message' => 'Cleared']);
?>
