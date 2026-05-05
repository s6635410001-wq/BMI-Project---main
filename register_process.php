<?php
// เริ่มต้นใช้งาน Session (แม้หน้านี้อาจจะไม่ได้ดึง Session มาใช้ตรงๆ แต่ควรมีไว้หากมีการเก็บ Log หรือใช้งานอื่นๆ)
session_start();
// นำเข้าไฟล์ตั้งค่าการเชื่อมต่อฐานข้อมูล
include 'connectdb.php';

// ==========================================
// ส่วนที่ 1: รับค่าจากฟอร์มสมัครสมาชิก (Form Data)
// ==========================================
// ใช้ trim() ตัดช่องว่างด้านหน้าและด้านหลังทิ้ง ป้องกันผู้ใช้พิมพ์สเปซบาร์มา
$name     = trim($_POST['name']             ?? '');
$email    = trim($_POST['email']            ?? '');
$phone    = trim($_POST['phone']            ?? '');
$password = $_POST['password']              ?? '';
$confirm  = $_POST['confirm-password']      ?? '';

// ==========================================
// ส่วนที่ 2: สร้างฟังก์ชันช่วยเหลือ (Helper Function)
// ==========================================
// ฟังก์ชันสำหรับเตะผู้ใช้กลับไปหน้าสมัครสมาชิก พร้อมแนบรหัสข้อผิดพลาดและข้อมูลเดิมที่กรอก (จะได้ไม่ต้องพิมพ์ใหม่ทั้งหมด)
function backWithError($code, $name='', $email='', $phone='') {
    $q = http_build_query([
        'error' => $code,  // รหัส Error (เช่น missing_fields, invalid_email)
        'name'  => $name,  // ชื่อที่กรอกไว้
        'email' => $email, // อีเมลที่กรอกไว้
        'phone' => $phone, // เบอร์โทรที่กรอกไว้
    ]);
    header("Location: register.php?$q"); // เปลี่ยนเส้นทางกลับไปที่ register.php
    exit(); // หยุดการทำงานทันที
}

// ==========================================
// ส่วนที่ 3: ตรวจสอบความถูกต้องของข้อมูล (Server-side Validation)
// ==========================================

// 3.1 ตรวจสอบว่ากรอกข้อมูลครบทุกช่องหรือไม่
if (!$name || !$email || !$phone || !$password || !$confirm) {
    backWithError('missing_fields', $name, $email, $phone);
}

// 3.2 ตรวจสอบรูปแบบของอีเมลว่าถูกต้องหรือไม่ (ใช้ฟังก์ชันในตัวของ PHP)
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    backWithError('invalid_email', $name, $email, $phone);
}

// 3.3 บล็อกโดเมนอีเมลที่สร้างมาเพื่อใช้ครั้งเดียว (Disposable/Fake Emails) ป้องกันสแปม
$blocked_domains = [
    'mailinator.com', 'guerrillamail.com', 'tempmail.com',
    'throwam.com', 'yopmail.com', 'trashmail.com',
    'sharklasers.com', 'dispostable.com', 'fakeinbox.com',
    'maildrop.cc', 'spamgourmet.com', 'spam4.me',
];
// ดึงเฉพาะชื่อโดเมนหลังเครื่องหมาย @ มาเช็ค
$domain = strtolower(substr(strrchr($email, '@'), 1));
if (in_array($domain, $blocked_domains)) {
    backWithError('invalid_email', $name, $email, $phone); // ถ้าเป็นอีเมลปลอม ให้แจ้งว่ารูปแบบอีเมลไม่ถูกต้อง
}

// 3.4 ตรวจสอบความปลอดภัยของรหัสผ่าน
if (strlen($password) < 8) {
    backWithError('password_short', $name, $email, $phone); // รหัสผ่านต้องยาวอย่างน้อย 8 ตัวอักษร
}
if ($password !== $confirm) {
    backWithError('password_match', $name, $email, $phone); // รหัสผ่านและการยืนยันรหัสผ่านต้องตรงกัน
}

// 3.5 ตรวจสอบว่าอีเมลนี้ถูกใช้สมัครสมาชิกไปแล้วหรือยัง (เช็คซ้ำ)
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    backWithError('email_exists', $name, $email, $phone); // พบอีเมลซ้ำ
}
$stmt->close();

// 3.6 ตรวจสอบว่าเบอร์โทรศัพท์นี้ถูกใช้สมัครสมาชิกไปแล้วหรือยัง (เช็คซ้ำ)
$stmt_phone = $conn->prepare("SELECT id FROM users WHERE phone = ?");
$stmt_phone->bind_param("s", $phone);
$stmt_phone->execute();
$stmt_phone->store_result();
if ($stmt_phone->num_rows > 0) {
    $stmt_phone->close();
    backWithError('phone_exists', $name, $email, $phone); // พบเบอร์โทรศัพท์ซ้ำ
}
$stmt_phone->close();

// ==========================================
// ส่วนที่ 4: บันทึกข้อมูลลงฐานข้อมูล (Database Insertion)
// ==========================================

// 4.1 เข้ารหัสผ่าน (Hashing) ก่อนเก็บลงฐานข้อมูล เพื่อความปลอดภัยขั้นสูงสุด
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 4.2 เตรียมคำสั่ง SQL (Prepared Statement) เพื่อป้องกัน SQL Injection
$stmt = $conn->prepare(
    "INSERT INTO users (full_name, email, password, phone) VALUES (?, ?, ?, ?)"
);
// ผูกตัวแปร 4 ตัวแบบ String ("ssss")
$stmt->bind_param("ssss", $name, $email, $hashedPassword, $phone);

// 4.3 สั่งรันคำสั่ง SQL
if ($stmt->execute()) {
    $newUserId = (int)$conn->insert_id;
    require_once __DIR__ . '/lib/audit_log.php';
    auditLog($conn, [
        'actor_user_id' => $newUserId,
        'actor_role' => 'user',
        'target_user_id' => $newUserId,
        'action' => 'user.register',
        'entity' => 'users',
        'entity_id' => $newUserId,
        'details' => ['email' => $email]
    ]);
    // ถ้าบันทึกสำเร็จ ให้กลับไปหน้า register.php พร้อมแนบ success=1 เพื่อแสดงกล่องข้อความสีเขียว
    header("Location: register.php?success=1");
} else {
    // ถ้าบันทึกไม่สำเร็จ (เช่น ระบบฐานข้อมูลมีปัญหา) ให้แสดง Error
    backWithError('db_error', $name, $email, $phone);
}

// ปิด Statement และ Database Connection
$stmt->close();
$conn->close();
?>