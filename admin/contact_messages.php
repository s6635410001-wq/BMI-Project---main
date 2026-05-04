<?php
session_start();
require_once __DIR__ . '/../connectdb.php';
require_once __DIR__ . '/../lib/audit_log.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

function h(?string $v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

function tableHasColumn(mysqli $conn, string $table, string $column): bool
{
    $t = $conn->real_escape_string($table);
    $c = $conn->real_escape_string($column);
    $res = $conn->query("SHOW COLUMNS FROM `{$t}` LIKE '{$c}'");
    return $res ? ($res->num_rows > 0) : false;
}

// Ensure time column exists for admin display
if (!tableHasColumn($conn, 'contact_messages', 'created_at')) {
    @$conn->query("ALTER TABLE contact_messages ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
}

$q = trim((string)($_GET['q'] ?? ''));
$like = '%' . $q . '%';
$startDate = trim((string)($_GET['start_date'] ?? ''));
$endDate = trim((string)($_GET['end_date'] ?? ''));

$hasCreatedAt = tableHasColumn($conn, 'contact_messages', 'created_at');
$hasReadAt = tableHasColumn($conn, 'contact_messages', 'read_at');
$hasStatus = tableHasColumn($conn, 'contact_messages', 'status');
$hasUserId = tableHasColumn($conn, 'contact_messages', 'user_id');

$selectCols = "id, name, email, phone, subject, message";
if ($hasUserId) $selectCols .= ", user_id";
if ($hasCreatedAt) $selectCols .= ", created_at";
if ($hasReadAt) $selectCols .= ", read_at";
if ($hasStatus) $selectCols .= ", status";

$sql = "
    SELECT {$selectCols}
    FROM contact_messages
    WHERE (? = '' OR name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ? OR message LIKE ?)
";

$types = "ssssss";
$params = [$q, $like, $like, $like, $like, $like];

if ($hasCreatedAt) {
    $sql .= " AND (? = '' OR DATE(created_at) >= ?) ";
    $sql .= " AND (? = '' OR DATE(created_at) <= ?) ";
    $types .= "ssss";
    $params[] = $startDate;
    $params[] = $startDate;
    $params[] = $endDate;
    $params[] = $endDate;
}

$sql .= " ORDER BY id DESC LIMIT 200";

$rows = [];
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $stmt->close();
}

$adminName = h((string)($_SESSION['name'] ?? ''));
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อความติดต่อ - Admin</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-page { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .card { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 18px; }
        .muted { color: var(--text-light); font-size: 0.95rem; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .btn { display: inline-block; border: 0; cursor: pointer; border-radius: 10px; padding: 10px 14px; font-weight: 700; text-decoration: none; }
        .btn-primary { background: var(--primary-color); color: #fff; }
        .btn-secondary { background: #eee; color: #222; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 10px; border-bottom: 1px solid var(--border-color); text-align: left; vertical-align: top; }
        th { color: var(--text-light); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.3px; background: #fafafa; }
        .search { display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-top: 10px; }
        .search input { padding: 10px 12px; border-radius: 10px; border: 1px solid var(--border-color); min-width: 320px; }
        .msg { max-width: 520px; white-space: pre-wrap; color: var(--text-light); }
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
                    <li><a href="./bmi_records.php">BMI</a></li>
                    <li><a href="./contact_messages.php" class="active">ข้อความติดต่อ</a></li>
                    <li><a href="./activity_log.php">Activity Log</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="admin-page">
        <div class="card">
            <h1 style="margin-bottom:6px;">ข้อความที่ผู้ใช้ติดต่อมา</h1>
            <p class="muted">ผู้ดูแลระบบ: <?php echo $adminName; ?> · แสดงล่าสุด 200 รายการ</p>

            <div class="actions" style="margin-top: 10px;">
                <a class="btn btn-secondary" href="dashboard.php">← กลับ Dashboard</a>
            </div>

            <form class="search" method="GET">
                <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="ค้นหาชื่อ/อีเมล/หัวข้อ/ข้อความ…">
                <?php if ($hasCreatedAt): ?>
                <span class="muted">ตั้งแต่วันที่:</span>
                <input type="date" name="start_date" value="<?php echo h($startDate); ?>">
                <span class="muted">ถึงวันที่:</span>
                <input type="date" name="end_date" value="<?php echo h($endDate); ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn-primary">ค้นหา</button>
                <?php if ($q !== '' || $startDate !== '' || $endDate !== ''): ?>
                    <a class="btn btn-secondary" href="./contact_messages.php">ล้าง</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top:16px;">
            <h2 style="margin-bottom:10px;">รายการ</h2>
            <div style="overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <?php if ($hasUserId): ?><th>User ID</th><?php endif; ?>
                            <th>เวลา</th>
                            <th>ผู้ส่ง</th>
                            <th>ติดต่อ</th>
                            <th>หัวข้อ</th>
                            <th>ข้อความ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) === 0): ?>
                            <tr><td colspan="6" class="muted">ไม่พบข้อมูล</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td class="mono"><?php echo (int)$r['id']; ?></td>
                                    <?php if ($hasUserId): ?>
                                        <td class="mono"><?php echo h((string)($r['user_id'] ?? '-')); ?></td>
                                    <?php endif; ?>
                                    <td class="mono"><?php echo h((string)($r['created_at'] ?? '-')); ?></td>
                                    <td>
                                        <strong><?php echo h((string)($r['name'] ?? '')); ?></strong><br>
                                        <span class="muted"><?php echo h((string)($r['email'] ?? '')); ?></span>
                                    </td>
                                    <td class="mono"><?php echo h((string)($r['phone'] ?? '-')); ?></td>
                                    <td><?php echo h((string)($r['subject'] ?? '')); ?></td>
                                    <td class="msg"><?php echo h((string)($r['message'] ?? '')); ?></td>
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

