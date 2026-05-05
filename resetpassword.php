<?php
session_start();
include 'connectdb.php';

$message = '';
$message_type = '';
$valid_token = false;
$token = $_GET['token'] ?? $_POST['token'] ?? '';
$reset_link = '';
$mode = 'request';

// โหมดรีเซ็ตรหัสผ่านผ่าน token
if (!empty($token)) {
    $mode = 'reset';
    $stmt = $conn->prepare("SELECT id, email FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $valid_token = true;
        $user = $result->fetch_assoc();
    } else {
        $message = 'ลิงก์หมดอายุหรือไม่ถูกต้อง กรุณาขอใหม่';
        $message_type = 'error';
    }
    $stmt->close();
}

// เมื่อกด Submit เปลี่ยนรหัสผ่าน (โหมด token)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mode === 'reset' && $valid_token) {
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($new_password) || empty($confirm_password)) {
        $message = 'กรุณากรอกรหัสผ่านให้ครบ';
        $message_type = 'error';
    } elseif (strlen($new_password) < 6) {
        $message = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
        $message_type = 'error';
    } elseif ($new_password !== $confirm_password) {
        $message = 'รหัสผ่านทั้งสองช่องไม่ตรงกัน';
        $message_type = 'error';
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    // 1. ดึงรหัสผ่านเก่าออกมาก่อน
    $oldStmt = $conn->prepare("SELECT password, email FROM users WHERE id = ?");
    $oldStmt->bind_param("i", $user['id']);
    $oldStmt->execute();
    $oldResult = $oldStmt->get_result()->fetch_assoc();
    $old_password = $oldResult['password'];
    $user_email   = $oldResult['email'];
    $oldStmt->close();

    // 2. Update รหัสผ่านใหม่ตามปกติ
    $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("si", $hashed, $user['id']);
    $stmt->execute();
    $stmt->close();

    // 3. บันทึกประวัติลง password_history
    $histStmt = $conn->prepare("INSERT INTO password_history 
        (user_id, email, old_password, new_password, change_type) 
        VALUES (?, ?, ?, ?, 'reset')");
    $histStmt->bind_param("isss", $user['id'], $user_email, $old_password, $hashed);
    $histStmt->execute();
    $histStmt->close();

            require_once __DIR__ . '/lib/audit_log.php';
            auditLog($conn, [
                'actor_user_id' => $user['id'],
                'target_user_id' => $user['id'],
                'action' => 'user.password_reset',
                'entity' => 'users',
                'entity_id' => $user['id']
            ]);

            $message = 'เปลี่ยนรหัสผ่านสำเร็จ!';
            $message_type = 'success';
            $valid_token = false;
        }
    }

