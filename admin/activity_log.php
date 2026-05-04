<?php
session_start();
require_once __DIR__ . '/../connectdb.php';
require_once __DIR__ . '/../lib/audit_log.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

auditEnsureTable($conn);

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

$actor = trim((string)($_GET['actor_user_id'] ?? ''));
$target = trim((string)($_GET['target_user_id'] ?? ''));
$action = trim((string)($_GET['action'] ?? ''));
$entity = trim((string)($_GET['entity'] ?? ''));
$startDate = trim((string)($_GET['start_date'] ?? ''));
$endDate = trim((string)($_GET['end_date'] ?? ''));

$actorId = $actor !== '' ? (int)$actor : 0;
$targetId = $target !== '' ? (int)$target : 0;

$conditions = [];
$types = '';
$params = [];

if ($actor !== '') { $conditions[] = 'actor_user_id = ?'; $types .= 'i'; $params[] = $actorId; }
if ($target !== '') { $conditions[] = 'target_user_id = ?'; $types .= 'i'; $params[] = $targetId; }
if ($action !== '') { $conditions[] = 'action LIKE ?'; $types .= 's'; $params[] = '%' . $action . '%'; }
if ($entity !== '') { $conditions[] = 'entity LIKE ?'; $types .= 's'; $params[] = '%' . $entity . '%'; }
if ($startDate !== '') { $conditions[] = 'DATE(created_at) >= ?'; $types .= 's'; $params[] = $startDate; }
if ($endDate !== '') { $conditions[] = 'DATE(created_at) <= ?'; $types .= 's'; $params[] = $endDate; }

$where = count($conditions) ? ('WHERE ' . implode(' AND ', $conditions)) : '';

$hasCreatedAt = tableHasColumn($conn, 'audit_logs', 'created_at');
$orderBy = $hasCreatedAt ? 'created_at DESC' : 'id DESC';

$sql = "SELECT id, actor_user_id, actor_role, target_user_id, action, entity, entity_id, details, ip, user_agent, created_at
        FROM audit_logs
        {$where}
        ORDER BY {$orderBy}
        LIMIT 200";

$rows = [];
$stmt = $conn->prepare($sql);
if ($stmt) {
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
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
    <title>ประวัติกิจกรรม - Admin</title>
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
        .filters { display: grid; grid-template-columns: repeat(12, 1fr); gap: 12px; margin-top: 12px; }
        .col-3 { grid-column: span 3; }
        .col-4 { grid-column: span 4; }
        .col-12 { grid-column: span 12; }
        @media (max-width: 900px) { .col-3, .col-4 { grid-column: span 12; } }
        .filters input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--border-color); }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; font-size: 0.9rem; }
        .details { max-width: 520px; white-space: pre-wrap; color: var(--text-light); }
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
                    <li><a href="./contact_messages.php">ข้อความติดต่อ</a></li>
                    <li><a href="./activity_log.php" class="active">Activity Log</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="admin-page">
        <div class="card">
            <h1 style="margin-bottom:6px;">ประวัติกิจกรรม (Audit Log)</h1>
            <p class="muted">ผู้ดูแลระบบ: <?php echo $adminName; ?> · แสดงล่าสุด 200 รายการ</p>

            <div class="actions" style="margin-top: 10px;">
                <a class="btn btn-secondary" href="dashboard.php">← กลับ Dashboard</a>
            </div>

            <form method="GET" class="filters">
                <div class="col-3">
                    <div class="muted" style="margin-bottom:6px;">Actor user_id</div>
                    <input name="actor_user_id" value="<?php echo h($actor); ?>" placeholder="เช่น 17">
                </div>
                <div class="col-3">
                    <div class="muted" style="margin-bottom:6px;">Target user_id</div>
                    <input name="target_user_id" value="<?php echo h($target); ?>" placeholder="เช่น 15">
                </div>
                <div class="col-3">
                    <div class="muted" style="margin-bottom:6px;">Action</div>
                    <input name="action" value="<?php echo h($action); ?>" placeholder="เช่น food.create / bmi.create">
                </div>
                <div class="col-3">
                    <div class="muted" style="margin-bottom:6px;">Entity</div>
                    <input name="entity" value="<?php echo h($entity); ?>" placeholder="เช่น foods / users">
                </div>
                <div class="col-3">
                    <div class="muted" style="margin-bottom:6px;">ตั้งแต่วันที่</div>
                    <input type="date" name="start_date" value="<?php echo h($startDate); ?>">
                </div>
                <div class="col-3">
                    <div class="muted" style="margin-bottom:6px;">ถึงวันที่</div>
                    <input type="date" name="end_date" value="<?php echo h($endDate); ?>">
                </div>
                <div class="col-12 actions">
                    <button class="btn btn-primary" type="submit">ค้นหา</button>
                    <a class="btn btn-secondary" href="./activity_log.php">ล้าง</a>
                </div>
            </form>
        </div>

        <div class="card" style="margin-top:16px;">
            <h2 style="margin-bottom:10px;">รายการ</h2>
            <div style="overflow:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>เวลา</th>
                            <th>Actor</th>
                            <th>Target</th>
                            <th>Action</th>
                            <th>Entity</th>
                            <th>รายละเอียด</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($rows) === 0): ?>
                            <tr><td colspan="7" class="muted">ไม่พบข้อมูล</td></tr>
                        <?php else: ?>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td class="mono"><?php echo (int)$r['id']; ?></td>
                                    <td class="mono"><?php echo h((string)($r['created_at'] ?? '-')); ?></td>
                                    <td class="mono">
                                        <?php echo h((string)($r['actor_user_id'] ?? '-')); ?>
                                        <?php if (trim((string)($r['actor_role'] ?? '')) !== ''): ?>
                                            (<?php echo h((string)$r['actor_role']); ?>)
                                        <?php endif; ?>
                                    </td>
                                    <td class="mono"><?php echo h((string)($r['target_user_id'] ?? '-')); ?></td>
                                    <td class="mono"><?php echo h((string)($r['action'] ?? '')); ?></td>
                                    <td class="mono">
                                        <?php echo h((string)($r['entity'] ?? '-')); ?>
                                        <?php if (!empty($r['entity_id'])): ?>
                                            #<?php echo (int)$r['entity_id']; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="details">
                                        <?php
                                        $detailsRaw = (string)($r['details'] ?? '');
                                        $detailsArr = json_decode($detailsRaw, true);
                                        if (is_array($detailsArr) && !empty($detailsArr)) {
                                            echo '<ul style="margin: 0; padding-left: 1.2rem; list-style-type: disc;">';
                                            foreach ($detailsArr as $k => $v) {
                                                $key = h((string)$k);
                                                $val = is_scalar($v) ? h((string)$v) : h(json_encode($v, JSON_UNESCAPED_UNICODE));
                                                echo "<li><strong>{$key}:</strong> {$val}</li>";
                                            }
                                            echo '</ul>';
                                        } else {
                                            echo h($detailsRaw);
                                        }
                                        ?>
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

