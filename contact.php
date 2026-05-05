<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$displayName = htmlspecialchars($_SESSION['name'] ?? '', ENT_QUOTES, 'UTF-8');

if (!$isLoggedIn) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ติดต่อเรา - CalDee</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="contact.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- Header & Navigation -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <img src="img1.jpg" alt="CalDee">
                    <span>CalDee</span>
                </div>

                <div class="auth-buttons">
                        <?php if ($isLoggedIn): ?>
                            <a href="profile.php" style="text-decoration: none; color: inherit;">
                                <div class="profile-chip" title="<?php echo $displayName; ?>" style="cursor: pointer;">
                                    <span class="profile-icon">👤</span>
                                    <span class="profile-name"><?php echo $displayName; ?></span>
                                </div>
                            </a>
                            <a href="logout.php" class="btn-login">ออกจากระบบ</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-login">เข้าสู่ระบบ</a>
                            <a href="register.php" class="btn-register">สมัครสมาชิก</a>
                        <?php endif; ?>
                    </div>

                <ul class="nav-menu">
                    <li><a href="index.php">หน้าหลัก</a></li>
                    <li><a href="calculator.php">คำนวณแคลอรี่</a></li>
                    <li><a href="create-food.php">สร้างอาหาร</a></li>
                    <li><a href="blog.php">บทความ</a></li>
                    <li><a href="nutrition.php">ข้อมูลโภชนาการ</a></li>
                    <li><a href="contact.php" class="active">ติดต่อเรา</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-container">
            <h1>ติดต่อเรา</h1>
            <p class="contact-subtitle">เรายินดีที่จะได้ยินจากคุณ กรุณากรอกแบบฟอร์มด้านล่าง</p>

            <div class="contact-content">
                <!-- Contact Form -->
                <div class="contact-form-wrapper">
                    <form class="contact-form" id="contactForm">

                        <div class="form-group">
                            <label for="subject">หัวข้อ</label>
                            <input type="text" id="subject" name="subject" placeholder="กรุณากรอกหัวข้อ" required>
                        </div>

                        <div class="form-group">
                            <label for="message">ข้อความ</label>
                            <textarea id="message" name="message" rows="6" placeholder="กรุณากรอกข้อความ" required></textarea>
                        </div>

                        <button type="submit" class="btn-submit">ส่งข้อความ</button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="contact-info-wrapper">
                    <div class="contact-info-box">
                        <h3>ที่อยู่</h3>
                        <p>19/1 ถ.เพชรเกษม  </p>
                        <p>แขวงหนองค้างพลู เขตหนองแขม</p>
                        <p>กรุงเทพมหานคร 10160</p>
                    </div>

                    <div class="contact-info-box">
                        <h3>ติดต่อ</h3>
                        <p>📞 <a href="tel:098-765-4321">098-765-4321</a></p>
                        <p>✉️ <a href="mailto:caldee@gmail.com">caldee@gmail.com</a></p>
                        <p>📱 <a href="#">@caldee</a></p>
                        <p>LINE <a href="#">@caldee</a></p>
                    </div>

                    <div class="contact-info-box">
                        <h3>เวลาทำการ</h3>
                        <p>วันอังคาร - วันเสาร์</p>
                        <p>8:00 - 18:00 น.</p>
                        <p>วันอาทิตย์ - วันจันทร์ - ปิด</p>
                    </div>

                    <!-- <div class="contact-info-box">
                        <h3>ติดตามเรา</h3>
                        <div class="social-links">
                            <a href="#" class="social-icon">f</a>
                            <a href="#" class="social-icon">🐦</a>
                            <a href="#" class="social-icon">📷</a>
                            <a href="#" class="social-icon">▶️</a>
                        </div> -->
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="map-section">
                <h2>ที่ตั้งของเรา</h2>
                <div class="map-container">
                    <iframe src="https://maps.google.com/maps?q=19/1%20ถ.เพชรเกษม%20แขวงหนองค้างพลู%20เขตหนองแขม%20กรุงเทพมหานคร%2010160&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="400" style="border:0; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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
            <p>Copyright © 2015 Caldee.com, All Rights Reserved.</p>
            <p>Developed by Triam Enterprise Co.,Ltd AND Resolute Management Services CO.,LTD.</p>
        </div>
    </footer>
    
    <style>
    .profile-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.5rem 0.9rem;
        border-radius: 999px;
        border: 1px solid #e8e8e8;
        background: #fff7f2;
        max-width: 220px;
        margin-right: 8px;
    }
    .profile-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ff5500;
        color: #fff;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .profile-name {
        font-weight: 600;
        color: #333;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    </style>

    <script src="contact.js?v=<?php echo time(); ?>"></script>
</body>
</html>
