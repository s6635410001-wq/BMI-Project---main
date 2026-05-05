<?php
session_start();
require 'connectdb.php';

$isLoggedIn = isset($_SESSION['user_id']);
if (!$isLoggedIn) {
    header('Location: login.php');
    exit();
}

$displayName = htmlspecialchars($_SESSION['name'] ?? '', ENT_QUOTES, 'UTF-8');
$user_id = (int)$_SESSION['user_id'];

// Get user info
$stmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();
$stmt->close();

// Get BMI records
$stmt = $conn->prepare("SELECT * FROM bmi_records WHERE user_id = ? ORDER BY calculated_at ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recordsResult = $stmt->get_result();

$records = [];
$totalBmi = 0;
while ($row = $recordsResult->fetch_assoc()) {
    $records[] = $row;
    $totalBmi += (float)$row['bmi'];
}
$stmt->close();

$countBmi = count($records);
$avgBmi = $countBmi > 0 ? ($totalBmi / $countBmi) : 0;
$firstRecord = $countBmi > 0 ? $records[0] : null;
$latestRecord = $countBmi > 0 ? $records[$countBmi - 1] : null;

$weightChange = 0;
if ($firstRecord && $latestRecord) {
    $weightChange = (float)$latestRecord['weight_kg'] - (float)$firstRecord['weight_kg'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - CalDee</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 4rem auto;
            padding: 0 2rem;
            min-height: 60vh;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            background: linear-gradient(135deg, #ff5500 0%, #200404 100%);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 85, 0, 0.2);
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .profile-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background-color: white;
            color: #ff5500;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .profile-info {
            z-index: 1;
        }

        .profile-info h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .profile-info p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0.3rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: linear-gradient(to bottom, #ffffff 0%, #fefcfb 100%);
            border-radius: 20px;
            padding: 2.5rem 1.5rem;
            box-shadow: var(--shadow-sm);
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid var(--border-color);
            border-top: 5px solid var(--primary-color);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .stat-title {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--dark-accent);
            margin-bottom: 0.5rem;
        }

        .stat-desc {
            font-size: 0.95rem;
            color: var(--text-light);
            line-height: 1.5;
        }

        .recent-activity {
            background: linear-gradient(to bottom, #ffffff 0%, #fefcfb 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }

        .recent-activity h2 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .activity-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            border: 1px solid var(--border-color);
        }

        .activity-table th, .activity-table td {
            padding: 1.2rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
            font-size: 1rem;
            color: var(--text-dark);
        }

        .activity-table th {
            color: var(--dark-accent);
            font-weight: 800;
            background: #fdfaf8;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--primary-color);
        }

        .activity-table tr:last-child td {
            border-bottom: none;
        }

        .activity-table tbody tr:hover td {
            background-color: #fff9f5;
        }

        .trend-up { color: #e74c3c; font-weight: bold; }
        .trend-down { color: #2ecc71; font-weight: bold; }
        .trend-neutral { color: #95a5a6; font-weight: bold; }

        .goal-badge {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 15px;
            border-radius: 20px;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
        }

    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="nav-top">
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
        </div>
        <div class="nav-bottom">
            <ul class="nav-menu">
                <li><a href="index.php">หน้าหลัก</a></li>
                <li><a href="calculator.php">คำนวณแคลอรี่</a></li>
                <li><a href="create-food.php">สร้างอาหาร</a></li>
                <li><a href="blog.php">บทความ</a></li>
                <li><a href="nutrition.php">ข้อมูลโภชนาการ</a></li>
                <li><a href="contact.php">ติดต่อเรา</a></li>
            </ul>
        </div>
    </header>

    <main class="profile-container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">👤</div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($user['full_name'] ?? ''); ?></h1>
                <p>📧 <?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                <?php if (!empty($user['phone'])): ?>
                <p>📱 <?php echo htmlspecialchars($user['phone'] ?? ''); ?></p>
                <?php endif; ?>
                
                <?php 
                $goalText = '-';
                $goalColor = '#999';
                if ($latestRecord) {
                    if ($latestRecord['goal'] === 'lose') { $goalText = 'ลดน้ำหนัก'; $goalColor = '#e74c3c'; }
                    elseif ($latestRecord['goal'] === 'gain') { $goalText = 'เพิ่มน้ำหนัก'; $goalColor = '#3498db'; }
                    elseif ($latestRecord['goal'] === 'maintain') { $goalText = 'รักษาน้ำหนัก'; $goalColor = '#f39c12'; }
                }
                ?>
                <div class="goal-badge" style="background-color: <?php echo $goalColor; ?>;">
                    🎯 เป้าหมายปัจจุบัน: <?php echo $goalText; ?>
                </div>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <div style="margin-top: 15px;">
                    <a href="admin/dashboard.php" style="display: inline-block; padding: 10px 24px; background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.2) 100%); color: #fff; text-decoration: none; border-radius: 999px; font-size: 0.95rem; font-weight: 700; border: 1px solid rgba(255,255,255,0.4); backdrop-filter: blur(5px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.25)'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.2) 100%)'; this.style.transform='translateY(0)';">
                        🛡️ จัดการระบบ (Admin Dashboard)
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistics Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div style="width: 70px; height: 70px; border-radius: 50%; background: #f5eef8; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem auto; box-shadow: 0 4px 10px rgba(155, 89, 182, 0.2);">⚖️</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.15rem; margin-bottom: 0.5rem;">ค่าเฉลี่ย BMI ของคุณ</div>
                <div class="stat-value" style="font-size: 3rem; color: transparent; background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); -webkit-background-clip: text; background-clip: text; display: inline-block; font-weight: 800; margin-bottom: 0.8rem;"><?php echo number_format($avgBmi, 1); ?></div>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); margin-top: 0.5rem;">จากประวัติสถิติทั้งหมด <strong style="color: var(--dark-accent);"><?php echo $countBmi; ?></strong> ครั้ง</div>
            </div>

            <div class="stat-card">
                <div style="width: 70px; height: 70px; border-radius: 50%; background: #ebf5fb; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem auto; box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);">🏃‍♂️</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.15rem; margin-bottom: 0.5rem;">สรุปการเปลี่ยนแปลงของมวลร่างกาย</div>
                <div class="stat-value <?php echo $weightChange > 0 ? 'trend-up' : ($weightChange < 0 ? 'trend-down' : 'trend-neutral'); ?>" style="font-size: 3rem; display: inline-block; font-weight: 800; margin-bottom: 0.8rem;">
                    <?php 
                        if ($weightChange > 0) {
                            echo '+' . number_format($weightChange, 1) . ' <span style="font-size:1.2rem; font-weight:700;">kg</span>';
                        } elseif ($weightChange < 0) {
                            echo number_format($weightChange, 1) . ' <span style="font-size:1.2rem; font-weight:700;">kg</span>';
                        } else {
                            echo '0 <span style="font-size:1.2rem; font-weight:700;">kg</span>';
                        }
                    ?>
                </div>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); line-height: 1.6; margin-top: 0.5rem;">
                    <?php if ($firstRecord && $latestRecord): ?>
                        น้ำหนักตอนเริ่มต้น: <strong style="color: var(--dark-accent);"><?php echo number_format($firstRecord['weight_kg'], 1); ?> kg</strong><br>
                        น้ำหนักล่าสุด: <strong style="color: var(--dark-accent);"><?php echo number_format($latestRecord['weight_kg'], 1); ?> kg</strong>
                    <?php else: ?>
                        ยังไม่มีข้อมูลสถิติ
                    <?php endif; ?>
                </div>
            </div>

            <div class="stat-card">
                <div style="width: 70px; height: 70px; border-radius: 50%; background: #fff4e5; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem auto; box-shadow: 0 4px 10px rgba(243, 156, 18, 0.2);">🔥</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.15rem; margin-bottom: 0.5rem;">TDEE ล่าสุด</div>
                <div class="stat-value" style="font-size: 3rem; color: transparent; background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); -webkit-background-clip: text; background-clip: text; display: inline-block; font-weight: 800; margin-bottom: 0.8rem;">
                    <?php echo $latestRecord ? number_format($latestRecord['tdee'], 0) : '-'; ?> 
                    <?php if($latestRecord): ?>
                        <span style="font-size:1.2rem; font-weight:700; color: var(--text-light); vertical-align: middle;">kcal</span>
                    <?php endif; ?>
                </div>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); margin-top: 0.5rem;">พลังงานที่ร่างกายใช้เบื้องต้นในแต่ละวัน</div>
            </div>
        </div>

        <!-- Daily Macros & Health Score Section -->
        <!-- Daily Macros & Health Score Section -->
        <h2 style="margin-bottom: 2rem; font-size: 1.8rem; color: var(--dark-accent); font-weight: 800; display: flex; align-items: center; gap: 10px;">
            <div style="background: linear-gradient(135deg, #ff5500 0%, #e64a00 100%); color: white; width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 4px 10px rgba(255,85,0,0.3);">🍳</div>
            เป้าหมายพลังงานและสารอาหารวันนี้
        </h2>
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            
            <div class="stat-card" style="border-top: 5px solid #f39c12;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #fff4e5; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.2rem auto; box-shadow: 0 4px 10px rgba(243, 156, 18, 0.2);">🎯</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.1rem;">แคลอรี่เป้าหมาย</div>
                <div class="stat-value" style="font-size: 2.2rem; color: transparent; background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); -webkit-background-clip: text; background-clip: text; display: inline-block; font-weight: 800; margin-bottom: 0.5rem;"><?php echo $latestRecord ? number_format($latestRecord['daily_goal_kcal'], 0) : '0'; ?></div>
                <span style="font-size:1rem; font-weight:700; color: var(--text-light); margin-left: 5px;">kcal</span>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); margin-top: 0.5rem;">พลังงานที่ควรได้รับตามเป้าหมาย</div>
            </div>

            <div class="stat-card" style="border-top: 5px solid #e74c3c;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #fdecea; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.2rem auto; box-shadow: 0 4px 10px rgba(231, 76, 60, 0.2);">🥩</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.1rem;">โปรตีน</div>
                <div class="stat-value" style="font-size: 2.2rem; color: transparent; background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); -webkit-background-clip: text; background-clip: text; display: inline-block; font-weight: 800; margin-bottom: 0.5rem;"><?php echo $latestRecord ? number_format($latestRecord['protein_g'], 1) : '0'; ?></div>
                <span style="font-size:1rem; font-weight:700; color: var(--text-light); margin-left: 5px;">g</span>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); margin-top: 0.5rem;">สร้างและซ่อมแซมกล้ามเนื้อ</div>
            </div>

            <div class="stat-card" style="border-top: 5px solid #3498db;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #ebf5fb; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.2rem auto; box-shadow: 0 4px 10px rgba(52, 152, 219, 0.2);">🍚</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.1rem;">คาร์บ</div>
                <div class="stat-value" style="font-size: 2.2rem; color: transparent; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); -webkit-background-clip: text; background-clip: text; display: inline-block; font-weight: 800; margin-bottom: 0.5rem;"><?php echo $latestRecord ? number_format($latestRecord['carbs_g'], 1) : '0'; ?></div>
                <span style="font-size:1rem; font-weight:700; color: var(--text-light); margin-left: 5px;">g</span>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); margin-top: 0.5rem;">พลังงานหลักของร่างกาย</div>
            </div>

            <div class="stat-card" style="border-top: 5px solid #2ecc71;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #eafaf1; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.2rem auto; box-shadow: 0 4px 10px rgba(46, 204, 113, 0.2);">🥑</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.1rem;">ไขมันดี</div>
                <div class="stat-value" style="font-size: 2.2rem; color: transparent; background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); -webkit-background-clip: text; background-clip: text; display: inline-block; font-weight: 800; margin-bottom: 0.5rem;"><?php echo $latestRecord ? number_format($latestRecord['fat_g'], 1) : '0'; ?></div>
                <span style="font-size:1rem; font-weight:700; color: var(--text-light); margin-left: 5px;">g</span>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); margin-top: 0.5rem;">รักษาสมดุลฮอร์โมน</div>
            </div>

            <div class="stat-card" style="border-top: 5px solid #9b59b6;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: #f5eef8; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.2rem auto; box-shadow: 0 4px 10px rgba(155, 89, 182, 0.2);">💯</div>
                <div class="stat-title" style="font-weight: 700; color: var(--dark-accent); font-size: 1.1rem;">คะแนนสุขภาพ</div>
                <div class="stat-value" style="font-size: 2.2rem; color: transparent; background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); -webkit-background-clip: text; background-clip: text; display: inline-block; font-weight: 800; margin-bottom: 0.5rem;"><?php echo $latestRecord ? (int)$latestRecord['health_score'] : '0'; ?></div>
                <span style="font-size:1rem; font-weight:700; color: var(--text-light); margin-left: 5px;">/ 100</span>
                <div class="stat-desc" style="font-size: 0.95rem; color: var(--text-light); margin-top: 0.5rem;">ประเมินจาก BMI และ BMR</div>
            </div>
        </div>

        <!-- Chart Section -->
        <?php if ($countBmi > 0): ?>
        <div class="recent-activity" style="margin-bottom: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2 style="margin-bottom: 0;">📈 แนวโน้มการเปลี่ยนแปลง</h2>
                <select id="profileFilter" style="padding: 8px 15px; border-radius: 8px; border: 1px solid var(--border-color); font-family: inherit; font-weight: 500; cursor: pointer;">
                    <option value="all">ดูข้อมูลทั้งหมด</option>
                    <option value="monthly">รายเดือน (30 วันล่าสุด)</option>
                    <option value="weekly">รายสัปดาห์ (7 วันล่าสุด)</option>
                </select>
            </div>
            <div style="position: relative; height:400px; width:100%;">
                <canvas id="progressChart"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <h2 style="margin-bottom: 1.5rem;">📜 ประวัติการคำนวณล่าสุด</h2>
            <?php if ($countBmi > 0): ?>
            <div style="overflow-x:auto;">
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>วันที่และเวลา</th>
                            <th>ส่วนสูง (cm)</th>
                            <th>น้ำหนัก (kg)</th>
                            <th>BMI</th>
                            <th>สถานะ BMI</th>
                            <th>เป้าหมาย</th>
                        </tr>
                    </thead>
                    <tbody id="profileActivityTable">
                        <!-- JS Table Generation -->
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div style="text-align: center; padding: 3rem 0;">
                <p style="color: var(--text-light); font-size: 1.1rem; margin-bottom: 1.5rem;">คุณยังไม่มีประวัติการคำนวณในระบบ</p>
                <a href="calculator.php" class="btn-login" style="text-decoration: none; padding: 0.8rem 2rem; display: inline-block;">เริ่มคำนวณแคลอรี่เลย!</a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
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
        transition: all 0.3s;
    }
    .profile-chip:hover {
        background: #ffebe0;
        border-color: #ff5500;
        transform: translateY(-1px);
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

    <?php if ($countBmi > 0): ?>
    <script>
        const records = <?php echo json_encode($records); ?>;
        let profileChart = null;
        
        function getStatusColor(status) {
            // Can be expanded as needed, using default for now
            return '#ff5500';
        }
        
        function formatDate(dateStr) {
            const d = new Date(dateStr);
            const pad = (n) => n.toString().padStart(2, '0');
            return `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
        }

        function updateProfileView(filter) {
            let filteredRecords = records;
            const now = new Date();
            now.setHours(0, 0, 0, 0);
            
            if (filter !== 'all') {
                filteredRecords = records.filter(r => {
                    const d = new Date(r.calculated_at);
                    d.setHours(0, 0, 0, 0);
                    
                    const diffTime = now.getTime() - d.getTime();
                    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                    
                    if (filter === 'weekly') return diffDays <= 7;
                    if (filter === 'monthly') return diffDays <= 30;
                    return true;
                });
            }
            
            // Render Table (top 5 from filtered)
            const tbody = document.getElementById('profileActivityTable');
            if (tbody) {
                if (filteredRecords.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #999;">ไม่มีข้อมูลในช่วงเวลานี้</td></tr>';
                } else {
                    const recentRecords = [...filteredRecords].reverse().slice(0, 5);
                    tbody.innerHTML = recentRecords.map(rec => `
                        <tr>
                            <td>${formatDate(rec.calculated_at)}</td>
                            <td><strong>${parseFloat(rec.height_cm).toFixed(1)}</strong></td>
                            <td><strong>${parseFloat(rec.weight_kg).toFixed(1)}</strong></td>
                            <td>${parseFloat(rec.bmi).toFixed(1)}</td>
                            <td>
                                <span style="padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; background: #FFF5F0; color: ${getStatusColor(rec.bmi_status)}; font-weight: 600; white-space: nowrap;">
                                    ${rec.bmi_status || '-'}
                                </span>
                            </td>
                            <td>${rec.goal || '-'}</td>
                        </tr>
                    `).join('');
                }
            }

            // Render Chart
            const labels = filteredRecords.map(r => {
                const d = new Date(r.calculated_at);
                return d.getDate() + '/' + (d.getMonth() + 1) + '/' + d.getFullYear();
            });
            const weightData = filteredRecords.map(r => parseFloat(r.weight_kg));
            const bmiData = filteredRecords.map(r => parseFloat(r.bmi));

            const ctx = document.getElementById('progressChart').getContext('2d');
            if (profileChart) {
                profileChart.destroy();
            }

            profileChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'น้ำหนัก (kg)',
                            data: weightData,
                            borderColor: '#e74c3c',
                            backgroundColor: 'rgba(231, 76, 60, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#e74c3c',
                            pointRadius: 5,
                            yAxisID: 'y'
                        },
                        {
                            label: 'BMI',
                            data: bmiData,
                            borderColor: '#2ecc71',
                            backgroundColor: 'rgba(46, 204, 113, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#2ecc71',
                            pointRadius: 5,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: { size: 14 }
                            }
                        }
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: { display: true, text: 'น้ำหนัก (kg)' }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: { display: true, text: 'BMI' },
                            grid: { drawOnChartArea: false }
                        }
                    }
                }
            });
        }

        document.getElementById('profileFilter')?.addEventListener('change', (e) => {
            updateProfileView(e.target.value);
        });

        // Initialize
        updateProfileView('all');
        
    </script>
    <?php endif; ?>
</body>
</html>
