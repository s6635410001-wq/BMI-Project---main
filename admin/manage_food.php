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

function foodsHasColumn(mysqli $conn, string $column): bool
{
    $safeCol = $conn->real_escape_string($column);
    $res = $conn->query("SHOW COLUMNS FROM foods LIKE '{$safeCol}'");
    if (!$res) return false;
    return $res->num_rows > 0;
}

// รองรับทั้งระบบเก่า/ใหม่ (ถ้าตารางยังไม่อัปเดต จะซ่อนช่องที่ไม่มี)
$hasServing = foodsHasColumn($conn, 'serving_size');
$hasFiber = foodsHasColumn($conn, 'fiber');
$hasNotes = foodsHasColumn($conn, 'notes');
$hasCategory = foodsHasColumn($conn, 'category');
$hasMacros = foodsHasColumn($conn, 'protein') && foodsHasColumn($conn, 'carbs') && foodsHasColumn($conn, 'fat');
$hasUserId = foodsHasColumn($conn, 'user_id');

$errors = [];
$flash = '';

function postFloat(?string $v): ?float
{
    if ($v === null) return null;
    $v = trim($v);
    if ($v === '') return null;
    if (!is_numeric($v)) return null;
    return (float)$v;
}

function postString(?string $v): ?string
{
    if ($v === null) return null;
    $v = trim($v);
    return $v === '' ? null : $v;
}