// เมื่อกด Submit ขอรีเซ็ตรหัสผ่าน (โหมดขออีเมล)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mode === 'request') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $message = 'กรุณากรอกอีเมล';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'รูปแบบอีเมลไม่ถูกต้อง';
        $message_type = 'error';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if (!$stmt) die("Prepare failed: " . $conn->error);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $newToken = bin2hex(random_bytes(32));

            $updateStmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?");
            if (!$updateStmt) die("Prepare failed: " . $conn->error);
            $updateStmt->bind_param("si", $newToken, $user['id']);
            $updateStmt->execute();
            $updateStmt->close();

            // สำหรับ localhost แสดงลิงก์รีเซ็ตบนหน้าแทนการส่งอีเมล
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $basePath = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            $reset_link = $scheme . '://' . $host . $basePath . '/resetpassword.php?token=' . urlencode($newToken);

            require_once __DIR__ . '/lib/audit_log.php';
            auditLog($conn, [
                'actor_user_id' => $user['id'],
                'target_user_id' => $user['id'],
                'action' => 'user.password_reset_request',
                'entity' => 'users',
                'entity_id' => $user['id']
            ]);

            $message = 'สร้างลิงก์รีเซ็ตรหัสผ่านเรียบร้อยแล้ว';
            $message_type = 'success';
        } else {
            $message = 'ไม่พบบัญชีอีเมลนี้';
            $message_type = 'error';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตั้งรหัสผ่านใหม่ - CalDee</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="auth.css">
    <style>
        .forgot-wrapper {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: linear-gradient(135deg, var(--dark-accent) 0%, #4a1515 100%);
        }
        .forgot-box {
            background: #fff;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 420px;
        }
        .forgot-box h1 {
            font-size: 2rem;
            color: #222;
            margin-bottom: 0.5rem;
        }
        .forgot-box .subtitle {
            color: #888;
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 1.5rem;
        }
        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }
        .form-group input {
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #ff6b1a;
        }
        .hint {
            font-size: 12px;
            color: #aaa;
            margin-top: 5px;
        }
        .btn-submit {
            width: 100%;
            padding: 1rem;
            background-color: #ff6b1a;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 0.5rem;
        }
        .btn-submit:hover {
            background-color: #200404;
            transform: translateY(-2px);
        }
        .message {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .message.success {
            background-color: #e6f4ea;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        .message.error {
            background-color: #fdecea;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #888;
            font-size: 0.9rem;
        }
        .auth-footer a {
            color: #ff6b1a;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
        .success-icon {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 1rem;
        }
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }
        .input-wrapper input {
            flex: 1;
            padding-right: 42px;
            width: 100%;
            box-sizing: border-box;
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
</head>
<body>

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

    <div class="forgot-wrapper">
        <div class="forgot-box">

            <?php if ($mode === 'request'): ?>
                <h1>ลืมรหัสผ่าน</h1>
                <p class="subtitle">กรอกอีเมลเพื่อขอลิงก์ตั้งรหัสผ่านใหม่</p>

                <?php if (!empty($message)): ?>
                    <div class="message <?= $message_type ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email">อีเมล</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="กรอกอีเมลที่ใช้สมัครสมาชิก"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-submit">ขอลิงก์รีเซ็ต</button>
                </form>

                <?php if (!empty($reset_link)): ?>
                    <div class="message success" style="margin-top: 1rem; text-align: left;">
                        ลิงก์รีเซ็ต (สำหรับทดสอบใน localhost):<br>
                        <a href="<?= htmlspecialchars($reset_link) ?>" style="word-break: break-all;">
                            <?= htmlspecialchars($reset_link) ?>
                        </a>
                    </div>
                <?php endif; ?>

            <?php elseif ($message_type === 'success'): ?>
                <!-- หน้าสำเร็จ -->
                <div class="success-icon">✅</div>
                <h1>สำเร็จ!</h1>
                <p class="subtitle">รหัสผ่านของคุณถูกเปลี่ยนเรียบร้อยแล้ว</p>
                <div class="message success"><?= htmlspecialchars($message) ?></div>
                <a href="login.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none;">
                    ไปหน้าเข้าสู่ระบบ
                </a>

            <?php elseif ($valid_token): ?>
                <!-- ฟอร์มตั้งรหัสผ่านใหม่ -->
                <h1>ตั้งรหัสผ่านใหม่</h1>
                <p class="subtitle">กรอกรหัสผ่านใหม่ของคุณ</p>

                <?php if (!empty($message)): ?>
                    <div class="message <?= $message_type ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                    <div class="form-group">
                        <label for="new_password">รหัสผ่านใหม่</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="new_password"
                                name="new_password"
                                placeholder="กรอกรหัสผ่านใหม่"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('new_password')">👁</button>
                        </div>
                        <p class="hint">อย่างน้อย 6 ตัวอักษร</p>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="กรอกรหัสผ่านอีกครั้ง"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁</button>
                        </div>
                        <p class="hint" id="matchText"></p>
                    </div>

                    <button type="submit" class="btn-submit">เปลี่ยนรหัสผ่าน</button>
                </form>

            <?php else: ?>
                <!-- Token ไม่ถูกต้องหรือหมดอายุ -->
                <h1>เกิดข้อผิดพลาด</h1>
                <div class="message error"><?= htmlspecialchars($message) ?></div>
                <a href="resetpassword.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none;">
                    ขอลิงก์รีเซ็ตใหม่
                </a>
            <?php endif; ?>

            <div class="auth-footer">
                <a href="login.php">← กลับไปหน้าเข้าสู่ระบบ</a>
            </div>
        </div>
    </div>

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
        </div>
    </footer>

    <script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        if(input) {
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    }

    const newPw = document.getElementById('new_password');
    const confirmPw = document.getElementById('confirm_password');
    const matchTxt = document.getElementById('matchText');

    function checkMatch() {
        if (!confirmPw || !newPw || !matchTxt) return;
        if (confirmPw.value === '') { 
            matchTxt.textContent = ''; 
            return; 
        }
        if (confirmPw.value === newPw.value) {
            matchTxt.textContent = '✅ รหัสผ่านตรงกัน';
            matchTxt.style.color = '#2ecc71';
        } else {
            matchTxt.textContent = '❌ รหัสผ่านไม่ตรงกัน';
            matchTxt.style.color = '#e74c3c';
        }
    }

    if(confirmPw) confirmPw.addEventListener('input', checkMatch);
    if(newPw) newPw.addEventListener('input', checkMatch);
    </script>
</body>
</html>