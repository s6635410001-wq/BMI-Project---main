<?php
session_start();
include 'connectdb.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['has_profile' => false], JSON_UNESCAPED_UNICODE);
    exit();
}

$user_id = (int)($_SESSION['user_id'] ?? 0);
$user_email = $_SESSION['user_email'] ?? '';
if ($user_id <= 0) {
    echo json_encode(['has_profile' => false], JSON_UNESCAPED_UNICODE);
    exit();
}

$authSql = ($user_email !== '')
    ? "SELECT id FROM users WHERE id = ? AND email = ? LIMIT 1"
    : "SELECT id FROM users WHERE id = ? LIMIT 1";
$authStmt = $conn->prepare($authSql);
if (!$authStmt) {
    echo json_encode(['has_profile' => false], JSON_UNESCAPED_UNICODE);
    exit();
}
if ($user_email !== '') {
    $authStmt->bind_param("is", $user_id, $user_email);
} else {
    $authStmt->bind_param("i", $user_id);
}
$authStmt->execute();
$authResult = $authStmt->get_result();
if ($authResult->num_rows === 0) {
    $authStmt->close();
    echo json_encode(['has_profile' => false], JSON_UNESCAPED_UNICODE);
    exit();
}
$authStmt->close();

$stmt = $conn->prepare("
    SELECT birth_year, birth_month, birth_day, gender
    FROM bmi_records
    WHERE user_id = ?
    ORDER BY calculated_at DESC
    LIMIT 1
");
if (!$stmt) {
    echo json_encode(['has_profile' => false], JSON_UNESCAPED_UNICODE);
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$row) {
    echo json_encode(['has_profile' => false], JSON_UNESCAPED_UNICODE);
    exit();
}

echo json_encode([
    'has_profile' => true,
    'birth_year' => (int)$row['birth_year'],
    'birth_month' => (int)$row['birth_month'],
    'birth_day' => (int)$row['birth_day'],
    'gender' => (string)$row['gender'],
], JSON_UNESCAPED_UNICODE);
?>
