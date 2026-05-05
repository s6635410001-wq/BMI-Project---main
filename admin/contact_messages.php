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

if (!tableHasColumn($conn, 'contact_messages', 'status')) {
    @$conn->query("ALTER TABLE contact_messages ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
}

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark_replied') {
    $msg_id = (int)($_POST['msg_id'] ?? 0);
    if ($msg_id > 0) {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $msg_id);
            if ($stmt->execute()) {
                $flash = 'อัปเดตสถานะเป็น "ตอบกลับแล้ว" เรียบร้อย';
                auditLog($conn, [
                    'actor_user_id' => (int)($_SESSION['user_id'] ?? 0),
                    'actor_role' => 'admin',
                    'action' => 'contact_message.replied',
                    'entity' => 'contact_messages',
                    'entity_id' => $msg_id,
                    'details' => ['status' => 'replied']
                ]);
            }
            $stmt->close();
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'unmark_replied') {
    $msg_id = (int)($_POST['msg_id'] ?? 0);
    if ($msg_id > 0) {
        $stmt = $conn->prepare("UPDATE contact_messages SET status = 'pending' WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $msg_id);
            if ($stmt->execute()) {
                $flash = 'ยกเลิกสถานะ "ตอบกลับแล้ว" เรียบร้อย';
                auditLog($conn, [
                    'actor_user_id' => (int)($_SESSION['user_id'] ?? 0),
                    'actor_role' => 'admin',
                    'action' => 'contact_message.unreplied',
                    'entity' => 'contact_messages',
                    'entity_id' => $msg_id,
                    'details' => ['status' => 'pending']
                ]);
            }
            $stmt->close();
        }
    }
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
        .btn-success { background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); color: #fff; box-shadow: 0 4px 15px rgba(46,204,113,0.2); }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(46,204,113,0.3); }
        .btn-icon { padding: 8px 12px; font-size: 1.1rem; }
        .alert { padding: 15px 20px; border-radius: 12px; margin: 15px 0; border: 1px solid; font-weight: 600; }
        .alert-ok { background: #eafaf1; color: #1e8449; border-color: #a9dfbf; box-shadow: 0 4px 10px rgba(30,132,73,0.1); }
        .pill { display: inline-block; padding: 6px 12px; border-radius: 999px; font-weight: 800; font-size: 0.85rem; border: 1px solid; white-space: nowrap; }
        .pill-pending { background: rgba(243, 156, 18, 0.1); color: #f39c12; border-color: rgba(243, 156, 18, 0.2); }
        .pill-replied { background: rgba(46, 204, 113, 0.1); color: #2ecc71; border-color: rgba(46, 204, 113, 0.2); }
        table { width: 100%; border-collapse: separate; border-spacing: 0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border: 1px solid var(--border-color); background: white; }
        th, td { padding: 14px 15px; border-bottom: 1px solid var(--border-color); text-align: left; vertical-align: middle; }
        th { color: var(--dark-accent); font-size: 0.95rem; font-weight: 800; background: #fdfaf8; border-bottom: 2px solid var(--primary-color); white-space: nowrap; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background-color: #fff9f5; }
        .search { display:flex; gap:12px; flex-wrap:wrap; align-items:center; background: #fffaf5; padding: 16px 20px; border-radius: 12px; border: 1px solid #ffebe0; width: 100%; margin-top: 15px; }
        .search input { padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border-color); font-family: inherit; font-size: 0.95rem; outline: none; transition: border-color 0.3s; min-width: 250px; }
        .search input:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(255,85,0,0.1); }
        .msg { max-width: 400px; white-space: pre-wrap; color: var(--text-light); font-size: 0.9rem; line-height: 1.5; }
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

            <?php if ($flash !== ''): ?>
                <div class="alert alert-ok"><?php echo h($flash); ?></div>
            <?php endif; ?>

            <form class="search" method="GET">
                <span class="muted" style="font-weight: 700; color: var(--dark-accent);">🔍 ค้นหา:</span>
                <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="ชื่อ / อีเมล / หัวข้อ / ข้อความ…">
                <?php if ($hasCreatedAt): ?>
                <span class="muted" style="margin-left: 10px; font-weight: 600;">ตั้งแต่วันที่:</span>
                <input type="date" name="start_date" value="<?php echo h($startDate); ?>" style="min-width: unset;">
                <span class="muted" style="font-weight: 600;">-</span>
                <input type="date" name="end_date" value="<?php echo h($endDate); ?>" style="min-width: unset;">
                <?php endif; ?>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">ค้นหา</button>
                <?php if ($q !== '' || $startDate !== '' || $endDate !== ''): ?>
                    <a class="btn btn-secondary" href="./contact_messages.php" style="padding: 10px 20px;">ล้างตัวกรอง</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top:24px;">
            <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px;">
                <h2 style="margin: 0; color: var(--dark-accent); font-weight: 800; font-size: 1.8rem;">รายการข้อความ</h2>
            </div>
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
                            <th>สถานะ</th>
                            <th>จัดการ</th>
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
                                    <?php 
                                        $status = $r['status'] ?? 'pending'; 
                                        $isReplied = ($status === 'replied');
                                    ?>
                                    <td>
                                        <?php if ($isReplied): ?>
                                            <span class="pill pill-replied">✅ ตอบแล้ว</span>
                                        <?php else: ?>
                                            <span class="pill pill-pending">⏳ รอการตอบกลับ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!$isReplied): ?>
                                            <form method="POST" onsubmit="return confirm('ยืนยันว่าได้ตอบกลับผู้ใช้นี้แล้ว?');">
                                                <input type="hidden" name="action" value="mark_replied">
                                                <input type="hidden" name="msg_id" value="<?php echo (int)$r['id']; ?>">
                                                <button type="submit" class="btn btn-success btn-icon" title="ทำเครื่องหมายว่าตอบแล้ว">✔️</button>
                                            </form>
                                        <?php else: ?>
                                            <form method="POST" onsubmit="return confirm('ต้องการยกเลิกสถานะตอบกลับใช่หรือไม่?');">
                                                <input type="hidden" name="action" value="unmark_replied">
                                                <input type="hidden" name="msg_id" value="<?php echo (int)$r['id']; ?>">
                                                <button type="submit" class="btn btn-secondary btn-icon" title="ยกเลิกการตอบกลับ (เปลี่ยนกลับเป็นรอการตอบกลับ)">↩️</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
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

