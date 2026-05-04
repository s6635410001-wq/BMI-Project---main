<?php
session_start();

// ลบข้อมูลผู้ใช้ใน session
session_destroy();

// กลับไปหน้า login
header('Location: login.php');
?>