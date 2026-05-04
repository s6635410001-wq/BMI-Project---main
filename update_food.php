<?php
header('Content-Type: application/json; charset=utf-8');
include 'connectdb.php';
session_start();
require_once __DIR__ . '/lib/audit_log.php';

if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบ'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$id = isset($data['id']) ? (int)$data['id'] : 0;
$name = trim($data['name'] ?? '');
$servingSize = isset($data['servingSize']) && $data['servingSize'] !== '' ? (float)$data['servingSize'] : null;
$calories = isset($data['calories']) ? (float)$data['calories'] : 0;
$protein = isset($data['protein']) ? (float)$data['protein'] : 0;
$carbs = isset($data['carbs']) ? (float)$data['carbs'] : 0;
$fat = isset($data['fat']) ? (float)$data['fat'] : 0;
$fiber = isset($data['fiber']) && $data['fiber'] !== '' ? (float)$data['fiber'] : null;
$notes = trim((string)($data['notes'] ?? ''));
$notes = $notes === '' ? null : $notes;
$category = trim($data['category'] ?? '');

if ($id <= 0 || $name === '' || $category === '' || $servingSize === null || $servingSize <= 0) {
    echo json_encode(['success' => false, 'message' => 'invalid input'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

function foodsHasColumn(mysqli $conn, string $column): bool
{
    $safeCol = $conn->real_escape_string($column);
    $res = $conn->query("SHOW COLUMNS FROM foods LIKE '{$safeCol}'");
    if (!$res) return false;
    return $res->num_rows > 0;
}

foreach (['serving_size', 'fiber', 'notes'] as $col) {
    if (!foodsHasColumn($conn, $col)) {
        echo json_encode([
            'success' => false,
            'message' => "โครงสร้างตาราง foods ยังไม่อัปเดต (ขาดคอลัมน์: {$col}) กรุณารันไฟล์ alter_foods_add_serving_fiber_notes.sql ใน phpMyAdmin ก่อน",
        ], JSON_UNESCAPED_UNICODE);
        $conn->close();
        exit();
    }
}

$stmt = $conn->prepare(
    "UPDATE foods
     SET name = ?, serving_size = ?, calories = ?, protein = ?, carbs = ?, fat = ?, fiber = ?, notes = ?, category = ?
     WHERE id = ?"
);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conn->error], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

$stmt->bind_param("sddddddssi", $name, $servingSize, $calories, $protein, $carbs, $fat, $fiber, $notes, $category, $id);

if ($stmt->execute()) {
    auditLog($conn, [
        'actor_user_id' => (int)$_SESSION['user_id'],
        'actor_role' => (string)($_SESSION['role'] ?? 'user'),
        'target_user_id' => (int)$_SESSION['user_id'],
        'action' => 'food.update',
        'entity' => 'foods',
        'entity_id' => $id,
        'details' => [
            'name' => $name,
            'category' => $category,
            'calories' => $calories,
            'serving_size' => $servingSize,
        ],
    ]);
    echo json_encode(['success' => true, 'message' => 'updated'], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error], JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
?>