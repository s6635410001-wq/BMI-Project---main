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
if ($action === 'delete_record') {
    $rid = (int)($_POST['record_id'] ?? 0);
    $uid = (int)($_POST['user_id'] ?? 0);
    if ($rid > 0) {
        $stmt = $conn->prepare("DELETE FROM bmi_records WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $rid);
            if ($stmt->execute()) {
                $flash = 'ลบรายการ BMI เรียบร้อยแล้ว';
                auditLog($conn, [
                    'actor_user_id' => $adminId,
                    'actor_role' => 'admin',
                    'target_user_id' => $uid > 0 ? $uid : null,
                    'action' => 'bmi.delete',
                    'entity' => 'bmi_records',
                    'entity_id' => $rid,
                ]);
            } else {
                $errors[] = 'ลบไม่สำเร็จ: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = 'ลบไม่สำเร็จ: ' . $conn->error;
        }
    }
}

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
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-page { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .card { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 18px; }
        .muted { color: var(--text-light); font-size: 0.95rem; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .btn { display: inline-block; border: 0; cursor: pointer; border-radius: 10px; padding: 10px 14px; font-weight: 700; text-decoration: none; }
        .btn-primary { background: var(--primary-color); color: #fff; }
        .btn-secondary { background: #eee; color: #222; }
        .btn-danger { background: #F44336; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 10px; border-bottom: 1px solid var(--border-color); text-align: left; vertical-align: top; }
        th { color: var(--text-light); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.3px; background: #fafafa; }
        .search { display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-top: 10px; }
        .search input { padding: 10px 12px; border-radius: 10px; border: 1px solid var(--border-color); min-width: 280px; }
        .alert { padding: 12px 14px; border-radius: 10px; margin: 12px 0; border: 1px solid; }
        .alert-ok { background: #eafaf1; color: #1e8449; border-color: #a9dfbf; }
        .alert-err { background: #fdecea; color: #c0392b; border-color: #f5c6cb; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; font-size: 0.9rem; }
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
                <input type="number" name="user_id" value="<?php echo h($qUser); ?>" placeholder="ค้นหาด้วย user_id…">
                <span class="muted">ตั้งแต่วันที่:</span>
                <input type="date" name="start_date" value="<?php echo h($startDate); ?>">
                <span class="muted">ถึงวันที่:</span>
                <input type="date" name="end_date" value="<?php echo h($endDate); ?>">
                <button type="submit" class="btn btn-primary">ค้นหา</button>
                <?php if ($userIdFilter > 0 || $startDate !== '' || $endDate !== ''): ?>
                    <a class="btn btn-secondary" href="./bmi_records.php">ล้าง</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top:16px;">
            <h2 style="margin-bottom:10px;">รายการ</h2>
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
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) === 0): ?>
                            <tr><td colspan="9" class="muted">ไม่พบข้อมูล</td></tr>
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
                                    <td>
                                        <form method="POST" onsubmit="return confirm('ลบรายการ BMI นี้จริงไหม?');" style="display:inline;">
                                            <input type="hidden" name="action" value="delete_record">
                                            <input type="hidden" name="record_id" value="<?php echo (int)$r['id']; ?>">
                                            <input type="hidden" name="user_id" value="<?php echo (int)$r['user_id']; ?>">
                                            <button class="btn btn-danger" type="submit">ลบ</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="muted" style="margin-top:10px;">
                หมายเหตุ: หน้านี้ยังเน้น “ดู + ลบ” เพื่อแก้ปัญหาข้อมูลผิดพลาดได้ทันที ถ้าต้องการ “แก้ไขค่าใน record” ผมเพิ่มหน้าแก้ไขเฉพาะ record ให้ได้
            </p>
        </div>
    </main>
</body>
</html>

?>
