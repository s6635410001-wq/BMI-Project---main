<?php
session_start();
include 'connectdb.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$user_email = $_SESSION['user_email'] ?? '';
if ($user_id <= 0) {
    echo json_encode([]);
    exit();
}

$authSql = ($user_email !== '')
    ? "SELECT id FROM users WHERE id = ? AND email = ? LIMIT 1"
    : "SELECT id FROM users WHERE id = ? LIMIT 1";
$authStmt = $conn->prepare($authSql);
if (!$authStmt) {
    echo json_encode([]);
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
    echo json_encode([]);
    exit();
}
$authStmt->close();

$stmt = $conn->prepare("
    SELECT
        id,
        weight_kg       AS weight,
        bmi,
        bmr,
        tdee,
        daily_goal_kcal AS daily_goal,
        protein_g AS protein,
        carbs_g AS carbs,
        fat_g AS fat,
        goal,
        health_score,
        DATE_FORMAT(calculated_at, '%d/%m/%Y %H:%i') AS date
    FROM bmi_records
    WHERE user_id = ?
    ORDER BY calculated_at ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
while ($row = $result->fetch_assoc()) {
    $history[] = $row;
}

echo json_encode($history, JSON_UNESCAPED_UNICODE);
$stmt->close();
$conn->close();
?>