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
    <title>CalDee - คำนวณแคลอรี่และวางแผนอาหาร</title>
    <!-- โหลดไฟล์ CSS ที่ใช้สำหรับหน้าหลักและหน้าข้อมูลโภชนาการ -->
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="nutrition.css">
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
                    <!-- คลาส active ใช้เพื่อเน้นว่ากำลังอยู่หน้านี้ -->
                    <li><a href="index.php" class="active">หน้าหลัก</a></li>
                    <li><a href="calculator.php">คำนวณแคลอรี่</a></li>
                    <li><a href="create-food.php">สร้างอาหาร</a></li>
                    <li><a href="blog.php">บทความ</a></li>
                    <li><a href="nutrition.php">ข้อมูลโภชนาการ</a></li>
                    <li><a href="contact.php">ติดต่อเรา</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- ==============================================
         ส่วนฮีโร่ / ภาพสไลด์โชว์ (Hero Section Carousel)
         ============================================== -->
    <section class="hero">
        <!-- กล่องเก็บภาพสไลด์แต่ละภาพ -->
        <div class="hero-slides">
            <!-- สไลด์ที่ 1 (แสดงเป็นค่าเริ่มต้น มีคลาส active) พร้อมกำหนดภาพพื้นหลัง (ไล่สีดำทับเพื่อให้ตัวหนังสือชัด) -->
            <div class="slide active" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/img_001.jpg');">
                <div class="hero-content">
                    <h1>ยินดีต้อนรับสู่ CalDee</h1>
                    <p>เริ่มต้นดูแลสุขภาพของคุณตั้งแต่วันนี้ พร้อมระบบคำนวณแคลอรี่อัจฉริยะ</p>
                </div>
            </div>
            <!-- สไลด์ที่ 2 -->
            <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/img_002.jpg');">
                <div class="hero-content">
                    <h1>วางแผนมื้ออาหารได้อย่างอิสระ</h1>
                    <p>ระบบช่วยจัดตารางโภชนาการสำหรับเป้าหมายของคุณโดยเฉพาะ</p>
                </div>
            </div>
            <!-- สไลด์ที่ 3 -->
            <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/img_002.jpg');">
                <div class="hero-content">
                    <h1>คำนวณแคลอรี่ง่ายๆ </h1>
                    <p>ตัวช่วยคำนวณแคลอรี่ง่ายๆ สำหรับคุณที่ต้องการลดน้ำหนัก</p>
                </div>
            </div>
        </div>

        <!-- ปุ่มกดเลื่อนสไลด์ซ้าย-ขวา -->
        <div class="hero-slider">
            <button class="slider-btn prev">❮</button>
            <button class="slider-btn next">❯</button>
        </div>
    </section>

    <!-- (ส่วนนี้ถูกคอมเมนต์ปิดการทำงานไว้ในโค้ดต้นฉบับ เผื่อนำกลับมาใช้ใหม่) -->
    <!-- Food Categories
    <section class="food-categories">
        <h2>ประเภทข้อมูลอาหาร</h2>
        <div class="categories-grid">
            <div class="category-card">
                <img src="assets/img/img_017.jpg" alt="อาหาร">
                <h3>อาหาร</h3>
            </div>
            <div class="category-card">
                <img src="assets/img/img_017.jpg" alt="วัตถุดิบ">
                <h3>วัตถุดิบ</h3>
            </div>
            <!-- <div class="category-card">
                <img src="assets/img/img_017.jpg" alt="เครื่องดื่ม">
                <h3>เครื่องดื่ม</h3>
            </div> -->
        <!-- </div>
    </section> -->

    <!-- ==============================================
         ส่วนเมนูการคำนวณแคลอรี่ (Free Calculator Section)
         ============================================== -->
    <section class="calculator-section">
        <h2>คำนวณแคลอรี่ ฟรี</h2>
        <div class="calculator-grid">
            <!-- การ์ดฟีเจอร์ที่ 1: สร้างอาหาร -->
            <div class="calculator-card">
                <img src="assets/img/img_020.jpg" alt="สร้างอาหาร">
                <h3>สร้างอาหาร</h3>
                <p>สนุกกับการสร้างข้อมูลโภชนาการ เพื่อวางแผนการกิน</p>
                <a href="create-food.php" class="btn-start">START NOW</a>
            </div>
            <!-- การ์ดฟีเจอร์ที่ 2: คำนวณแคลอรี่ -->
            <div class="calculator-card">
                <img src="assets/img/img_003.jpg" alt="คำนวณแคลอรี่">
                <h3>คำนวณแคลอรี่</h3>
                <p>คำนวณปริมาณพลังงาน และ สารอาหารที่ต้องการต่อวัน</p>
                <a href="calculator.php" class="btn-start">START NOW</a>
            </div>
            <!-- การ์ดฟีเจอร์ที่ 3: ข้อมูลโภชนาการ -->
            <div class="calculator-card">
                <img src="assets/img/img_004.webp" alt="ข้อมูลโภชนาการ">
                <h3>ข้อมูลโภชนาการ</h3>
                <p>ฐานข้อมูลโภชนาการ ข้อมูลแคลอรี่ ให้คุณได้สนุกกับการวางแผนการกิน</p>
                <a href="nutrition.php" class="btn-start">START NOW</a>
            </div>
        </div>
    </section>

    <!-- ==============================================
         ส่วนแสดงอาหารยอดนิยม (Popular Items)
         ============================================== -->
    <style>
        /* จัดโครงสร้างตาราง (Grid) ให้การ์ดสามารถปรับขนาดอัตโนมัติ 
           หากมีพื้นที่พอ 1 แถวใส่การ์ดกว้างสุด 300px หรือถ้าจอเล็กก็เรียงลงมาตามความกว้าง */
        .popular-items .nutrition-grid {
            grid-template-columns: repeat(auto-fit, minmax(240px, 300px));
            justify-content: center;
        }
        /* กำหนดขนาดภาพและปรับฟอนต์ให้พอดีกับการ์ดในหน้าแรก */
        .popular-items .nutrition-img-header {
            height: 150px;
        }
        .popular-items .nutrition-item-name {
            font-size: 1.1rem;
        }
        .popular-items .nutrition-item-category {
            font-size: 0.95rem;
        }
        .popular-items .nutrition-item-content {
            padding: 1rem 1.2rem;
        }
        .popular-items .nutrition-item-info label {
            font-size: 0.8rem;
        }
        .popular-items .nutrition-item-info value,
        .popular-items .nutrition-item-info span {
            font-size: 0.85rem;
        }
    </style>
    
    <section class="popular-items" style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
        <!-- หัวข้อพร้อมลิงก์พาไปหน้าหลักของข้อมูลโภชนาการทั้งหมด -->
        <h2>ข้อมูลโภชนาการ <a href="nutrition.php" class="view-all">ทั้งหมด</a></h2>
        
        <div class="nutrition-grid">
            <!-- แสดงการ์ดอาหารยอดนิยม 3 อันดับแรก (ฮาร์ดโค้ดมาเพื่อแสดงหน้าแรกไวๆ) -->
            
            <!-- การ์ด 1 -->
            <div class="nutrition-item">
                <div class="nutrition-item-header">
                    <div class="nutrition-item-name">ไก่ต้มสมุนไพร</div>
                    <img src="assets/img/img_005.jpg" class="nutrition-img-header" alt="ไก่ต้มสมุนไพร">
                    <div class="nutrition-item-category">🥩 โปรตีน</div>
                </div>
                <div class="nutrition-item-content">
                    <div class="nutrition-item-info">
                        <label>แคลอรี่ (ต่อ 100g)</label>
                        <value>165 kcal</value>
                    </div>
                    <div class="nutrition-item-info">
                        <label>สารอาหาร</label>
                        <span>โปรตีน: 31g | คาร์บ: 0g | ไขมัน: 3.6g</span>
                    </div>
                    <div class="nutrition-item-info">
                        <label>ประโยชน์</label>
                        <value>โปรตีนสูง, ไขมันต่ำ, ดีต่อสร้างกล้ามเนื้อ</value>
                    </div>
                </div>
            </div>

            <!-- การ์ด 2 -->
            <div class="nutrition-item">
                <div class="nutrition-item-header">
                    <div class="nutrition-item-name">ปลาแซลมอน</div>
                    <img src="assets/img/img_006.jpg" class="nutrition-img-header" alt="ปลาแซลมอน">
                    <div class="nutrition-item-category">🥩 โปรตีน</div>
                </div>
                <div class="nutrition-item-content">
                    <div class="nutrition-item-info">
                        <label>แคลอรี่ (ต่อ 100g)</label>
                        <value>208 kcal</value>
                    </div>
                    <div class="nutrition-item-info">
                        <label>สารอาหาร</label>
                        <span>โปรตีน: 20g | คาร์บ: 0g | ไขมัน: 13g</span>
                    </div>
                    <div class="nutrition-item-info">
                        <label>ประโยชน์</label>
                        <value>โอเมก้า 3 สูง, ดีต่อหัวใจ, ลดอักเสบ</value>
                    </div>
                </div>
            </div>

            <!-- การ์ด 3 -->
            <div class="nutrition-item">
                <div class="nutrition-item-header">
                    <div class="nutrition-item-name">ไข่ต้ม</div>
                    <img src="assets/img/img_007.jpg" class="nutrition-img-header" alt="ไข่ต้ม">
                    <div class="nutrition-item-category">🥩 โปรตีน</div>
                </div>
                <div class="nutrition-item-content">
                    <div class="nutrition-item-info">
                        <label>แคลอรี่ (ต่อ 100g)</label>
                        <value>155 kcal</value>
                    </div>
                    <div class="nutrition-item-info">
                        <label>สารอาหาร</label>
                        <span>โปรตีน: 13g | คาร์บ: 1.1g | ไขมัน: 11g</span>
                    </div>
                    <div class="nutrition-item-info">
                        <label>ประโยชน์</label>
                        <value>โปรตีนสมบูรณ์, ราคาถูก, ดีต่อสายตา</value>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==============================================
         ส่วนโปรโมทการใช้งาน (LINE Section)
         ============================================== -->
    <section class="line-section">
        <h2>คำนวณแคลอรี่ง่ายขึ้น ได้แล้ววันนี้</h2>
        <p>เพียง Press @CalDee ด้านล่างเพื่อคํานวณได้เลย</p>
        <!-- ปุ่มจำลองการลิงก์ไปหา LINE หรือหน้าเครื่องคิดเลข -->
        <a href="calculator.php" class="btn-line">@CalDee</a>
    </section>

    <!-- ==============================================
         ส่วนบทความล่าสุด (Latest Articles)
         ============================================== -->
    <section class="articles-section">
        <!-- หัวข้อพร้อมลิงก์พาไปหน้าบทความรวม -->
        <h2>บทความล่าสุด <a href="blog.php" class="view-all">ทั้งหมด</a></h2>
        
        <div class="articles-grid">
            <!-- ดึงบทความมาแสดงเป็นตัวอย่าง 3 บทความแรก -->
            <!-- ตัวอย่างบทความที่ 1 -->
            <article class="blog-card">
                <img class="blog-image" src="assets/img/img_021.jpg" alt="บทความ">
                <div class="blog-content">
                    <span class="blog-category">การลดน้ำหนัก</span>
                    <p class="blog-date">19 กุมภาพันธ์ 2567</p>
                    <h3>เคล็ดลับหุ่นสวย 2:1:1</h3>
                    <p class="blog-excerpt">อาหารลดน้ำหนักมีหลายรูปแบบ ไม่ว่าจะเป็นการกินแบบ IF หรือการกินแบบ 2 : 1 : 1...</p>
                    <div class="blog-footer">
                        <span class="blog-author">โดย CalDee Team</span>
                        <!-- พารามิเตอร์ data-post-id ส่งให้ Javascript รู้ว่าต้องเปิด Modal เนื้อหาไหนเมื่อคลิกอ่านเพิ่มเติม -->
                        <a href="blog.php?post=1" class="read-more-btn js-index-open-article" data-post-id="1">อ่านเพิ่มเติม →</a>
                    </div>
                </div>
            </article>
            
            <!-- ตัวอย่างบทความที่ 2 -->
            <article class="blog-card">
                <img class="blog-image" src="assets/img/img_022.jpg" alt="บทความ">
                <div class="blog-content">
                    <span class="blog-category">โภชนาการ</span>
                    <p class="blog-date">18 กุมภาพันธ์ 2567</p>
                    <h3>โยเกิร์ตแต่ละแบบ ต่างกันยังไง?</h3>
                    <p class="blog-excerpt">ต่างทั้งเนื้อ รสชาติ และ... แคลอรี่! มารู้จักความแตกต่างเพื่อเลือกให้เหมาะกับสุขภาพของคุณ</p>
                    <div class="blog-footer">
                        <span class="blog-author">โดย CalDee Team</span>
                        <a href="blog.php?post=2" class="read-more-btn js-index-open-article" data-post-id="2">อ่านเพิ่มเติม →</a>
                    </div>
                </div>
            </article>

            <!-- ตัวอย่างบทความที่ 3 -->
            <article class="blog-card">
                <img class="blog-image" src="assets/img/img_023.jpg" alt="บทความ">
                <div class="blog-content">
                    <span class="blog-category">สุขภาพ</span>
                    <p class="blog-date">17 กุมภาพันธ์ 2567</p>
                    <h3>วิธีเลิกกินหวาน ทำง่ายๆ ไม่ฝืนตัวเอง</h3>
                    <p class="blog-excerpt">สำหรับใครที่ติดกินหวานจนเป็นนิสัยก็อย่ากังวลไป วันนี้ CalDee มี 8 วิธีเลิกกินหวานแบบค่อยเป็นค่อยไป</p>
                    <div class="blog-footer">
                        <span class="blog-author">โดย CalDee Team</span>
                        <a href="blog.php?post=3" class="read-more-btn js-index-open-article" data-post-id="3">อ่านเพิ่มเติม →</a>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- ==============================================
         หน้าต่างแสดงบทความแบบเต็ม (Article Modal Popup)
         (ทำหน้าที่เหมือนกับหน้า blog.php แต่มาทำงานที่หน้าแรกได้ด้วย)
         ============================================== -->
    <div id="articleModal" class="modal">
        <div class="modal-content">
            <!-- ปุ่มกากบาทปิด Modal -->
            <span class="close-modal" role="button" tabindex="0" aria-label="ปิด" onclick="closeModal()">&times;</span>
            <!-- บริเวณที่ระบบจะโหลดเนื้อหาบทความมาแทรกตรงกลาง (ผ่าน JavaScript) -->
            <div id="modalBody" class="modal-body"></div>
        </div>
    </div>

    <!-- ==============================================
         ส่วนท้ายเว็บ (Footer)
         ============================================== -->
    <footer class="footer">
        <div class="footer-content">
            <!-- คอลัมน์ที่อยู่ -->
            <div class="footer-section">
                <h4>ที่อยู่</h4>
                <p>19/1 ถ.เพชรเกษม</p>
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
    
    <!-- เรียกใช้สคริปต์หลัก ควบคุมสไลด์ การเลื่อนหน้าจอ ฯลฯ -->
    <script src="script.js"></script>
    
    <!-- เรียกใช้สคริปต์เฉพาะหน้าแรกสำหรับโหลดข้อมูลบทความขึ้น Modal (โดยแนบพารามิเตอร์ version ช่วยกันเบราว์เซอร์จำโค้ดเก่าแคช) -->
    <script src="index-articles.js?v=<?php echo filemtime(__DIR__ . '/index-articles.js'); ?>"></script>
</body>
</html>