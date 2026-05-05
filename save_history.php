<?php
session_start();
include 'connectdb.php';
require_once __DIR__ . '/lib/audit_log.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบ']);
    exit();
}

$user_id        = (int)$_SESSION['user_id'];
$user_email     = $_SESSION['user_email'] ?? '';
if ($user_id <= 0) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'session ไม่ถูกต้อง']);
    exit();
}

$authSql = ($user_email !== '')
    ? "SELECT id FROM users WHERE id = ? AND email = ? LIMIT 1"
    : "SELECT id FROM users WHERE id = ? LIMIT 1";
$authStmt = $conn->prepare($authSql);
if (!$authStmt) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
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
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'ผู้ใช้ไม่ถูกต้อง']);
    exit();
}
$authStmt->close();
$birth_year     = (int)($_POST['birth_year']      ?? 0);
$birth_month    = (int)($_POST['birth_month']     ?? 0);
$birth_day      = (int)($_POST['birth_day']       ?? 0);
$age            = (int)($_POST['age']             ?? 0);
$gender         = $_POST['gender']                ?? '';
$height_cm      = (float)($_POST['height']        ?? 0);
$weight_kg      = (float)($_POST['weight']        ?? 0);
$activity_level = $_POST['activity']              ?? '';
$activity_factor= (float)($_POST['activity_factor']?? 1.2);
$goal           = $_POST['goal']                  ?? '';
$bmi            = (float)($_POST['bmi']           ?? 0);
$bmi_status     = $_POST['bmi_status']            ?? '';
$bmr            = (float)($_POST['bmr']           ?? 0);
$tdee           = (float)($_POST['tdee']          ?? 0);
$daily_goal     = (float)($_POST['daily_goal']    ?? 0);
$protein_g      = (float)($_POST['protein']       ?? 0);
$carbs_g        = (float)($_POST['carbs']         ?? 0);
$fat_g          = (float)($_POST['fat']           ?? 0);
$health_score   = (int)($_POST['health_score']    ?? 0);

if ($height_cm > 250 || $weight_kg > 300 || $height_cm < 50 || $weight_kg < 20) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ข้อมูลส่วนสูงหรือน้ำหนักไม่อยู่ในเกณฑ์ที่สมเหตุสมผล กรุณาระบุค่าตามความเป็นจริง']);
    exit();
}
if ($bmr > 20000 || $tdee > 20000 || $daily_goal > 20000) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ผลลัพธ์การคำนวณพลังงานสูงเกินความเป็นจริง (อาจเกิดจากการกรอกเลขมากเกินไป)']);
    exit();
}

$stmt = $conn->prepare("
    INSERT INTO bmi_records
      (user_id, birth_year, birth_month, birth_day, age, gender,
       height_cm, weight_kg, activity_level, activity_factor, goal,
       bmi, bmi_status, bmr, tdee, daily_goal_kcal,
       protein_g, carbs_g, fat_g, health_score)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
    $conn->close();
    exit();
}
$stmt->bind_param(
    "ssssssssssssssssssss",
    $user_id, $birth_year, $birth_month, $birth_day, $age, $gender,
    $height_cm, $weight_kg, $activity_level, $activity_factor, $goal,
    $bmi, $bmi_status, $bmr, $tdee, $daily_goal,
    $protein_g, $carbs_g, $fat_g, $health_score
);

if ($stmt->execute()) {
    auditLog($conn, [
        'actor_user_id' => $user_id,
        'actor_role' => 'user',
        'target_user_id' => $user_id,
        'action' => 'bmi.create',
        'entity' => 'bmi_records',
        'entity_id' => (int)$conn->insert_id,
        'details' => [
            'bmi' => $bmi,
            'bmi_status' => $bmi_status,
            'height_cm' => $height_cm,
            'weight_kg' => $weight_kg,
            'daily_goal_kcal' => $daily_goal,
        ],
    ]);
    echo json_encode(['status' => 'success'], JSON_UNESCAPED_UNICODE);
} else {
    $errMsg = $stmt->error;
    if (strpos($errMsg, 'Out of range value') !== false) {
        $errMsg = 'ค่าที่ระบุเกินขีดจำกัดที่ฐานข้อมูลรองรับ (เช่น ใส่เลขมากเกินไป)';
    }
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $errMsg], JSON_UNESCAPED_UNICODE);
}
$stmt->close();
$conn->close();
?>