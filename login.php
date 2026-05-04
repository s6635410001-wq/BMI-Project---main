<?php
// รับค่าพารามิเตอร์ 'error' จาก URL เพื่อนำมาตรวจสอบว่ามีการส่งข้อผิดพลาดมาหรือไม่
$errorKey = $_GET['error'] ?? '';

// สร้าง Array เก็บข้อความแจ้งเตือนตามรหัส Error (แปลเป็นภาษาไทยให้ผู้ใช้เข้าใจง่าย)
$errorMessages = [
    'missing_fields'   => 'กรุณากรอกอีเมลและรหัสผ่านให้ครบถ้วน', // กรณีไม่ได้กรอกข้อมูล
    'invalid_password' => 'รหัสผ่านไม่ถูกต้อง',               // กรณีรหัสผ่านผิด
    'email_not_found'  => 'ไม่พบบัญชีอีเมลนี้',               // กรณีไม่มีอีเมลในระบบ
];

// ดึงข้อความ Error ตามคีย์ที่ได้รับมา ถ้าไม่มีใน Array ให้ใช้ค่าว่าง
$errorMessage = $errorMessages[$errorKey] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - CalDee</title>
    <!-- โหลดไฟล์ CSS สำหรับตกแต่งหน้าเว็บ -->
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="auth.css"> <!-- CSS เฉพาะสำหรับหน้า Login / Register -->
</head>
<body>
    <!-- ==============================================
         ส่วน Header (โลโก้เว็บ)
         ============================================== -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <!-- โลโก้และชื่อเว็บ -->
                    <img src="img1.jpg" alt="CalDee">
                    <span>CalDee</span>
                </div>
                <!-- เมนูหลักถูกคอมเมนต์ปิดไว้สำหรับหน้าล็อกอิน เพื่อให้ผู้ใช้โฟกัสกับการล็อกอิน -->
            </div>
        </nav>
    </header>

    <!-- ==============================================
         ส่วนเข้าสู่ระบบ (Login Section)
         ============================================== -->
    <section class="auth-section">
        <div class="auth-container">
            <!-- กล่องฟอร์มล็อกอินด้านซ้าย -->
            <div class="auth-box">
                <h1>เข้าสู่ระบบ</h1>
                <p class="auth-subtitle">เข้าสู่บัญชี CalDee ของคุณ</p>

                <!-- แสดงกล่องแจ้งเตือน Error ถ้ามีข้อความ Error ถูกส่งมา -->
                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-error"><?php echo $errorMessage; ?></div>
                <?php endif; ?>

                <!-- ฟอร์มเข้าสู่ระบบ ส่งข้อมูลไปประมวลผลที่ login_process.php -->
                <form class="auth-form" id="loginForm" action="login_process.php" method="POST" autocomplete="off">
                    
                    <!-- ฟิลด์หลอก (Fake Input) ป้องกันไม่ให้ Browser จำและเติมรหัสผ่านอัตโนมัติ (Auto-fill) -->
                    <input type="text" name="fake_username" autocomplete="username" tabindex="-1" aria-hidden="true" style="display:none;">
                    <input type="password" name="fake_password" autocomplete="current-password" tabindex="-1" aria-hidden="true" style="display:none;">
                    
                    <!-- ช่องกรอกอีเมล -->
                    <div class="form-group">
                        <label for="login-email">อีเมล</label>
                        <!-- readonly onfocus="this.removeAttribute('readonly');" เป็นเทคนิคป้องกัน Auto-fill อีกชั้น -->
                        <input type="email" id="login-email" name="email" placeholder="กรุณากรอกอีเมล" value="" autocomplete="off" data-lpignore="true" readonly onfocus="this.removeAttribute('readonly');" required>
                    </div>

                    <!-- ช่องกรอกรหัสผ่าน -->
                    <div class="form-group">
                        <label for="login-password">รหัสผ่าน</label>
                        <div class="input-wrapper">
                            <input type="password" id="login-password" name="password" placeholder="กรุณากรอกรหัสผ่าน" autocomplete="new-password" data-lpignore="true" readonly onfocus="this.removeAttribute('readonly');" required>
                            <!-- ปุ่มสลับดูรหัสผ่าน (รูปตา) เรียกฟังก์ชัน togglePassword() ด้านล่าง -->
                            <button type="button" class="toggle-password" onclick="togglePassword('login-password')">👁</button>
                        </div>
                    </div>

                    <!-- ปุ่มจำฉันไว้ (Remember Me) สำหรับระบบเก็บ Session ยาว (ถ้ามีการเขียนระบบรองรับไว้) -->
                    <div class="form-group checkbox">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">จำฉันไว้</label>
                    </div>

                    <!-- ปุ่มกดยืนยันการล็อกอิน -->
                    <button type="submit" class="btn-submit">เข้าสู่ระบบ</button>
                </form>

                <!-- ลิงก์สำหรับคนที่ลืมรหัสผ่านหรือต้องการสมัครใหม่ -->
                <div class="auth-footer">
                    <p><a href="resetpassword.php">ลืมรหัสผ่าน?</a></p>
                    <p>ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
                </div>
            </div>

            <!-- กล่องแสดงภาพพื้นหลังด้านขวา (ตกแต่งให้สวยงาม) -->
            <div class="auth-image" style="background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('assets/img/img_023.jpg') center/cover no-repeat;">
                <h2>ยินดีต้อนรับ</h2>
                <p>เข้าสู่ระบบเพื่อเริ่มวางแผนอาหารและติดตามสุขภาพของคุณ</p>
            </div>
        </div>
    </section>

    <!-- ==============================================
         ส่วนท้ายเว็บ (Footer)
         ============================================== -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>ที่อยู่</h4>
                <p>19/1 ถ.เพชรเกษม  </p>
                <p>แขวงหนองค้างพลู เขตหนองแขม</p>
                <p>กรุงเทพมหานคร 10160</p>
            </div>
            <div class="footer-section">
                <h4>เวลาทำการ</h4>
                <p>วันอังคาร - วันเสาร์</p>
                <p>8:00 - 18:00 น.</p>
                <p>วันอาทิตย์ - วันจันทร์ - ปิด</p>
            </div>
            <div class="footer-section">
                <h4>ลิงก์</h4>
                <ul>
                    <li><a href="#">ข้อตกลงและเงื่อนไข</a></li>
                    <li><a href="#">นโยบายความเป็นส่วนตัว</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Copyright © 2015 CalDee.com, All Rights Reserved.</p>
            <p>Developed by Triam Enterprise Co.,Ltd AND Resolute Management Services CO.,LTD.</p>
        </div>
    </footer>

    <!-- CSS เฉพาะจุด (ตกแต่งกล่อง Error และปุ่มดูรหัสผ่าน) -->
    <style>
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 0.95rem;
        font-weight: 600;
    }
    .alert-error {
        background: #fdecea;
        color: #c0392b;
        border: 1px solid #f5c6cb;
    }
    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    .input-wrapper input {
        flex: 1;
        padding-right: 42px;
    }
    .toggle-password {
        position: absolute;
        right: 10px;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 1.1rem;
        opacity: 0.6;
    }
    .toggle-password:hover { opacity: 1; }
    </style>

    <!-- สคริปต์สำหรับการทำงานหน้าล็อกอิน -->
    <script>
    // ฟังก์ชันสลับการมองเห็นรหัสผ่าน (ซ่อน/แสดง)
    function togglePassword(id) {
        const input = document.getElementById(id);
        if(input) {
            // ถ้าเป็น 'password' (ซ่อน) ให้เปลี่ยนเป็น 'text' (แสดง) และสลับกลับเมื่อคลิกอีกครั้ง
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    }

    // ฟังก์ชันล้างค่าในช่องกรอกตอนโหลดหน้า (ป้องกันระบบ Auto-fill ของเบราว์เซอร์กวนใจ)
    window.addEventListener('pageshow', function () {
        const emailInput = document.getElementById('login-email');
        const passwordInput = document.getElementById('login-password');
        const clearInputs = function () {
            if (emailInput) emailInput.value = '';
            if (passwordInput) passwordInput.value = '';
        };

        // เรียกฟังก์ชันล้างค่าทันที และตั้งเวลาล้างซ้ำอีกเพื่อความแน่ใจ
        clearInputs();
        setTimeout(clearInputs, 50);
        setTimeout(clearInputs, 300);
    });
    </script>
    
    <!-- สคริปต์สำหรับการตรวจสอบฟอร์มก่อนส่ง (ถ้ามี) -->
    <script src="auth.js"></script>
</body>
</html>
