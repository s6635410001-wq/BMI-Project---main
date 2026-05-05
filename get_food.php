<?php
session_start();
include 'connectdb.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

function foodsHasColumn(mysqli $conn, string $column): bool
{
    $safeCol = $conn->real_escape_string($column);
    $res = $conn->query("SHOW COLUMNS FROM foods LIKE '{$safeCol}'");
    if (!$res) return false;
    return $res->num_rows > 0;
}

if (!foodsHasColumn($conn, 'user_id')) {
    @$conn->query("ALTER TABLE foods ADD COLUMN user_id INT NULL");
    @$conn->query("ALTER TABLE foods ADD INDEX idx_foods_user_id (user_id)");
}

$sql = "SELECT * FROM foods WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);

$foods = [];

if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $foods[] = $row;
    }
    $stmt->close();
}

$json = json_encode($foods, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

if ($json === false) {
    echo json_encode(['error' => json_last_error_msg()]);
} else {
    echo $json;
}

$conn->close();
?>