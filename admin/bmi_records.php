<?php
session_start();
require_once __DIR__ . '/../connectdb.php';
require_once __DIR__ . '/../lib/audit_log.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$adminId = (int)($_SESSION['user_id'] ?? 0);
$adminName = htmlspecialchars((string)($_SESSION['name'] ?? ''), ENT_QUOTES, 'UTF-8');

function h(?string $v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$flash = '';

$action = $_POST['action'] ?? '';

$userIdFilter = (int)($_GET['user_id'] ?? ($_POST['user_id'] ?? 0));
$qUser = $userIdFilter > 0 ? (string)$userIdFilter : '';

$startDate = trim((string)($_GET['start_date'] ?? ''));
$endDate = trim((string)($_GET['end_date'] ?? ''));

$sql = "
    SELECT
        r.id,
        r.user_id,
        r.bmi,
        r.bmi_status,
        r.height_cm,
        r.weight_kg,
        r.age,
        r.gender,
        r.tdee,
        r.daily_goal_kcal,
        r.calculated_at
    FROM bmi_records r
    WHERE (? = 0 OR r.user_id = ?)
      AND (? = '' OR DATE(r.calculated_at) >= ?)
      AND (? = '' OR DATE(r.calculated_at) <= ?)
    ORDER BY r.id DESC
    LIMIT 200
";

$rows = [];
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("iissss", $userIdFilter, $userIdFilter, $startDate, $startDate, $endDate, $endDate);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $stmt->close();
} else {
    $errors[] = 'โหลดข้อมูลไม่สำเร็จ: ' . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติ BMI - Admin</title>
    <link rel="stylesheet" href="../styles.css?v=<?php echo time(); ?>">
    <style>
        .admin-page { max-width: 1350px; margin: 0 auto; padding: 40px 20px; }
        .card { 
            background: linear-gradient(to bottom, #ffffff 0%, #fefcfb 100%); 
            border: 1px solid var(--border-color); 
            border-radius: 20px; 
            padding: 30px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        }
        .muted { color: var(--text-light); font-size: 0.95rem; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .btn { display: inline-flex; align-items: center; justify-content: center; border: 0; cursor: pointer; border-radius: 12px; padding: 10px 18px; font-weight: 700; text-decoration: none; transition: all 0.3s ease; font-size: 0.95rem; }
        .btn-primary { background: linear-gradient(135deg, var(--primary-color) 0%, #e64a00 100%); color: #fff; box-shadow: 0 4px 15px rgba(255,85,0,0.2); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255,85,0,0.3); }
        .btn-secondary { background: #f1f1f1; color: #333; }
        .btn-secondary:hover { background: #e2e2e2; transform: translateY(-2px); }
        .btn-danger { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: #fff; box-shadow: 0 4px 15px rgba(231,76,60,0.2); }
        .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(231,76,60,0.3); }
        .btn-icon { padding: 8px 12px; font-size: 1.1rem; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border: 1px solid var(--border-color); background: white; }
        th, td { padding: 14px 15px; border-bottom: 1px solid var(--border-color); text-align: left; vertical-align: middle; }
        th { color: var(--dark-accent); font-size: 0.95rem; font-weight: 800; background: #fdfaf8; border-bottom: 2px solid var(--primary-color); white-space: nowrap; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background-color: #fff9f5; }
        .alert { padding: 15px 20px; border-radius: 12px; margin: 15px 0; border: 1px solid; font-weight: 600; }
        .alert-ok { background: #eafaf1; color: #1e8449; border-color: #a9dfbf; box-shadow: 0 4px 10px rgba(30,132,73,0.1); }
        .alert-err { background: #fdecea; color: #c0392b; border-color: #f5c6cb; box-shadow: 0 4px 10px rgba(192,57,43,0.1); }
        .search { display:flex; gap:12px; flex-wrap:wrap; align-items:center; background: #fffaf5; padding: 16px 20px; border-radius: 12px; border: 1px solid #ffebe0; width: 100%; margin-top: 15px; }
        .search input { padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border-color); font-family: inherit; font-size: 0.95rem; outline: none; transition: border-color 0.3s; min-width: 200px; }
        .search input:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(255,85,0,0.1); }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; font-size: 0.95rem; font-weight: 500; }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <img src="../img1.jpg" alt="CalDee">
                    <span>CalDee</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="../index.php">หน้าหลัก</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="./manage_food.php">จัดการอาหาร</a></li>
                    <li><a href="./manage_users.php">จัดการผู้ใช้</a></li>
                    <li><a href="./bmi_records.php" class="active">BMI</a></li>
                    <li><a href="./contact_messages.php">ข้อความติดต่อ</a></li>
                    <li><a href="./activity_log.php">Activity Log</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="admin-page">
        <div class="card">
            <h1 style="margin-bottom:6px;">ประวัติการคำนวณ BMI</h1>
            <p class="muted">ผู้ดูแลระบบ: <?php echo $adminName; ?> · แสดงล่าสุด 200 รายการ</p>

            <div class="actions" style="margin-top: 10px;">
                <a class="btn btn-secondary" href="dashboard.php">← กลับ Dashboard</a>
            </div>

            <?php if ($flash !== ''): ?>
                <div class="alert alert-ok"><?php echo h($flash); ?></div>
            <?php endif; ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-err">
                    <div style="font-weight:800; margin-bottom: 6px;">เกิดข้อผิดพลาด</div>
                    <ul style="margin-left: 18px;">
                        <?php foreach ($errors as $e): ?>
                            <li><?php echo h($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="search" method="GET">
                <span class="muted" style="font-weight: 700; color: var(--dark-accent);">🔍 ค้นหา:</span>
                <input type="number" name="user_id" value="<?php echo h($qUser); ?>" placeholder="กรอกรหัส User ID…">
                <span class="muted" style="margin-left: 10px; font-weight: 600;">ตั้งแต่วันที่:</span>
                <input type="date" name="start_date" value="<?php echo h($startDate); ?>" style="min-width: unset;">
                <span class="muted" style="font-weight: 600;">-</span>
                <input type="date" name="end_date" value="<?php echo h($endDate); ?>" style="min-width: unset;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">ค้นหา</button>
                <?php if ($userIdFilter > 0 || $startDate !== '' || $endDate !== ''): ?>
                    <a class="btn btn-secondary" href="./bmi_records.php" style="padding: 10px 20px;">ล้างตัวกรอง</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top:24px;">
            <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px;">
                <h2 style="margin: 0; color: var(--dark-accent); font-weight: 800; font-size: 1.8rem;">รายการบันทึก BMI</h2>
            </div>
            <div style="overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Record ID</th>
                            <th>User ID</th>
                            <th>เวลา</th>
                            <th>BMI</th>
                            <th>สถานะ</th>
                            <th>ส่วนสูง/น้ำหนัก</th>
                            <th>อายุ/เพศ</th>
                            <th>เป้าหมาย kcal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) === 0): ?>
                            <tr><td colspan="8" class="muted">ไม่พบข้อมูล</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td class="mono"><?php echo (int)$r['id']; ?></td>
                                    <td class="mono"><?php echo (int)$r['user_id']; ?></td>
                                    <td class="mono"><?php echo h((string)($r['calculated_at'] ?? '-')); ?></td>
                                    <td class="mono"><?php echo h((string)($r['bmi'] ?? '')); ?></td>
                                    <td><?php echo h((string)($r['bmi_status'] ?? '')); ?></td>
                                    <td class="mono"><?php echo h((string)($r['height_cm'] ?? '')); ?> cm / <?php echo h((string)($r['weight_kg'] ?? '')); ?> kg</td>
                                    <td class="mono"><?php echo h((string)($r['age'] ?? '')); ?> / <?php echo h((string)($r['gender'] ?? '')); ?></td>
                                    <td class="mono"><?php echo h((string)($r['daily_goal_kcal'] ?? '')); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>

?>
