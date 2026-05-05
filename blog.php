<?php
// เริ่มต้นใช้งาน Session (สำหรับการจดจำสถานะการล็อกอินของผู้ใช้ข้ามหน้าเว็บต่างๆ)
session_start();

// ตรวจสอบว่ามีตัวแปร user_id อยู่ใน Session หรือไม่ ถ้ามีแปลว่าล็อกอินแล้ว (ได้ค่า true)
$isLoggedIn = isset($_SESSION['user_id']);

// ดึงชื่อผู้ใช้มาแสดงผล ถ้าไม่ได้ตั้งไว้ให้ใช้ค่าว่าง ('') 
// ใช้ htmlspecialchars เพื่อป้องกันการโจมตีแบบ XSS (Cross-Site Scripting) เวลานำไปแสดงผลบนหน้าเว็บ
$displayName = htmlspecialchars($_SESSION['name'] ?? '', ENT_QUOTES, 'UTF-8');

// ถ้ายังไม่ได้ล็อกอิน ให้เตะกลับไปหน้า login.php
if (!$isLoggedIn) {
    header('Location: login.php');
    exit(); // หยุดการทำงานของหน้านี้ทันที
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บทความ - CalDee</title>
    <!-- โหลดไฟล์ CSS ที่ใช้สำหรับหน้าหลักและหน้า blog (พร้อมป้องกันแคช) -->
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="blog.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- ==============================================
         ส่วน Header (แถบเมนูด้านบน)
         ============================================== -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <!-- โลโก้ของเว็บไซต์ -->
                <div class="logo">
                    <img src="img1.jpg" alt="CalDee">
                    <span>CalDee</span>
                </div>

                <!-- ส่วนแสดงปุ่มล็อกอิน / ข้อมูลผู้ใช้ -->
                <div class="auth-buttons">
                        <?php if ($isLoggedIn): ?>
                            <!-- ถ้าล็อกอินแล้ว จะแสดงชื่อผู้ใช้เป็นปุ่มวงรี (Chip) คลิกแล้วไปหน้าโปรไฟล์ได้ -->
                            <a href="profile.php" style="text-decoration: none; color: inherit;">
                                <div class="profile-chip" title="<?php echo $displayName; ?>" style="cursor: pointer;">
                                    <span class="profile-icon">👤</span>
                                    <span class="profile-name"><?php echo $displayName; ?></span>
                                </div>
                            </a>
                            <!-- ปุ่มสำหรับออกจากระบบ (Logout) -->
                            <a href="logout.php" class="btn-login">ออกจากระบบ</a>
                        <?php else: ?>
                            <!-- ถ้ายังไม่ล็อกอิน ให้แสดงปุ่มเข้าสู่ระบบ / สมัครสมาชิก (โค้ดดักไว้ข้างบนแล้วว่าถ้าไม่ล็อกอินเข้าหน้านี้ไม่ได้ แต่นี่เป็นโค้ดเผื่อไว้) -->
                            <a href="login.php" class="btn-login">เข้าสู่ระบบ</a>
                            <a href="register.php" class="btn-register">สมัครสมาชิก</a>
                        <?php endif; ?>
                    </div>

                <!-- เมนูนำทาง (Navigation Links) -->
                <ul class="nav-menu">
                    <li><a href="index.php">หน้าหลัก</a></li>
                    <li><a href="calculator.php">คำนวณแคลอรี่</a></li>
                    <li><a href="create-food.php">สร้างอาหาร</a></li>
                    <!-- คลาส active ใช้เพื่อเน้นว่ากำลังอยู่หน้านี้ -->
                    <li><a href="blog.php" class="active">บทความ</a></li>
                    <li><a href="nutrition.php">ข้อมูลโภชนาการ</a></li>
                    <li><a href="contact.php">ติดต่อเรา</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- ==============================================
         ส่วนเนื้อหาหลัก (Blog Section)
         ============================================== -->
    <section class="blog-section">
        <div class="blog-container">
            <h1>บทความล่าสุด</h1>
            <p class="blog-subtitle">เรียนรู้เคล็ดลับการกินอาหารเพื่อสุขภาพและการลดน้ำหนัก</p>

            <!-- ส่วนเครื่องมือค้นหาและกรอง (Search & Filter) -->
            <div class="blog-controls">
                <!-- ช่องพิมพ์ข้อความค้นหา (id="searchInput" จะถูกเรียกใช้ใน blog.js) -->
                <input type="text" id="searchInput" placeholder="ค้นหาบทความ..." class="search-box">
                
                <!-- Dropdown เลือกหมวดหมู่ (id="categoryFilter" จะถูกเรียกใช้ใน blog.js) -->
                <select id="categoryFilter" class="category-filter">
                    <option value="">ทั้งหมด</option>
                    <option value="health">สุขภาพ</option>
                    <option value="diet">การลดน้ำหนัก</option>
                    <option value="nutrition">โภชนาการ</option>
                    <option value="recipe">สูตรอาหาร</option>
                </select>
            </div>

            <!-- กล่องสำหรับใส่การ์ดบทความ (Blog Grid) 
                 ข้อมูลจะถูกสร้างและนำมาใส่ในนี้ด้วย JavaScript (blog.js) -->
            <div class="blog-grid" id="blogGrid">
                <!-- Blog posts will be loaded here -->
            </div>

            <!-- ส่วนควบคุมหน้า (Pagination) -->
            <div class="pagination">
                <button class="page-btn prev-page">← ก่อนหน้า</button>
                <div class="page-numbers" id="pageNumbers">
                    <!-- ปุ่มตัวเลขหน้า (1, 2, 3) จะถูกสร้างด้วย JavaScript -->
                </div>
                <button class="page-btn next-page">ถัดไป →</button>
            </div>
        </div>
    </section>

    <!-- ==============================================
         ส่วนท้ายเว็บ (Footer)
         ============================================== -->
    <footer class="footer">
        <div class="footer-content">
            <!-- คอลัมน์ที่อยู่ -->
            <div class="footer-section">
                <h4>ที่อยู่</h4>
                <p>19/1 ถ.เพชรเกษม  </p>
                <p>แขวงหนองค้างพลู เขตหนองแขม</p>
                <p>กรุงเทพมหานคร 10160</p>
            </div>
            <!-- คอลัมน์เวลาทำการ -->
            <div class="footer-section">
                <h4>เวลาทำการ</h4>
                <p>วันอังคาร - วันเสาร์</p>
                <p>8:00 - 18:00 น.</p>
                <p>วันอาทิตย์ - วันจันทร์ - ปิด</p>
            </div>
            <!-- คอลัมน์ลิงก์ที่เกี่ยวข้อง -->
            <div class="footer-section">
                <h4>ลิงก์</h4>
                <ul>
                    <li><a href="#">ข้อตกลงและเงื่อนไข</a></li>
                    <li><a href="#">นโยบายความเป็นส่วนตัว</a></li>
                </ul>
            </div>
        </div>
        <!-- ข้อความลิขสิทธิ์ -->
        <div class="footer-bottom">
            <p>Copyright © 2015 CalDee.com, All Rights Reserved.</p>
            <p>Developed by Triam Enterprise Co.,Ltd AND Resolute Management Services CO.,LTD.</p>
        </div>
    </footer>

    <!-- CSS สำหรับปุ่มโปรไฟล์ผู้ใช้ -->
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
        text-overflow: ellipsis; /* ถ้าชื่อยาวเกินไป ให้แสดงเป็น ... ท้ายชื่อ */
    }
    </style>

    <!-- ==============================================
         หน้าต่างแสดงบทความแบบเต็ม (Article Modal Popup)
         ============================================== -->
    <div id="articleModal" class="modal">
        <!-- กรอบเนื้อหาภายใน Modal -->
        <div class="modal-content">
            <!-- ปุ่มกากบาทมุมขวาบน (เรียกฟังก์ชัน closeModal() จาก blog.js) -->
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <!-- บริเวณสำหรับแทรกข้อมูลบทความเต็ม (ถูกสั่งการด้วย JavaScript) -->
            <div id="modalBody" class="modal-body">
                <!-- Content will be injected here -->
            </div>
        </div>
    </div>

    <!-- เรียกใช้สคริปต์ JavaScript สำหรับควบคุมการทำงานในหน้านี้ (ดึงข้อมูล, ค้นหา, เปลี่ยนหน้า) -->
    <script src="blog.js"></script>
</body>
</html>
