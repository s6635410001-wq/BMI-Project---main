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
    <title>ข้อมูลโภชนาการ - CalDee</title>
    <!-- โหลดไฟล์ CSS ที่ใช้สำหรับหน้าหลักและหน้าข้อมูลโภชนาการ (พร้อมป้องกันแคช) -->
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="nutrition.css?v=<?php echo time(); ?>">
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
                            <!-- ถ้ายังไม่ล็อกอิน ให้แสดงปุ่มเข้าสู่ระบบ / สมัครสมาชิก -->
                            <a href="login.php" class="btn-login">เข้าสู่ระบบ</a>
                            <a href="register.php" class="btn-register">สมัครสมาชิก</a>
                        <?php endif; ?>
                    </div>

                <!-- เมนูนำทาง (Navigation Links) -->
                <ul class="nav-menu">
                    <li><a href="index.php">หน้าหลัก</a></li>
                    <li><a href="calculator.php">คำนวณแคลอรี่</a></li>
                    <li><a href="create-food.php">สร้างอาหาร</a></li>
                    <li><a href="blog.php">บทความ</a></li>
                    <!-- คลาส active ใช้เพื่อเน้นว่ากำลังอยู่หน้านี้ -->
                    <li><a href="nutrition.php" class="active">ข้อมูลโภชนาการ</a></li>
                    <li><a href="contact.php">ติดต่อเรา</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- ==============================================
         ส่วนเนื้อหาหลัก (Nutrition Section)
         ============================================== -->
    <section class="nutrition-section">
        <div class="nutrition-container">
            <h1>ข้อมูลโภชนาการ</h1>
            <p class="subtitle">เรียนรู้เกี่ยวกับสารอาหารและประโยชน์ของอาหารต่างๆ</p>

            <!-- ส่วนเครื่องมือค้นหาและกรอง (Search & Filter) -->
            <div class="nutrition-controls">
                <!-- ช่องพิมพ์ข้อความค้นหา (id="searchNutrition" จะถูกเรียกใช้ใน nutrition.js) -->
                <input type="text" id="searchNutrition" placeholder="ค้นหาอาหาร..." class="search-box">
                <!-- Dropdown เลือกหมวดหมู่อาหาร -->
                <select id="categoryFilter" class="category-filter">
                    <option value="">ทั้งหมด</option>
                    <option value="protein">โปรตีน</option>
                    <option value="carbs">คาร์โบไฮเดรต</option>
                    <option value="fat">ไขมัน</option>
                    <option value="vegetables">ผัก</option>
                    <option value="fruits">ผลไม้</option>
                </select>
            </div>

            <!-- กล่องสำหรับใส่การ์ดข้อมูลอาหาร (Nutrition Grid) 
                 ข้อมูลจะถูกสร้างและนำมาใส่ในนี้อัตโนมัติด้วย JavaScript (nutrition.js) -->
            <div class="nutrition-grid" id="nutritionGrid">
                <!-- Nutrition items will be loaded here -->
            </div>

            <!-- ==============================================
                 ส่วนกล่องเนื้อหาที่แบ่งเป็นแท็บ (Tabs)
                 ============================================== -->
            <div class="nutrition-tabs">
                <!-- แถบปุ่มกดเลือกแท็บ -->
                <div class="tabs-header">
                    <!-- ปุ่มเปิดแท็บสารอาหารหลัก (active เป็นค่าเริ่มต้น) -->
                    <button class="tab-btn active" data-tab="macronutrients">สารอาหารหลัก</button>
                    <!-- ปุ่มเปิดแท็บสารอาหารรอง -->
                    <button class="tab-btn" data-tab="micronutrients">สารอาหารรอง</button>
                    <!-- ปุ่มเปิดแท็บแนวทางการบริโภค -->
                    <button class="tab-btn" data-tab="guidelines">แนวทางการบริโภค</button>
                </div>

                <!-- 1. เนื้อหาของแท็บ "สารอาหารหลัก" (แสดงเป็นค่าเริ่มต้นเพราะมีคลาส active) -->
                <div class="tab-content active" id="macronutrients">
                    <div class="nutrition-info-grid">
                        <div class="nutrition-card">
                            <h3>🥩 โปรตีน</h3>
                            <p><strong>ประโยชน์:</strong> สร้างและซ่อมแซมกล้ามเนื้อ เนื้อเยื่อ และเอนไซม์</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 0.8-1.0 กรัม/กิโลกรัมน้ำหนักตัว/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> เนื้อสัตว์, ปลา, ไข่, ถั่ว, นม</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>🍞 คาร์โบไฮเดรต</h3>
                            <p><strong>ประโยชน์:</strong> ให้พลังงานต่อร่างกาย ช่วยในการทำงานของสมอง</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 45-65% ของแคลอรี่รวมต่อวัน</p>
                            <p><strong>แหล่งอาหาร:</strong> ข้าว, ขนมปัง, ผลไม้, ผัก, ถั่ว</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>🧈 ไขมัน</h3>
                            <p><strong>ประโยชน์:</strong> ช่วยดูดซึมวิตามิน, ให้พลังงาน, ปกป้องอวัยวะ</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 20-35% ของแคลอรี่รวมต่อวัน</p>
                            <p><strong>แหล่งอาหาร:</strong> น้ำมันมะกอก, ถั่ว, ปลา, ไข่, นม</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>🌾 ใยอาหาร</h3>
                            <p><strong>ประโยชน์:</strong> ช่วยย่อยอาหาร, ลดระดับน้ำตาล, ลดคอเลสเตอรอล</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 25-35 กรัม/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> ผัก, ผลไม้, ข้าวกล้อง, ถั่ว</p>
                        </div>
                    </div>
                </div>

                <!-- 2. เนื้อหาของแท็บ "สารอาหารรอง" (ซ่อนอยู่จนกว่าจะถูกคลิก) -->
                <div class="tab-content" id="micronutrients">
                    <div class="nutrition-info-grid">
                        <div class="nutrition-card">
                            <h3>💊 วิตามิน A</h3>
                            <p><strong>ประโยชน์:</strong> ดีต่อสายตา ผิวหนัง ภูมิคุ้มกัน</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 700-900 mcg/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> แครอท, ฟักทอง, ผักใบเขียว, ไข่</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>💊 วิตามิน C</h3>
                            <p><strong>ประโยชน์:</strong> ภูมิคุ้มกัน, ต้านอนุมูลอิสระ, ช่วยดูดซึมเหล็ก</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 75-90 mg/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> ส้ม, สตรอเบอร์รี่, พริก, บรอกโคลี</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>💊 วิตามิน D</h3>
                            <p><strong>ประโยชน์:</strong> ดูดซึมแคลเซียม, กระดูกแข็งแรง</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 600-800 IU/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> ปลา, ไข่, นม, แดดแล้ง</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>⛏️ แคลเซียม</h3>
                            <p><strong>ประโยชน์:</strong> กระดูกแข็งแรง, ฟันแข็งแรง, การหดตัวของกล้ามเนื้อ</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 1000-1200 mg/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> นม, ชีส, ผักใบเขียว, ปลา</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>⛏️ เหล็ก</h3>
                            <p><strong>ประโยชน์:</strong> ขนส่งออกซิเจน, ป้องกันโลหิตจาง</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 8-18 mg/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> เนื้อแดง, ไก่, ผัก, ถั่ว</p>
                        </div>
                        <div class="nutrition-card">
                            <h3>⛏️ สังกะสี</h3>
                            <p><strong>ประโยชน์:</strong> ภูมิคุ้มกัน, ซ่อมแซมเนื้อเยื่อ</p>
                            <p><strong>ปริมาณที่ต้องการ:</strong> 8-11 mg/วัน</p>
                            <p><strong>แหล่งอาหาร:</strong> เนื้อ, ปลา, ไข่, ถั่ว</p>
                        </div>
                    </div>
                </div>

                <!-- 3. เนื้อหาของแท็บ "แนวทางการบริโภค" (ซ่อนอยู่จนกว่าจะถูกคลิก) -->
                <div class="tab-content" id="guidelines">
                    <div class="guidelines-content">
                        <div class="guideline-item">
                            <h3>🥗 แนวทางการบริโภคอาหารสมดุล</h3>
                            <ul>
                                <li>ผัก 3-4 จาน/วัน (ครึ่งจานเป็นผักใบเขียว)</li>
                                <li>ผลไม้ 2-3 ผล/วัน</li>
                                <li>โปรตีน 5-6 ออนซ์/วัน</li>
                                <li>ธัญพืช 5-8 ออนซ์/วัน (อย่างน้อยครึ่งหนึ่งเป็นธัญพืชเต็มเมล็ด)</li>
                                <li>นม 2-3 แก้ว/วัน</li>
                            </ul>
                        </div>
                        <div class="guideline-item">
                            <h3>⚠️ ข้อควรหลีกเลี่ยง</h3>
                            <ul>
                                <li>ลดการบริโภคน้ำตาล (น้อยกว่า 10% ของแคลอรี่รวม)</li>
                                <li>ลดการบริโภคเกลือ (น้อยกว่า 2,300 mg/วัน)</li>
                                <li>หลีกเลี่ยงไขมันอิ่มตัว (น้อยกว่า 10% ของแคลอรี่รวม)</li>
                                <li>จำกัดแอลกอฮอล์</li>
                                <li>หลีกเลี่ยงอาหารแปรรูป</li>
                            </ul>
                        </div>
                        <div class="guideline-item">
                            <h3>💧 ปริมาณน้ำที่ต้องการ</h3>
                            <ul>
                                <li>ผู้ใหญ่: 8-10 แก้ว/วัน (ประมาณ 2 ลิตร)</li>
                                <li>เพิ่มเติมเมื่อออกกำลังกาย</li>
                                <li>เพิ่มเติมในสภาพอากาศร้อน</li>
                                <li>ดื่มน้ำเมื่อรู้สึกหิว</li>
                            </ul>
                        </div>
                        <div class="guideline-item">
                            <h3>🏃 การออกกำลังกายและโภชนาการ</h3>
                            <ul>
                                <li>ออกกำลังกายอย่างน้อย 150 นาที/สัปดาห์</li>
                                <li>บริโภคโปรตีนหลังออกกำลังกาย</li>
                                <li>ดื่มน้ำก่อน ระหว่าง และหลังออกกำลังกาย</li>
                                <li>ทานอาหารเบา 2-3 ชั่วโมงก่อนออกกำลังกาย</li>
                            </ul>
                        </div>
                    </div>
                </div>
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
        text-overflow: ellipsis; /* ตัดข้อความที่ยาวเกินไปให้เป็น ... */
    }
    </style>

    <!-- เรียกใช้สคริปต์ที่ควบคุมการทำงานของหน้านี้และสคริปต์หลักของเว็บ -->
    <script src="nutrition.js"></script>
    <script src="script.js"></script>

</body>
</html>

