<?php
session_start();
require_once __DIR__ . '/../connectdb.php';
require_once __DIR__ . '/../lib/audit_log.php';

// ป้องกัน non-admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$adminName = htmlspecialchars((string)($_SESSION['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$currentAdminId = (int)($_SESSION['user_id'] ?? 0);

function h(?string $v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$flash = '';

// Count admins (prevent demote last admin)
$adminCount = 0;
$res = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role = 'admin'");
if ($res) {
    $adminCount = (int)(($res->fetch_assoc()['c'] ?? 0));
}

$action = $_POST['action'] ?? '';





// Search
$q = trim((string)($_GET['q'] ?? ''));
$like = '%' . $q . '%';
$startDate = trim((string)($_GET['start_date'] ?? ''));
$endDate = trim((string)($_GET['end_date'] ?? ''));

// List users + stats (records count, last bmi record time)
$sql = "
    SELECT
        u.id,
        u.full_name,
        u.email,
        u.phone,
        u.role,
        COUNT(r.id) AS records_count,
        MAX(r.calculated_at) AS last_activity
    FROM users u
    LEFT JOIN bmi_records r ON r.user_id = u.id
    WHERE (? = '' OR u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)
    GROUP BY u.id
";

$having = [];
$types = "ssss";
$params = [$q, $like, $like, $like];

if ($startDate !== '') {
    $having[] = "DATE(MAX(r.calculated_at)) >= ?";
    $types .= "s";
    $params[] = $startDate;
}
if ($endDate !== '') {
    $having[] = "DATE(MAX(r.calculated_at)) <= ?";
    $types .= "s";
    $params[] = $endDate;
}

if (count($having) > 0) {
    $sql .= " HAVING " . implode(" AND ", $having);
}

$sql .= " ORDER BY u.id DESC";

$stmt = $conn->prepare($sql);
$users = [];
if ($stmt) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $users[] = $row;
    }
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
    <title>จัดการผู้ใช้ - Admin</title>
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
        .pill { display: inline-block; padding: 6px 12px; border-radius: 999px; background: rgba(255,85,0,0.08); color: #e64a00; font-weight: 800; font-size: 0.85rem; border: 1px solid rgba(255,85,0,0.2); text-transform: uppercase; }
        .pill-admin { background: rgba(155, 89, 182, 0.08); color: #8e44ad; border-color: rgba(155, 89, 182, 0.2); }
        table { width: 100%; border-collapse: separate; border-spacing: 0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border: 1px solid var(--border-color); background: white; }
        th, td { padding: 14px 15px; border-bottom: 1px solid var(--border-color); text-align: left; vertical-align: middle; }
        th { color: var(--dark-accent); font-size: 0.95rem; font-weight: 800; background: #fdfaf8; border-bottom: 2px solid var(--primary-color); white-space: nowrap; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background-color: #fff9f5; }
        .alert { padding: 15px 20px; border-radius: 12px; margin: 15px 0; border: 1px solid; font-weight: 600; }
        .alert-ok { background: #eafaf1; color: #1e8449; border-color: #a9dfbf; box-shadow: 0 4px 10px rgba(30,132,73,0.1); }
        .alert-err { background: #fdecea; color: #c0392b; border-color: #f5c6cb; box-shadow: 0 4px 10px rgba(192,57,43,0.1); }
        .search { display:flex; gap:12px; flex-wrap:wrap; align-items:center; background: #fffaf5; padding: 16px 20px; border-radius: 12px; border: 1px solid #ffebe0; width: 100%; margin-top: 15px; }
        .search input { padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border-color); font-family: inherit; font-size: 0.95rem; outline: none; transition: border-color 0.3s; min-width: 250px; }
        .search input:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(255,85,0,0.1); }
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
                    <li><a href="./manage_users.php" class="active">จัดการผู้ใช้</a></li>
                    <li><a href="./bmi_records.php">BMI</a></li>
                    <li><a href="./contact_messages.php">ข้อความติดต่อ</a></li>
                    <li><a href="./activity_log.php">Activity Log</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="admin-page">
        <div class="card">
            <h1 style="margin-bottom:6px;">จัดการผู้ใช้</h1>
            <p class="muted">ผู้ดูแลระบบ: <?php echo $adminName; ?></p>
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
                <span class="muted" style="font-weight: 700; color: var(--dark-accent);">🔍 ค้นหาผู้ใช้:</span>
                <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="ชื่อ / อีเมล / เบอร์โทร…">
                <span class="muted" style="margin-left: 10px; font-weight: 600;">ใช้งานล่าสุดตั้งแต่:</span>
                <input type="date" name="start_date" value="<?php echo h($startDate); ?>" style="min-width: unset;">
                <span class="muted" style="font-weight: 600;">-</span>
                <input type="date" name="end_date" value="<?php echo h($endDate); ?>" style="min-width: unset;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">ค้นหา</button>
                <?php if ($q !== '' || $startDate !== '' || $endDate !== ''): ?>
                    <a class="btn btn-secondary" href="./manage_users.php" style="padding: 10px 20px;">ล้างตัวกรอง</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top:24px;">
            <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px;">
                <h2 style="margin: 0; color: var(--dark-accent); font-weight: 800; font-size: 1.8rem;">รายการผู้ใช้</h2>
            </div>
            <div style="overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ชื่อ</th>
                            <th>อีเมล</th>
                            <th>โทร</th>
                            <th>Role</th>
                            <th>ประวัติ BMI</th>
                            <th>ใช้งานล่าสุด</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) === 0): ?>
                            <tr><td colspan="7" class="muted">ไม่พบผู้ใช้</td></tr>
                        <?php else: ?>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?php echo (int)$u['id']; ?></td>
                                    <td><strong><?php echo h($u['full_name'] ?? ''); ?></strong></td>
                                    <td><?php echo h($u['email'] ?? ''); ?></td>
                                    <td><?php echo h($u['phone'] ?? ''); ?></td>
                                    <td><span class="pill <?php echo $u['role'] === 'admin' ? 'pill-admin' : ''; ?>"><?php echo h($u['role'] ?? ''); ?></span></td>
                                    <td><?php echo (int)($u['records_count'] ?? 0); ?> ครั้ง</td>
                                    <td><?php echo $u['last_activity'] ? h($u['last_activity']) : '-'; ?></td>

                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="muted" style="margin-top:10px;">
                หมายเหตุ: “ใช้งานล่าสุด” ในหน้านี้อิงจากเวลาบันทึก BMI ล่าสุด (<code>bmi_records.calculated_at</code>) เพราะระบบยังไม่มี log การ login
            </p>
        </div>
    </main>
</body>
</html>