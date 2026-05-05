<?php
// เริ่มต้นใช้งาน Session เพื่อเก็บข้อมูลหลังจากการล็อกอินสำเร็จ
session_start();
// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
include 'connectdb.php';

// ล้างสถานะผู้ใช้เก่าก่อนเริ่มกระบวนการ login ใหม่ทุกครั้ง (เพื่อความปลอดภัย ไม่ให้มีข้อมูลตกค้าง)
unset($_SESSION['user_id'], $_SESSION['user_email'], $_SESSION['name'], $_SESSION['role']);

// รับค่าอีเมลและรหัสผ่านจากฟอร์ม, ใช้ trim() ตัดช่องว่างหัวท้าย
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// ตรวจสอบเบื้องต้นว่ามีการกรอกข้อมูลมาครบหรือไม่
if ($email === '' || $password === '') {
    // ถ้าไม่ครบ ให้เด้งกลับไปหน้าล็อกอินพร้อมแนบพารามิเตอร์ error
    header('Location: login.php?error=missing_fields&email=' . urlencode($email));
    exit(); // หยุดการทำงานของสคริปต์
}

// ==========================================
// ส่วนที่ 1: ค้นหาข้อมูลผู้ใช้จากอีเมลในฐานข้อมูล
// ==========================================
// ใช้ Prepared Statement เพื่อป้องกันการโจมตีแบบ SQL Injection
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email); // ผูกค่า $email แบบ String ('s')
$stmt->execute();
$result = $stmt->get_result();

// ถ้าเจอข้อมูลที่มีอีเมลตรงกัน
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc(); // ดึงข้อมูลผู้ใช้มาเก็บในตัวแปร $user

    // ==========================================
    // ส่วนที่ 2: ตรวจสอบความถูกต้องของรหัสผ่าน
    // ==========================================
    // ใช้ password_verify เพื่อเทียบรหัสผ่านที่กรอกมากับ Hash ที่เก็บในฐานข้อมูล
    if (password_verify($password, $user['password'])) {
        
        // หากถูกต้อง ให้สร้าง Session ID ใหม่เพื่อป้องกันการโจมตีแบบ Session Fixation
        session_regenerate_id(true);

        // เก็บข้อมูลผู้ใช้ที่จำเป็นลงในตัวแปร Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        // ==========================================
        // ส่วนที่ 3: แยกเส้นทางการเปลี่ยนหน้าเว็บ (Redirect)
        // ==========================================

        require_once __DIR__ . '/lib/audit_log.php';
        auditLog($conn, [
            'actor_user_id' => $user['id'],
            'actor_role' => $user['role'],
            'target_user_id' => $user['id'],
            'action' => 'auth.login',
        ]);

        // ตรวจสอบสิทธิ์ผู้ใช้ ถ้าเป็นแอดมินให้ไปหน้าหลังบ้าน ถ้าเป็นผู้ใช้ทั่วไปให้ไปหน้าหลัก
        if ($user['role'] == 'admin') {
            header('Location: admin/dashboard.php');
        } else {
            header('Location: index.php');
        }
        exit(); // หยุดการทำงาน
        
    } else {
        // ถ้ารหัสผ่านไม่ตรง ให้เด้งกลับไปหน้าล็อกอินพร้อมแสดงข้อความ Error
        header('Location: login.php?error=invalid_password&email=' . urlencode($email));
        exit();
    }

} else {
    // ถ้าไม่พบอีเมลในระบบ ให้เด้งกลับพร้อมแสดงข้อความ Error
    header('Location: login.php?error=email_not_found&email=' . urlencode($email));
    exit();
}

// ปิดการทำงานของ Statement และ Connection
$stmt->close();
$conn->close();
?>