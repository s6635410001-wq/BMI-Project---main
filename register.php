<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - CalDee</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="auth.css">
</head>
    <body>
        <!-- ส่วนหัวของเว็บไซต์และเมนูนำทาง (Header & Navigation) -->
        <header class="header">
            <nav class="navbar">
                <div class="nav-container">
                    <div class="logo">
                        <img src="img1.jpg" alt="CalDee">
                        <span>CalDee</span>
                    </div>
                    <!-- <ul class="nav-menu">
                        <li><a href="index.php">หน้าหลัก</a></li>
                        <li><a href="calculator.php">คำนวณแคลอรี่</a></li>
                        <li><a href="create-food.php">สร้างอาหาร</a></li>
                        <li><a href="blog.php">บทความ</a></li>
                        <li><a href="nutrition.php">ข้อมูลโภชนาการ</a></li>
                        <li><a href="contact.php">ติดต่อเรา</a></li>
                    </ul> -->
                </div>
            </nav>
        </header>

    <body>
    <?php
    $navbarPath = __DIR__ . '/navbar.php';
    if (file_exists($navbarPath)) {
        include $navbarPath;
    }
    ?>

    <!-- ส่วนฟอร์มสมัครสมาชิก (Register Section) -->
    <section class="auth-section">
        <div class="auth-container">
            <div class="auth-box">
                <h1>สมัครสมาชิก</h1>
                <p class="auth-subtitle">สร้างบัญชีใหม่เพื่อเริ่มใช้งาน CalDee</p>

                <!-- แสดง error/success -->
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-error">
                        <?php
                        $errors = [
                            'email_exists'    => '❌ อีเมลนี้ถูกใช้งานแล้ว กรุณาใช้อีเมลอื่น',
                            'phone_exists'    => '❌ เบอร์โทรศัพท์นี้ถูกใช้ไปแล้ว',
                            'invalid_email'   => '❌ รูปแบบอีเมลไม่ถูกต้อง',
                            'password_short'  => '❌ รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
                            'password_match'  => '❌ รหัสผ่านไม่ตรงกัน',
                            'missing_fields'  => '❌ กรุณากรอกข้อมูลให้ครบทุกช่อง',
                            'db_error'        => '❌ เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง',
                        ];
                        echo $errors[$_GET['error']] ?? '❌ เกิดข้อผิดพลาด';
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        ✅ สมัครสมาชิกสำเร็จ! <a href="login.php">คลิกที่นี่เพื่อเข้าสู่ระบบ</a>
                    </div>
                <?php endif; ?>

                <form class="auth-form" id="registerForm"
                      action="register_process.php" method="POST"
                      autocomplete="off"
                      onsubmit="return validateForm()">
                    <input type="text" name="fake_username" autocomplete="username" tabindex="-1" aria-hidden="true" style="display:none;">
                    <input type="password" name="fake_password" autocomplete="new-password" tabindex="-1" aria-hidden="true" style="display:none;">

                    <div class="form-group">
                        <label for="fullname">ชื่อ-นามสกุล</label>
                        <input type="text" id="fullname" name="name"
                               placeholder="กรุณากรอกชื่อ-นามสกุล"
                               value="<?php echo htmlspecialchars($_GET['name'] ?? ''); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">อีเมล</label>
                        <input type="email" id="email" name="email"
                               placeholder="กรุณากรอกอีเมล"
                               autocomplete="off"
                               data-lpignore="true"
                               readonly onfocus="this.removeAttribute('readonly');"
                               value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>"
                               required>
                        <small class="field-hint">ต้องเป็นอีเมลจริงที่ใช้งานได้</small>
                    </div>

                    <div class="form-group">
                        <label for="phone">เบอร์โทรศัพท์</label>
                        <input type="tel" id="phone" name="phone"
                               placeholder="เช่น 0812345678"
                               value="<?php echo htmlspecialchars($_GET['phone'] ?? ''); ?>"
                               pattern="0[0-9]{9}" maxlength="10" minlength="10"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="password">รหัสผ่าน</label>
                        <div class="input-wrapper">
                            <input type="password" id="password" name="password"
                                   autocomplete="new-password"
                                   data-lpignore="true"
                                   readonly onfocus="this.removeAttribute('readonly');"
                                   placeholder="อย่างน้อย 8 ตัวอักษร" required minlength="8">
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">👁</button>
                        </div>
                        <div class="password-strength" id="strengthBar"></div>
                        <small class="field-hint" id="strengthText"></small>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">ยืนยันรหัสผ่าน</label>
                        <div class="input-wrapper">
                            <input type="password" id="confirm-password" name="confirm-password"
                                   autocomplete="new-password"
                                   data-lpignore="true"
                                   readonly onfocus="this.removeAttribute('readonly');"
                                   placeholder="กรอกรหัสผ่านอีกครั้ง" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm-password')">👁</button>
                        </div>
                        <small class="field-hint" id="matchText"></small>
                    </div>

                    <div class="form-group checkbox">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">ฉันยอมรับ <a href="#">ข้อตกลงและเงื่อนไข</a> และ <a href="#">นโยบายความเป็นส่วนตัว</a></label>
                    </div>

                    <button type="submit" class="btn-submit">สมัครสมาชิก</button>
                </form>

                <div class="auth-footer">
                    <p>มีบัญชีแล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
                </div>
            </div>

            <div class="auth-image" style="background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&h=1000&fit=crop') center/cover no-repeat;">
                <h2>ยินดีต้อนรับสู่ CalDee</h2>
                <p>เริ่มต้นการวางแผนอาหารและสุขภาพของคุณวันนี้</p>
            </div>
        </div>
    </section>

    <!-- ส่วนท้ายเว็บไซต์ (Footer) -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>ที่อยู่</h4>
                <p>19/1 ถ.เพชรเกษม</p>
                <p>แขวงหนองค้างพลู เขตหนองแขม</p>
                <p>กรุงเทพมหานคร 10160</p>
            </div>
            <div class="footer-section">
                <h4>เวลาทำการ</h4>
                <p>วันอังคาร - วันเสาร์</p>
                <p>8:00 - 18:00 น.</p>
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

    <script>
    // ป้องกัน browser เติมค่าเดิมในหน้า Register
    window.addEventListener('pageshow', function () {
        const form = document.getElementById('registerForm');
        const clearInputs = function () {
            if (form) form.reset();
            ['email', 'password', 'confirm-password'].forEach(function (id) {
                const input = document.getElementById(id);
                if (input) input.value = '';
            });
        };
        clearInputs();
        setTimeout(clearInputs, 50);
        setTimeout(clearInputs, 300);
    });

    // แสดง/ซ่อน password
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    // วัดความแข็งแรง password
    document.getElementById('password').addEventListener('input', function () {
        const val = this.value;
        const bar = document.getElementById('strengthBar');
        const txt = document.getElementById('strengthText');
        let score = 0;
        if (val.length >= 8)              score++;
        if (/[A-Z]/.test(val))            score++;
        if (/[0-9]/.test(val))            score++;
        if (/[^A-Za-z0-9]/.test(val))    score++;

        const levels = [
            { label: '',          color: 'transparent', width: '0%' },
            { label: 'อ่อนมาก',  color: '#e74c3c',     width: '25%' },
            { label: 'พอใช้',    color: '#f39c12',     width: '50%' },
            { label: 'ดี',       color: '#3498db',     width: '75%' },
            { label: 'แข็งแกร่ง',color: '#2ecc71',     width: '100%' },
        ];
        const lv = levels[score];
        bar.style.cssText = `height:4px;border-radius:4px;margin-top:6px;background:${lv.color};width:${lv.width};transition:all .3s`;
        txt.textContent = score > 0 ? `ความแข็งแรง: ${lv.label}` : '';
        txt.style.color = lv.color;
    });

    // เช็ครหัสผ่านตรงกัน
    document.getElementById('confirm-password').addEventListener('input', function () {
        const pw  = document.getElementById('password').value;
        const txt = document.getElementById('matchText');
        if (this.value === '') { txt.textContent = ''; return; }
        if (this.value === pw) {
            txt.textContent = '✅ รหัสผ่านตรงกัน';
            txt.style.color = '#2ecc71';
        } else {
            txt.textContent = '❌ รหัสผ่านไม่ตรงกัน';
            txt.style.color = '#e74c3c';
        }
    });

    // Validate ก่อน submit
    function validateForm() {
        const email   = document.getElementById('email').value.trim();
        const phone   = document.getElementById('phone').value.trim();
        const pw      = document.getElementById('password').value;
        const confirm = document.getElementById('confirm-password').value;

        // เช็คเบอร์โทรศัพท์ 10 หลัก ขึ้นต้นด้วย 0
        const phoneRegex = /^0[0-9]{9}$/;
        if (!phoneRegex.test(phone)) {
            alert('❌ กรุณากรอกเบอร์โทรศัพท์มือถือให้ถูกต้อง');
            return false;
        }

        // เช็ค format email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('❌ รูปแบบอีเมลไม่ถูกต้อง กรุณากรอกอีเมลที่ถูกต้อง');
            return false;
        }

        // เช็ค domain email ห้ามเป็น fake
        const fakedomains = ['mailinator.com','guerrillamail.com','tempmail.com','throwam.com','yopmail.com'];
        const domain = email.split('@')[1].toLowerCase();
        if (fakedomains.includes(domain)) {
            alert('❌ ไม่อนุญาตให้ใช้อีเมลชั่วคราว กรุณาใช้อีเมลจริง');
            return false;
        }

        if (pw.length < 8) {
            alert('❌ รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร');
            return false;
        }
        if (pw !== confirm) {
            alert('❌ รหัสผ่านไม่ตรงกัน');
            return false;
        }
        return true;
    }
    </script>

    <style>
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.95rem;
        font-weight: 500;
    }
    .alert-error   { background: #fdecea; color: #c0392b; border: 1px solid #f5c6cb; }
    .alert-success { background: #eafaf1; color: #1e8449; border: 1px solid #a9dfbf; }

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

    .field-hint {
        display: block;
        margin-top: 4px;
        font-size: 0.8rem;
        color: #888;
    }
    .password-strength { transition: all .3s; }
    </style>

    <script src="auth.js"></script>
</body>
</html>