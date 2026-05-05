<?php
session_start();

if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/connectdb.php';
    require_once __DIR__ . '/lib/audit_log.php';
    auditLog($conn, [
        'actor_user_id' => (int)$_SESSION['user_id'],
        'actor_role' => (string)($_SESSION['role'] ?? 'user'),
        'target_user_id' => (int)$_SESSION['user_id'],
        'action' => 'auth.logout',
    ]);
}

// ลบข้อมูลผู้ใช้ใน session
session_destroy();

// กลับไปหน้า login
header('Location: login.php');
?>