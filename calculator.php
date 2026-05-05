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
    <title>คำนวณแคลอรี่ - CalDee</title>
    <!-- โหลดไฟล์ CSS ที่ใช้สำหรับหน้าหลักและหน้าคำนวณแคลอรี่ (พร้อมป้องกันแคช) -->
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="calculator.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    <!-- คลาส active ใช้เพื่อเน้นว่ากำลังอยู่หน้านี้ -->
                    <li><a href="calculator.php" class="active">คำนวณแคลอรี่</a></li>
                    <li><a href="create-food.php">สร้างอาหาร</a></li>
                    <li><a href="blog.php">บทความ</a></li>
                    <li><a href="nutrition.php">ข้อมูลโภชนาการ</a></li>
                    <li><a href="contact.php">ติดต่อเรา</a></li>
                </ul>
            </div>
        </nav>
    </header>
    
    <!-- ==============================================
         ส่วนเครื่องคิดเลขแคลอรี่ (Calculator Section)
         ============================================== -->
    <section class="calculator-main">
        <div class="calculator-container">
            <h1>คำนวณแคลอรี่และสุขภาพของคุณ</h1>
            <p class="subtitle">กรอกข้อมูลส่วนตัวของคุณเพื่อได้รับคำแนะนำด้านโภชนาการที่เหมาะสม</p>
            <!-- กล่องแจ้งเตือน (ซ่อนไว้ก่อน) จะถูกเปิดใช้ด้วย JavaScript หากมีข้อความแจ้งเตือนดึงข้อมูลจากโปรไฟล์ -->
            <div id="profileNotice" class="profile-notice" style="display:none;"></div>

            <!-- แบบฟอร์มกรอกข้อมูลเพื่อคำนวณ -->
            <div class="calculator-form">
                
                <!-- แถวที่ 1: ข้อมูลวันเกิด -->
                <div class="form-row" id="birthFieldsRow">
                    <div class="form-group">
                        <label for="birthYear">ปีเกิด</label>
                        <!-- เลือกปีเกิด (ตัวเลือกถูกสร้างด้วย JavaScript) -->
                        <select id="birthYear" required>
                            <option value="">เลือกปี</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="birthMonth">เดือนเกิด</label>
                        <select id="birthMonth" required>
                            <option value="">เลือกเดือน</option>
                            <option value="1">มกราคม</option>
                            <option value="2">กุมภาพันธ์</option>
                            <option value="3">มีนาคม</option>
                            <option value="4">เมษายน</option>
                            <option value="5">พฤษภาคม</option>
                            <option value="6">มิถุนายน</option>
                            <option value="7">กรกฎาคม</option>
                            <option value="8">สิงหาคม</option>
                            <option value="9">กันยายน</option>
                            <option value="10">ตุลาคม</option>
                            <option value="11">พฤศจิกายน</option>
                            <option value="12">ธันวาคม</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="birthDay">วันเกิด</label>
                        <!-- เลือกวันเกิด (ปรับเปลี่ยนตามเดือน/ปีด้วย JavaScript) -->
                        <select id="birthDay" required>
                            <option value="">เลือกวัน</option>
                        </select>
                    </div>
                </div>

                <!-- แถวที่ 2: อายุ และ เพศ -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="age">อายุ (ปี) - คำนวณอัตโนมัติ</label>
                        <!-- อายุจะถูกคำนวณและนำมาใส่ที่นี่โดยอัตโนมัติ (แก้ไขเองไม่ได้ readonly) -->
                        <input type="number" id="age" min="1" max="150" placeholder="คำนวณจากวันเกิด" readonly>
                    </div>
                    <div class="form-group" id="genderFieldGroup">
                        <label for="gender">เพศ</label>
                        <select id="gender" required>
                            <option value="">เลือกเพศ</option>
                            <option value="male">ชาย</option>
                            <option value="female">หญิง</option>
                        </select>
                    </div>
                </div>

                <!-- แถวที่ 3: ส่วนสูง และ น้ำหนัก -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="height">ส่วนสูง (ซม.)</label>
                        <input type="number" id="height" min="50" max="250" placeholder="เช่น 170" required oninput="let p=this.value.split('.');let c=false;if(p[0].length>3){p[0]=p[0].slice(0,3);c=true;}if(p.length>1&&p[1].length>2){p[1]=p[1].slice(0,2);c=true;}if(c)this.value=p.join('.');">
                    </div>
                    <div class="form-group">
                        <label for="weight">น้ำหนัก (กก.)</label>
                        <input type="number" id="weight" min="20" max="300" step="0.1" placeholder="เช่น 70" required oninput="let p=this.value.split('.');let c=false;if(p[0].length>3){p[0]=p[0].slice(0,3);c=true;}if(p.length>1&&p[1].length>2){p[1]=p[1].slice(0,2);c=true;}if(c)this.value=p.join('.');">
                    </div>
                </div>

                <!-- แถวที่ 4: ระดับกิจกรรม และ เป้าหมาย -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="activity">ระดับกิจกรรม</label>
                        <!-- ค่า value คือตัวคูณในการคำนวณ TDEE -->
                        <select id="activity" required>
                            <option value="">เลือกระดับกิจกรรม</option>
                            <option value="sedentary">นั่งทำงานส่วนใหญ่</option>
                            <option value="light">ออกกำลังเบา ๆ 1-3 วัน/สัปดาห์</option>
                            <option value="moderate">ออกกำลังปานกลาง 3-5 วัน/สัปดาห์</option>
                            <option value="active">ออกกำลังหนัก 6-7 วัน/สัปดาห์</option>
                            <option value="veryactive">ออกกำลังหนักมาก/ทำงานหนัก</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="goal">เป้าหมาย</label>
                        <select id="goal" required>
                            <option value="">เลือกเป้าหมาย</option>
                            <option value="lose">ลดน้ำหนัก</option>
                            <option value="maintain">รักษาน้ำหนัก</option>
                            <option value="gain">เพิ่มน้ำหนัก</option>
                        </select>
                    </div>
                </div>

                <!-- ปุ่มคำนวณ เรียกฟังก์ชัน calculateHealth() ใน calculator.js -->
                <button type="button" class="btn-calculate" onclick="calculateHealth()">คำนวณ</button>
            </div>

            <!-- ==============================================
                 ส่วนแสดงผลลัพธ์ (Results Section) - ซ่อนไว้ตอนแรก 
                 ============================================== -->
            <div id="resultsSection" class="results-section" style="display: none;">
                <div class="results-grid">
                    <!-- การ์ด 1: BMI Result -->
                    <div class="result-card">
                        <h3>BMI (ดัชนีมวลกาย)</h3>
                        <div class="result-value" id="bmiValue">--</div>
                        <p id="bmiStatus" class="result-status">--</p>
                        <div class="bmi-info">
                            <p><strong>BMI < 18.5:</strong> น้ำหนักน้อย</p>
                            <p><strong>BMI 18.5 - 24.9:</strong> น้ำหนักปกติ</p>
                            <p><strong>BMI 25 - 29.9:</strong> น้ำหนักเกิน</p>
                            <p><strong>BMI ≥ 30:</strong> อ้วน</p>
                        </div>
                    </div>

                    <!-- การ์ด 2: BMR Result -->
                    <div class="result-card">
                        <h3>BMR (อัตราการเผาผลาญพื้นฐาน)</h3>
                        <div class="result-value" id="bmrValue">--</div>
                        <p class="result-unit">แคลอรี่/วัน</p>
                        <div class="bmr-info">
                            <p>นี่คือจำนวนแคลอรี่ที่ร่างกายของคุณใช้ในแต่ละวันเพื่อทำกิจกรรมพื้นฐาน</p>
                        </div>
                    </div>

                    <!-- การ์ด 3: TDEE Result -->
                    <div class="result-card">
                        <h3>TDEE (พลังงานที่ใช้ทั้งวัน)</h3>
                        <div class="result-value" id="tdeeValue">--</div>
                        <p class="result-unit">แคลอรี่/วัน</p>
                        <div class="tdee-info">
                            <p>จำนวนแคลอรี่ทั้งหมดที่คุณควรบริโภคในแต่ละวัน</p>
                        </div>
                    </div>

                    <!-- การ์ด 4: เป้าหมายแคลอรี่รายวัน -->
                    <div class="result-card">
                        <h3>เป้าหมายแคลอรี่ประจำวัน</h3>
                        <div class="result-value" id="dailyGoalValue">--</div>
                        <p class="result-unit">แคลอรี่/วัน</p>
                        <div id="goalInfo" class="goal-info"></div>
                    </div>
                </div>

                <!-- สัดส่วนสารอาหารแนะนำ (Nutrition Recommendations) -->
                <div class="nutrition-section">
                    <h2>แนะนำสารอาหารที่ควรบริโภค</h2>
                    <div class="nutrition-grid">
                        <div class="nutrition-card">
                            <div class="nutrition-icon">🥩</div>
                            <h4>โปรตีน</h4>
                            <div class="nutrition-value" id="proteinValue">--</div>
                            <p class="nutrition-unit">กรัม/วัน</p>
                            <p class="nutrition-info">ช่วยสร้างและซ่อมแซมกล้ามเนื้อ</p>
                        </div>
                        <div class="nutrition-card">
                            <div class="nutrition-icon">🌾</div>
                            <h4>คาร์โบไฮเดรต</h4>
                            <div class="nutrition-value" id="carbsValue">--</div>
                            <p class="nutrition-unit">กรัม/วัน</p>
                            <p class="nutrition-info">แหล่งพลังงานหลักของร่างกาย</p>
                        </div>
                        <div class="nutrition-card">
                            <div class="nutrition-icon">🥑</div>
                            <h4>ไขมัน</h4>
                            <div class="nutrition-value" id="fatValue">--</div>
                            <p class="nutrition-unit">กรัม/วัน</p>
                            <p class="nutrition-info">ช่วยดูดซึมวิตามินและสร้างฮอร์โมน</p>
                        </div>
                    </div>
                </div>

                <!-- วิเคราะห์สารอาหารที่ขาด (Deficiency Analysis) -->
                <div class="deficiency-section">
                    <h2>สารอาหารที่อาจขาด</h2>
                    <!-- รายการจะถูกแทรกที่นี่โดย JavaScript -->
                    <div id="deficiencyList" class="deficiency-list"></div>
                </div>

                <!-- ==============================================
                     ส่วนประวัติและกราฟ (History & Charts Section)
                     ============================================== -->
                <div class="history-section">
                    <h2>📊 ประวัติการเปลี่ยนแปลงของร่างกาย</h2>
                    
                    <!-- เครื่องมือกรองข้อมูลกราฟ -->
                    <div class="history-controls" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 20px;">
                        <select id="historyFilter" class="history-filter" style="padding: 10px 15px; background: white; border: 1px solid var(--border-color, #ccc); border-radius: 8px; font-weight: 500; font-family: inherit; color: var(--text-dark, #333); cursor: pointer;">
                            <option value="all">ดูข้อมูลทั้งหมด</option>
                            <option value="monthly">รายเดือน (30 วันล่าสุด)</option>
                            <option value="weekly">รายสัปดาห์ (7 วันล่าสุด)</option>
                            <option value="custom">กำหนดช่วงเวลาเอง</option>
                        </select>

                        <!-- ฟิลด์ระบุวันที่กำหนดเอง (จะโชว์เมื่อเลือก "กำหนดช่วงเวลาเอง") -->
                        <div id="customDateRange" style="display: none; align-items: center; gap: 10px;">
                            <input type="date" id="startDateFilter" class="history-filter" style="padding: 9px 12px; border: 1px solid #ccc; border-radius: 8px; font-family: inherit;">
                            <span>ถึง</span>
                            <input type="date" id="endDateFilter" class="history-filter" style="padding: 9px 12px; border: 1px solid #ccc; border-radius: 8px; font-family: inherit;">
                        </div>

                        <!-- ปุ่มล้างประวัติ และ ดาวน์โหลดข้อมูล -->
                        <button id="clearHistoryBtn" class="btn-clear-history">ล้างประวัติ</button>
                        <button id="exportHistoryBtn" class="btn-export-history">ดาวน์โหลดข้อมูล</button>
                    </div>

                    <!-- กราฟเส้นแสดงแนวโน้มน้ำหนัก/BMI/TDEE -->
                    <div class="charts-container">
                        <div class="chart-wrapper full-width">
                            <h3>📈 ทิศทางการเปลี่ยนแปลงของร่างกาย</h3>
                            <!-- ใช้งานร่วมกับไลบรารี Chart.js -->
                            <canvas id="overallChart"></canvas>
                            <div id="healthSummary" class="health-summary"></div>
                        </div>
                    </div>

                    <!-- ตารางประวัติการคำนวณย้อนหลัง -->
                    <div class="history-table">
                        <h3>ประวัติการคำนวณ</h3>
                        <table id="historyTable">
                            <thead>
                                <tr>
                                    <th>วันที่</th>
                                    <th>น้ำหนัก (กก.)</th>
                                    <th>BMI</th>
                                    <th>BMR</th>
                                    <th>TDEE</th>
                                    <th>เป้าหมาย</th>
                                </tr>
                            </thead>
                            <tbody id="historyTableBody">
                                <!-- ข้อมูลตารางจะถูกดึงมาใส่ด้วย JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ==============================================
                     ส่วนจัดเมนูอาหารแนะนำ (Menu Recommendations)
                     ============================================== -->
                <div class="menu-section">
                    <h2>แนะนำเมนูอาหารประจำวัน</h2>
                    
                    <div class="menu-meal">
                        <h3>🌅 อาหารเช้า (ประมาณ 25% ของแคลอรี่)</h3>
                        <div id="breakfastMenu" class="menu-items"></div>
                    </div>

                    <div class="menu-meal">
                        <h3>🥗 อาหารกลางวัน (ประมาณ 35% ของแคลอรี่)</h3>
                        <div id="lunchMenu" class="menu-items"></div>
                    </div>

                    <div class="menu-meal">
                        <h3>🍽️ อาหารเย็น (ประมาณ 30% ของแคลอรี่)</h3>
                        <div id="dinnerMenu" class="menu-items"></div>
                    </div>

                    <div class="menu-meal">
                        <h3>🍎 อาหารว่าง (ประมาณ 10% ของแคลอรี่)</h3>
                        <div id="snackMenu" class="menu-items"></div>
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

    <!-- โหลดไลบรารี Chart.js สำหรับวาดกราฟ -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <!-- โหลดไลบรารี SweetAlert2 สำหรับแจ้งเตือนแบบสวยงาม -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- เรียกใช้สคริปต์หลักของหน้าคำนวณแคลอรี่ (แนบ parameter เวลา ป้องกันแคชเก่า) -->
    <script src="calculator.js?v=<?php echo time(); ?>"></script>
</body>
</html>