function h(?string $v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$action = $_POST['action'] ?? '';

// DELETE (POST only)
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM foods WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $flash = 'ลบรายการอาหารเรียบร้อยแล้ว';
                auditLog($conn, [
                    'actor_user_id' => (int)($_SESSION['user_id'] ?? 0),
                    'actor_role' => 'admin',
                    'action' => 'food.delete',
                    'entity' => 'foods',
                    'entity_id' => $id,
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

// ADD / UPDATE
if ($action === 'save') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim((string)($_POST['name'] ?? ''));
    $calories = postFloat($_POST['calories'] ?? null);

    $servingSize = $hasServing ? postFloat($_POST['serving_size'] ?? null) : null;
    $protein = $hasMacros ? postFloat($_POST['protein'] ?? null) : null;
    $carbs = $hasMacros ? postFloat($_POST['carbs'] ?? null) : null;
    $fat = $hasMacros ? postFloat($_POST['fat'] ?? null) : null;
    $fiber = $hasFiber ? postFloat($_POST['fiber'] ?? null) : null;
    $notes = $hasNotes ? postString($_POST['notes'] ?? null) : null;
    $category = $hasCategory ? (string)($_POST['category'] ?? '') : '';

    if ($name === '') $errors[] = 'กรุณากรอกชื่ออาหาร';
    if ($calories === null || $calories < 0) $errors[] = 'กรุณากรอกแคลอรี่ให้ถูกต้อง';
    if ($hasServing && ($servingSize === null || $servingSize <= 0)) $errors[] = 'กรุณากรอกปริมาณ (กรัม) ให้ถูกต้อง';
    if ($hasCategory && trim($category) === '') $errors[] = 'กรุณาเลือกหมวดหมู่';

    if (count($errors) === 0) {
        if ($id > 0) {
            // UPDATE
            $fields = [];
            $types = '';
            $params = [];

            $fields[] = 'name = ?'; $types .= 's'; $params[] = $name;
            if ($hasServing) { $fields[] = 'serving_size = ?'; $types .= 'd'; $params[] = (float)$servingSize; }
            $fields[] = 'calories = ?'; $types .= 'd'; $params[] = (float)$calories;
            if ($hasMacros) {
                $fields[] = 'protein = ?'; $types .= 'd'; $params[] = (float)($protein ?? 0);
                $fields[] = 'carbs = ?'; $types .= 'd'; $params[] = (float)($carbs ?? 0);
                $fields[] = 'fat = ?'; $types .= 'd'; $params[] = (float)($fat ?? 0);
            }
            if ($hasFiber) { $fields[] = 'fiber = ?'; $types .= 'd'; $params[] = (float)($fiber ?? 0); }
            if ($hasNotes) { $fields[] = 'notes = ?'; $types .= 's'; $params[] = (string)($notes ?? ''); }
            if ($hasCategory) { $fields[] = 'category = ?'; $types .= 's'; $params[] = trim($category); }

            $sql = "UPDATE foods SET " . implode(', ', $fields) . " WHERE id = ?";
            $types .= 'i';
            $params[] = $id;

            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $errors[] = 'อัปเดตไม่สำเร็จ: ' . $conn->error;
            } else {
                $stmt->bind_param($types, ...$params);
                if ($stmt->execute()) {
                    $flash = 'อัปเดตอาหารเรียบร้อยแล้ว';
                    auditLog($conn, [
                        'actor_user_id' => (int)($_SESSION['user_id'] ?? 0),
                        'actor_role' => 'admin',
                        'action' => 'food.update',
                        'entity' => 'foods',
                        'entity_id' => $id,
                        'details' => ['name' => $name],
                    ]);
                } else {
                    $errors[] = 'อัปเดตไม่สำเร็จ: ' . $stmt->error;
                }
                $stmt->close();
            }
        } else {
            // INSERT
            $cols = ['name', 'calories'];
            $place = ['?', '?'];
            $types = 'sd';
            $params = [$name, (float)$calories];

            if ($hasUserId) { $cols[] = 'user_id'; $place[] = 'NULL'; }

            if ($hasServing) { $cols[] = 'serving_size'; $place[] = '?'; $types .= 'd'; $params[] = (float)$servingSize; }
            if ($hasMacros) {
                $cols[] = 'protein'; $place[] = '?'; $types .= 'd'; $params[] = (float)($protein ?? 0);
                $cols[] = 'carbs'; $place[] = '?'; $types .= 'd'; $params[] = (float)($carbs ?? 0);
                $cols[] = 'fat'; $place[] = '?'; $types .= 'd'; $params[] = (float)($fat ?? 0);
            }
            if ($hasFiber) { $cols[] = 'fiber'; $place[] = '?'; $types .= 'd'; $params[] = (float)($fiber ?? 0); }
            if ($hasNotes) { $cols[] = 'notes'; $place[] = '?'; $types .= 's'; $params[] = (string)($notes ?? ''); }
            if ($hasCategory) { $cols[] = 'category'; $place[] = '?'; $types .= 's'; $params[] = trim($category); }

            $sql = "INSERT INTO foods (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $place) . ")";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $errors[] = 'เพิ่มอาหารไม่สำเร็จ: ' . $conn->error;
            } else {
                $stmt->bind_param($types, ...$params);
                if ($stmt->execute()) {
                    $flash = 'เพิ่มอาหารเรียบร้อยแล้ว';
                    $newId = (int)$conn->insert_id;
                    auditLog($conn, [
                        'actor_user_id' => (int)($_SESSION['user_id'] ?? 0),
                        'actor_role' => 'admin',
                        'action' => 'food.create',
                        'entity' => 'foods',
                        'entity_id' => $newId,
                        'details' => ['name' => $name],
                    ]);
                } else {
                    $errors[] = 'เพิ่มอาหารไม่สำเร็จ: ' . $stmt->error;
                }
                $stmt->close();
            }
        }
    }
}

// EDIT mode
$editId = (int)($_GET['edit'] ?? 0);
$editRow = null;
if ($editId > 0) {
    $stmt = $conn->prepare("SELECT * FROM foods WHERE id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $editId);
        $stmt->execute();
        $editRow = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    }
}

// SEARCH & LIST
$q = trim((string)($_GET['q'] ?? ''));
$like = '%' . $q . '%';
$startDate = trim((string)($_GET['start_date'] ?? ''));
$endDate = trim((string)($_GET['end_date'] ?? ''));

