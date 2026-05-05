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

if (!tableHasColumn($conn, 'audit_logs', 'actor_role')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN actor_role VARCHAR(20) NULL AFTER actor_user_id");
if (!tableHasColumn($conn, 'audit_logs', 'target_user_id')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN target_user_id INT NULL AFTER actor_role");
if (!tableHasColumn($conn, 'audit_logs', 'entity')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN entity VARCHAR(64) NULL AFTER action");
if (!tableHasColumn($conn, 'audit_logs', 'entity_id')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN entity_id INT NULL AFTER entity");
if (!tableHasColumn($conn, 'audit_logs', 'details')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN details TEXT NULL AFTER entity_id");
if (!tableHasColumn($conn, 'audit_logs', 'ip')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN ip VARCHAR(64) NULL AFTER details");
if (!tableHasColumn($conn, 'audit_logs', 'user_agent')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN user_agent VARCHAR(255) NULL AFTER ip");
if (!tableHasColumn($conn, 'audit_logs', 'created_at')) @$conn->query("ALTER TABLE audit_logs ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER user_agent");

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
$sqlError = '';
if ($stmt) {
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $stmt->close();
} else {
    $sqlError = $conn->error;
}

$adminName = h((string)($_SESSION['name'] ?? ''));
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติกิจกรรม - Admin</title>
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
        table { width: 100%; border-collapse: separate; border-spacing: 0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border: 1px solid var(--border-color); background: white; }
        th, td { padding: 14px 15px; border-bottom: 1px solid var(--border-color); text-align: left; vertical-align: middle; }
        th { color: var(--dark-accent); font-size: 0.95rem; font-weight: 800; background: #fdfaf8; border-bottom: 2px solid var(--primary-color); white-space: nowrap; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background-color: #fff9f5; }
        .filters { display: grid; grid-template-columns: repeat(12, 1fr); gap: 15px; margin-top: 20px; background: #fffaf5; padding: 20px; border-radius: 12px; border: 1px solid #ffebe0; }
        .col-3 { grid-column: span 3; }
        .col-4 { grid-column: span 4; }
        .col-12 { grid-column: span 12; }
        @media (max-width: 900px) { .col-3, .col-4 { grid-column: span 12; } }
        .filters input { width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border-color); font-family: inherit; font-size: 0.95rem; outline: none; transition: border-color 0.3s; background-color: #fff; box-sizing: border-box; }
        .filters input:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(255,85,0,0.1); }
        .filters .muted { font-weight: 700; color: var(--dark-accent); margin-bottom: 8px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; font-size: 0.95rem; font-weight: 500; }
        .details { max-width: 400px; white-space: pre-wrap; color: var(--text-light); font-size: 0.9rem; line-height: 1.5; }
        .pill-role { display: inline-block; padding: 2px 8px; border-radius: 6px; background: rgba(155, 89, 182, 0.1); color: #8e44ad; font-weight: 800; font-size: 0.8rem; margin-left: 6px; text-transform: uppercase; }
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

            <?php if (!empty($sqlError)): ?>
                <div style="background: #fdecea; color: #c0392b; padding: 15px; border-radius: 10px; margin-top: 15px; border: 1px solid #f5c6cb;">
                    <strong>พบปัญหาฐานข้อมูล:</strong> <?php echo h($sqlError); ?>
                </div>
            <?php endif; ?>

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

        <div class="card" style="margin-top:24px;">
            <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px;">
                <h2 style="margin: 0; color: var(--dark-accent); font-weight: 800; font-size: 1.8rem;">รายการข้อมูลล็อก</h2>
            </div>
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
                                            <span class="pill-role"><?php echo h((string)$r['actor_role']); ?></span>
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

