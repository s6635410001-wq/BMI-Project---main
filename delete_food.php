<?php
include 'connectdb.php';
session_start();
require_once __DIR__ . '/lib/audit_log.php';

if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {
    http_response_code(401);
    echo "error: unauthorized";
    $conn->close();
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

if ($id <= 0) {
    echo "error: invalid id";
    $conn->close();
    exit();
}

$userId = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("DELETE FROM foods WHERE id = ? AND user_id = ?");

if (!$stmt) {
    echo "error: " . $conn->error;
    $conn->close();
    exit();
}

$stmt->bind_param("ii", $id, $userId);

if ($stmt->execute()) {
    auditLog($conn, [
        'actor_user_id' => (int)$_SESSION['user_id'],
        'actor_role' => (string)($_SESSION['role'] ?? 'user'),
        'target_user_id' => (int)$_SESSION['user_id'],
        'action' => 'food.delete',
        'entity' => 'foods',
        'entity_id' => $id,
    ]);
    echo "success";
} else {
    echo "error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>