$sql = "SELECT * FROM foods WHERE (? = '' OR name LIKE ? OR category LIKE ?)";
$types = "sss";
$params = [$q, $like, $like];

if ($startDate !== '') {
    $sql .= " AND DATE(created_at) >= ? ";
    $types .= "s";
    $params[] = $startDate;
}
if ($endDate !== '') {
    $sql .= " AND DATE(created_at) <= ? ";
    $types .= "s";
    $params[] = $endDate;
}

$sql .= " ORDER BY id DESC";
$stmtList = $conn->prepare($sql);
if ($stmtList) {
    $stmtList->bind_param($types, ...$params);
    $stmtList->execute();
    $result = $stmtList->get_result();
} else {
    $result = false;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการอาหาร - Admin</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .admin-page { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .card { background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 18px; }
        .row { display: grid; grid-template-columns: 350px 1fr; gap: 20px; align-items: start; }
        @media (max-width: 900px) { .row { grid-template-columns: 1fr; } }
        .muted { color: var(--text-light); font-size: 0.95rem; }
        .alert { padding: 12px 14px; border-radius: 10px; margin: 12px 0; border: 1px solid; }
        .alert-ok { background: #eafaf1; color: #1e8449; border-color: #a9dfbf; }
        .alert-err { background: #fdecea; color: #c0392b; border-color: #f5c6cb; }
        .form-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 12px; }
        .col-12 { grid-column: span 12; }
        .col-6 { grid-column: span 6; }
        .col-4 { grid-column: span 4; }
        .col-3 { grid-column: span 3; }
        @media (max-width: 900px) {
            .col-6, .col-4, .col-3 { grid-column: span 12; }
        }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            font-family: inherit;
        }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .btn { display: inline-block; border: 0; cursor: pointer; border-radius: 10px; padding: 10px 14px; font-weight: 700; text-decoration: none; }
        .btn-primary { background: var(--primary-color); color: #fff; }
        .btn-secondary { background: #eee; color: #222; }
        .btn-danger { background: #F44336; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 10px; border-bottom: 1px solid var(--border-color); text-align: left; vertical-align: top; }
        th { color: var(--text-light); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.3px; background: #fafafa; }
        .pill { display: inline-block; padding: 4px 10px; border-radius: 999px; background: rgba(255,85,0,0.08); color: #b23b00; font-weight: 700; font-size: 0.85rem; }
        .notes { max-width: 520px; white-space: pre-wrap; color: var(--text-light); }
        .search { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
        .search input { padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border-color); font-family: inherit; }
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
                    <li><a href="./manage_food.php" class="active">จัดการอาหาร</a></li>
                    <li><a href="./manage_users.php">จัดการผู้ใช้</a></li>
                    <li><a href="./bmi_records.php">BMI</a></li>
                    <li><a href="./contact_messages.php">ข้อความติดต่อ</a></li>
                    <li><a href="./activity_log.php">Activity Log</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="admin-page">
        <div class="card">
            <h1 style="margin-bottom:6px;">จัดการอาหาร</h1>
            <p class="muted">ผู้ดูแลระบบ: <?php echo $adminName; ?></p>

            <div class="actions" style="margin-top: 10px;">
                <a class="btn btn-secondary" href="dashboard.php">← กลับ Dashboard</a>
                <?php if ($editId > 0): ?>
                    <a class="btn btn-secondary" href="./manage_food.php">ยกเลิกแก้ไข</a>
                <?php endif; ?>
            </div>

            <?php if ($flash !== ''): ?>
                <div class="alert alert-ok"><?php echo h($flash); ?></div>
            <?php endif; ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-err">
                    <div style="font-weight:800; margin-bottom: 6px;">ทำรายการไม่สำเร็จ</div>
                    <ul style="margin-left: 18px;">
                        <?php foreach ($errors as $e): ?>
                            <li><?php echo h($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <div class="row" style="margin-top: 16px;">
            <div class="card">
                <h2 style="margin-bottom:10px;"><?php echo $editId > 0 ? 'แก้ไขอาหาร' : 'เพิ่มอาหารใหม่'; ?></h2>

                <form method="POST">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?php echo (int)($editRow['id'] ?? 0); ?>">

                    <div class="form-grid">
                        <div class="form-group col-12">
                            <label for="name">ชื่ออาหาร *</label>
                            <input id="name" name="name" type="text" required value="<?php echo h($editRow['name'] ?? ''); ?>" placeholder="เช่น น้ำตกหมู">
                        </div>

                        <?php if ($hasServing): ?>
                        <div class="form-group col-6">
                            <label for="serving_size">ปริมาณ (g) *</label>
                            <input id="serving_size" name="serving_size" type="number" step="0.01" min="0.01" required value="<?php echo h($editRow['serving_size'] ?? ''); ?>" placeholder="100">
                        </div>
                        <?php endif; ?>

                        <div class="form-group <?php echo $hasServing ? 'col-6' : 'col-12'; ?>">
                            <label for="calories">แคลอรี่ (kcal) *</label>
                            <input id="calories" name="calories" type="number" step="0.01" min="0" required value="<?php echo h($editRow['calories'] ?? ''); ?>" placeholder="200">
                        </div>

                        <?php if ($hasCategory): ?>
                        <div class="form-group col-12">
                            <label for="category">หมวดหมู่ *</label>
                            <?php $cat = (string)($editRow['category'] ?? ''); ?>
                            <select id="category" name="category" required>
                                <option value="">-- เลือกหมวดหมู่ --</option>
                                <option value="breakfast" <?php echo $cat === 'breakfast' ? 'selected' : ''; ?>>อาหารเช้า</option>
                                <option value="lunch" <?php echo $cat === 'lunch' ? 'selected' : ''; ?>>อาหารกลางวัน</option>
                                <option value="dinner" <?php echo $cat === 'dinner' ? 'selected' : ''; ?>>อาหารเย็น</option>
                                <option value="snack" <?php echo $cat === 'snack' ? 'selected' : ''; ?>>อาหารว่าง</option>
                            </select>
                        </div>
                        <?php endif; ?>

                        <?php if ($hasMacros): ?>
                        <div class="form-group col-4">
                            <label for="protein">โปรตีน (g)</label>
                            <input id="protein" name="protein" type="number" step="0.01" min="0" value="<?php echo h($editRow['protein'] ?? ''); ?>" placeholder="0">
                        </div>
                        <div class="form-group col-4">
                            <label for="carbs">คาร์บ (g)</label>
                            <input id="carbs" name="carbs" type="number" step="0.01" min="0" value="<?php echo h($editRow['carbs'] ?? ''); ?>" placeholder="0">
                        </div>
                        <div class="form-group col-4">
                            <label for="fat">ไขมัน (g)</label>
                            <input id="fat" name="fat" type="number" step="0.01" min="0" value="<?php echo h($editRow['fat'] ?? ''); ?>" placeholder="0">
                        </div>
                        <?php endif; ?>

                        <?php if ($hasFiber): ?>
                        <div class="form-group col-12">
                            <label for="fiber">ใยอาหาร (g)</label>
                            <input id="fiber" name="fiber" type="number" step="0.01" min="0" value="<?php echo h($editRow['fiber'] ?? ''); ?>" placeholder="0">
                        </div>
                        <?php endif; ?>

                        <?php if ($hasNotes): ?>
                        <div class="form-group col-12">
                            <label for="notes">หมายเหตุ</label>
                            <textarea id="notes" name="notes" rows="2" placeholder="เช่น แหล่งโปรตีน/วิธีปรุง"><?php echo h($editRow['notes'] ?? ''); ?></textarea>
                        </div>
                        <?php endif; ?>

                        <div class="col-12 actions" style="margin-top: 4px;">
                            <button type="submit" class="btn btn-primary"><?php echo $editId > 0 ? 'บันทึกการแก้ไข' : 'เพิ่มอาหาร'; ?></button>
                            <?php if ($editId > 0): ?>
                                <a class="btn btn-secondary" href="./manage_food.php">ยกเลิก</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 16px;">
                    <h2 style="margin: 0;">รายการอาหาร</h2>
                    <form class="search" method="GET">
                        <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="ค้นหาชื่อ/หมวดหมู่…">
                        <span class="muted">ตั้งแต่วันที่:</span>
                        <input type="date" name="start_date" value="<?php echo h($startDate); ?>">
                        <span class="muted">ถึงวันที่:</span>
                        <input type="date" name="end_date" value="<?php echo h($endDate); ?>">
                        <button type="submit" class="btn btn-primary" style="padding: 8px 14px;">ค้นหา</button>
                        <?php if ($q !== '' || $startDate !== '' || $endDate !== ''): ?>
                            <a class="btn btn-secondary" href="./manage_food.php" style="padding: 8px 14px;">ล้าง</a>
                        <?php endif; ?>
                    </form>
                </div>
                <div style="overflow:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <?php if ($hasUserId): ?><th>User ID</th><?php endif; ?>
                                <th>ชื่ออาหาร</th>
                                <?php if ($hasServing): ?><th>ปริมาณ (g)</th><?php endif; ?>
                                <th>kcal</th>
                                <?php if ($hasMacros): ?>
                                    <th>โปรตีน</th>
                                    <th>คาร์บ</th>
                                    <th>ไขมัน</th>
                                <?php endif; ?>
                                <?php if ($hasFiber): ?><th>ใยอาหาร</th><?php endif; ?>
                                <?php if ($hasCategory): ?><th>หมวด</th><?php endif; ?>
                                <?php if ($hasNotes): ?><th>หมายเหตุ</th><?php endif; ?>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo (int)$row['id']; ?></td>
                                        <?php if ($hasUserId): ?><td><?php echo h((string)($row['user_id'] ?? '-')); ?></td><?php endif; ?>
                                        <td><strong><?php echo h($row['name'] ?? ''); ?></strong></td>
                                        <?php if ($hasServing): ?><td><?php echo h($row['serving_size'] ?? ''); ?></td><?php endif; ?>
                                        <td><?php echo h($row['calories'] ?? ''); ?></td>
                                        <?php if ($hasMacros): ?>
                                            <td><?php echo h($row['protein'] ?? ''); ?></td>
                                            <td><?php echo h($row['carbs'] ?? ''); ?></td>
                                            <td><?php echo h($row['fat'] ?? ''); ?></td>
                                        <?php endif; ?>
                                        <?php if ($hasFiber): ?><td><?php echo h($row['fiber'] ?? ''); ?></td><?php endif; ?>
                                        <?php if ($hasCategory): ?>
                                            <td>
                                                <?php if (trim((string)($row['category'] ?? '')) !== ''): ?>
                                                    <span class="pill"><?php echo h($row['category']); ?></span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                        <?php if ($hasNotes): ?><td class="notes"><?php echo h($row['notes'] ?? ''); ?></td><?php endif; ?>
                                        <td>
                                            <div class="actions">
                                                <a class="btn btn-secondary" href="./manage_food.php?edit=<?php echo (int)$row['id']; ?>">แก้ไข</a>
                                                <form method="POST" onsubmit="return confirm('ลบรายการนี้จริงไหม?');" style="display:inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                                    <button type="submit" class="btn btn-danger">ลบ</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="20" class="muted">ยังไม่มีข้อมูลอาหารในระบบ</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <p class="muted" style="margin-top:10px;">
                    ถ้าตารางของคุณยังมีแค่ (ชื่ออาหาร/แคลอรี่) ให้รันไฟล์ <code>alter_foods_add_serving_fiber_notes.sql</code> และเพิ่มคอลัมน์ macro (protein/carbs/fat) ให้ครบตามที่ต้องการ
                </p>
            </div>
        </div>
    </main>
</body>
</html>