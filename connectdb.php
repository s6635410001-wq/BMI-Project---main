<?php
// กำหนดตัวแปรสำหรับตั้งค่าการเชื่อมต่อฐานข้อมูล
$servername = "localhost"; // ชื่อโฮสต์เซิร์ฟเวอร์ (ส่วนใหญ่จำลองในเครื่องจะใช้ localhost)
$username = "root";        // ชื่อผู้ใช้งานฐานข้อมูล (ค่าเริ่มต้นของ XAMPP คือ root)
$password = "";            // รหัสผ่านฐานข้อมูล (ค่าเริ่มต้นของ XAMPP คือไม่มีรหัสผ่าน)
$dbname = "bmi_project";   // ชื่อฐานข้อมูลที่ต้องการใช้งาน

// สร้างการเชื่อมต่อ (Connection) ด้วยวิธี MySQLi Object-Oriented
$conn = new mysqli($servername, $username, $password, $dbname);

// เช็คว่าการเชื่อมต่อสำเร็จหรือไม่
if ($conn->connect_error) {
    // ถ้าเชื่อมต่อไม่ได้ ให้หยุดการทำงาน (die) และแสดงข้อความ Error
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่าให้ฐานข้อมูลสามารถอ่าน/เขียนภาษาไทยและ Emoji ได้อย่างถูกต้อง (UTF-8)
$conn->set_charset("utf8mb4");
?>