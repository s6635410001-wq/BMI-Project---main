<?php
header('Content-Type: application/json; charset=utf-8');
include('connectdb.php');
session_start();
require_once __DIR__ . '/lib/audit_log.php';

if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบ'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    echo json_encode(['success' => false, 'message' => 'invalid json'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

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

if ($name === '' || $category === '' || $servingSize === null || $servingSize <= 0) {
    echo json_encode(['success' => false, 'message' => 'missing required fields'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

if ($servingSize > 5000 || $calories > 10000 || $protein > 500 || $carbs > 1000 || $fat > 500 || ($fiber !== null && $fiber > 200)) {
    echo json_encode(['success' => false, 'message' => 'ข้อมูลโภชนาการเกินขีดจำกัดที่รองรับ กรุณาระบุค่าตามความเป็นจริง'], JSON_UNESCAPED_UNICODE);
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

// ensure foods.user_id exists (nullable) so we can track who created it
if (!foodsHasColumn($conn, 'user_id')) {
    @$conn->query("ALTER TABLE foods ADD COLUMN user_id INT NULL");
    @$conn->query("ALTER TABLE foods ADD INDEX idx_foods_user_id (user_id)");
}
$hasUserIdCol = foodsHasColumn($conn, 'user_id');

if (!foodsHasColumn($conn, 'serving_size')) {
    @$conn->query("ALTER TABLE foods ADD COLUMN serving_size DECIMAL(10,2) NOT NULL DEFAULT 100 AFTER name");
}
if (!foodsHasColumn($conn, 'fiber')) {
    @$conn->query("ALTER TABLE foods ADD COLUMN fiber DECIMAL(10,2) NULL DEFAULT NULL AFTER fat");
}
if (!foodsHasColumn($conn, 'notes')) {
    @$conn->query("ALTER TABLE foods ADD COLUMN notes TEXT NULL DEFAULT NULL AFTER category");
}

$userId = (int)$_SESSION['user_id'];

if ($hasUserIdCol) {
    $stmt = $conn->prepare("
        INSERT INTO foods (
            user_id, name, serving_size, calories, protein, carbs, fat, fiber, notes, category
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
} else {
    $stmt = $conn->prepare("
        INSERT INTO foods (
            name, serving_size, calories, protein, carbs, fat, fiber, notes, category
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
}

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conn->error], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

if ($hasUserIdCol) {
    $stmt->bind_param("isddddddss", $userId, $name, $servingSize, $calories, $protein, $carbs, $fat, $fiber, $notes, $category);
} else {
    $stmt->bind_param("sddddddss", $name, $servingSize, $calories, $protein, $carbs, $fat, $fiber, $notes, $category);
}

if ($stmt->execute()) {
    $newId = (int)$conn->insert_id;
    auditLog($conn, [
        'actor_user_id' => (int)$_SESSION['user_id'],
        'actor_role' => (string)($_SESSION['role'] ?? 'user'),
        'target_user_id' => (int)$_SESSION['user_id'],
        'action' => 'food.create',
        'entity' => 'foods',
        'entity_id' => $newId,
        'details' => [
            'name' => $name,
            'category' => $category,
            'calories' => $calories,
            'serving_size' => $servingSize,
        ],
    ]);
    echo json_encode([
        'success' => true,
        'message' => 'saved',
        'insert_id' => $conn->insert_id
    ], JSON_UNESCAPED_UNICODE);
} else {
    $errMsg = $stmt->error;
    if (strpos($errMsg, 'Out of range value') !== false) {
        $errMsg = 'ค่าที่ระบุเกินขีดจำกัดที่ฐานข้อมูลรองรับ (เช่น ใส่เลขมากเกินไป)';
    }
    echo json_encode(['success' => false, 'message' => $errMsg], JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
