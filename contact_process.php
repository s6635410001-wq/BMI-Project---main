<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'connectdb.php';
require_once __DIR__ . '/lib/audit_log.php';

function cmHasColumn(mysqli $conn, string $column): bool
{
    $c = $conn->real_escape_string($column);
    $res = $conn->query("SHOW COLUMNS FROM contact_messages LIKE '{$c}'");
    return $res ? ($res->num_rows > 0) : false;
}

// ensure contact_messages.user_id exists (nullable)
if (!cmHasColumn($conn, 'user_id')) {
    // ignore failure; older DB schema should still work
    @$conn->query("ALTER TABLE contact_messages ADD COLUMN user_id INT NULL");
    @$conn->query("ALTER TABLE contact_messages ADD INDEX idx_contact_user_id (user_id)");
}

$hasCreatedAtCol = cmHasColumn($conn, 'created_at');
if (!$hasCreatedAtCol) {
    @$conn->query("ALTER TABLE contact_messages ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
}

if (!cmHasColumn($conn, 'name')) @$conn->query("ALTER TABLE contact_messages ADD COLUMN name VARCHAR(255) NULL");
if (!cmHasColumn($conn, 'email')) @$conn->query("ALTER TABLE contact_messages ADD COLUMN email VARCHAR(255) NULL");
if (!cmHasColumn($conn, 'phone')) @$conn->query("ALTER TABLE contact_messages ADD COLUMN phone VARCHAR(20) NULL");
if (!cmHasColumn($conn, 'subject')) @$conn->query("ALTER TABLE contact_messages ADD COLUMN subject VARCHAR(255) NULL");
if (!cmHasColumn($conn, 'message')) @$conn->query("ALTER TABLE contact_messages ADD COLUMN message TEXT NULL");

$hasUserIdCol = cmHasColumn($conn, 'user_id');

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    echo json_encode(['success' => false, 'message' => 'รูปแบบข้อมูลไม่ถูกต้อง'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

$subject = trim($data['subject'] ?? '');
$message = trim($data['message'] ?? '');

if ($subject === '' || $message === '') {
    echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

$actorUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

if (!$actorUserId) {
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบ'], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

$userStmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
$userStmt->bind_param("i", $actorUserId);
$userStmt->execute();
$userRes = $userStmt->get_result();
if ($userRes->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'ไม่พบข้อมูลผู้ใช้'], JSON_UNESCAPED_UNICODE);
    $userStmt->close();
    $conn->close();
    exit();
}
$userRow = $userRes->fetch_assoc();
$name = $userRow['full_name'];
$email = $userRow['email'];
$phone = $userRow['phone'];
$userStmt->close();

if ($hasUserIdCol) {
    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (user_id, name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?, ?)"
    );
} else {
    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)"
    );
}

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conn->error], JSON_UNESCAPED_UNICODE);
    $conn->close();
    exit();
}

if ($hasUserIdCol) {
    $stmt->bind_param('isssss', $actorUserId, $name, $email, $phone, $subject, $message);
} else {
    $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
}

if ($stmt->execute()) {
    $newId = (int)$conn->insert_id;
    auditLog($conn, [
        'actor_user_id' => isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null,
        'actor_role' => isset($_SESSION['role']) ? (string)$_SESSION['role'] : 'guest',
        'action' => 'contact.create',
        'entity' => 'contact_messages',
        'entity_id' => $newId,
        'details' => [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
        ],
    ]);
    echo json_encode(['success' => true, 'message' => 'ส่งข้อความสำเร็จ', 'insert_id' => $conn->insert_id], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error], JSON_UNESCAPED_UNICODE);
}

$stmt->close();
$conn->close();
?>
