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
} else {
    // Fallback in case user_id column doesn't exist
    $sql = "SELECT * FROM foods ORDER BY created_at DESC";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $foods[] = $row;
        }
    }
}

$json = json_encode($foods, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

if ($json === false) {
    echo json_encode(['error' => json_last_error_msg()]);
} else {
    echo $json;
}

$conn->close();
?>