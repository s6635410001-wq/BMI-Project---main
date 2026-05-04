<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

// Admin-only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'forbidden'], JSON_UNESCAPED_UNICODE);
    exit();
}

require_once __DIR__ . '/../connectdb.php';

function bmiCategoryCase(string $bmiExpr): string
{
    return "CASE
        WHEN {$bmiExpr} < 18.5 THEN 'ผอม'
        WHEN {$bmiExpr} BETWEEN 18.5 AND 22.9 THEN 'ปกติ'
        WHEN {$bmiExpr} BETWEEN 23 AND 24.9 THEN 'น้ำหนักเกิน'
        ELSE 'อ้วน'
    END";
}

function ageGroupCase(string $ageExpr): string
{
    return "CASE
        WHEN {$ageExpr} < 18 THEN 'ต่ำกว่า 18'
        WHEN {$ageExpr} BETWEEN 18 AND 24 THEN '18-24'
        WHEN {$ageExpr} BETWEEN 25 AND 34 THEN '25-34'
        WHEN {$ageExpr} BETWEEN 35 AND 44 THEN '35-44'
        WHEN {$ageExpr} BETWEEN 45 AND 54 THEN '45-54'
        ELSE '55+'
    END";
}

$payload = [
    'kpis' => [
        'users_total' => 0,
        'records_total' => 0,
        'active_7d_users' => 0,
    ],
    'charts' => [
        'bmi_category_overall' => [],
        'avg_bmi_by_day_30d' => [],
        'activity_bucket' => [],
        'direction_overall' => [],
        'age_group_bmi_category_latest' => [],
        'age_group_avg_latest' => [],
    ],
    'generated_at' => date('c'),
];

$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

$whereDateBase = "";
if ($startDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
    $whereDateBase .= " AND DATE({col}) >= '{$startDate}'";
}
if ($endDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
    $whereDateBase .= " AND DATE({col}) <= '{$endDate}'";
}

function getWhereDate(string $colName, string $base): string {
    return str_replace('{col}', $colName, $base);
}

// KPI: total users
$res = $conn->query("SELECT COUNT(*) AS c FROM users");
if ($res) {
    $row = $res->fetch_assoc();
    $payload['kpis']['users_total'] = (int)($row['c'] ?? 0);
}

// KPI: total records
$res = $conn->query("SELECT COUNT(*) AS c FROM bmi_records WHERE 1=1 " . getWhereDate('calculated_at', $whereDateBase));
if ($res) {
    $row = $res->fetch_assoc();
    $payload['kpis']['records_total'] = (int)($row['c'] ?? 0);
}

// KPI: active users last 7 days (based on latest calculated_at)
$sql7d = "
    SELECT COUNT(DISTINCT r.user_id) AS c
    FROM bmi_records r
    WHERE r.calculated_at >= (NOW() - INTERVAL 7 DAY)
    " . getWhereDate('r.calculated_at', $whereDateBase) . "
";
$stmt = $conn->prepare($sql7d);
if ($stmt && $stmt->execute()) {
    $row = $stmt->get_result()->fetch_assoc();
    $payload['kpis']['active_7d_users'] = (int)($row['c'] ?? 0);
}
if ($stmt) {
    $stmt->close();
}

// Chart: BMI category overall (all records)
$categoryCase = bmiCategoryCase('bmi');
$sql = "
    SELECT {$categoryCase} AS category, COUNT(*) AS total
    FROM bmi_records
    WHERE 1=1 " . getWhereDate('calculated_at', $whereDateBase) . "
    GROUP BY category
    ORDER BY total DESC
";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $payload['charts']['bmi_category_overall'][] = [
            'category' => $row['category'],
            'total' => (int)$row['total'],
        ];
    }
}

// Chart: Avg BMI by day (last 30 days)
$whereAvgBmi = empty($whereDateBase) ? " AND calculated_at >= (CURDATE() - INTERVAL 30 DAY)" : getWhereDate('calculated_at', $whereDateBase);
$sql = "
    SELECT DATE(calculated_at) AS d, AVG(bmi) AS avg_bmi
    FROM bmi_records
    WHERE 1=1 {$whereAvgBmi}
    GROUP BY DATE(calculated_at)
    ORDER BY d ASC
";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $payload['charts']['avg_bmi_by_day_30d'][] = [
            'date' => $row['d'],
            'avg_bmi' => (float)$row['avg_bmi'],
        ];
    }
}

// Chart: Activity bucket (last calculated_at per user)
// Buckets: วันนี้, 1-7 วัน, 8-30 วัน, มากกว่า 30 วัน, ยังไม่เคย
$sql = "
    SELECT
        SUM(CASE WHEN t.last_at IS NULL THEN 1 ELSE 0 END) AS never,
        SUM(CASE WHEN t.last_at IS NOT NULL AND DATEDIFF(NOW(), t.last_at) = 0 THEN 1 ELSE 0 END) AS today,
        SUM(CASE WHEN t.last_at IS NOT NULL AND DATEDIFF(NOW(), t.last_at) BETWEEN 1 AND 7 THEN 1 ELSE 0 END) AS d1_7,
        SUM(CASE WHEN t.last_at IS NOT NULL AND DATEDIFF(NOW(), t.last_at) BETWEEN 8 AND 30 THEN 1 ELSE 0 END) AS d8_30,
        SUM(CASE WHEN t.last_at IS NOT NULL AND DATEDIFF(NOW(), t.last_at) > 30 THEN 1 ELSE 0 END) AS over_30
    FROM (
        SELECT u.id AS user_id, MAX(r.calculated_at) AS last_at
        FROM users u
        LEFT JOIN bmi_records r ON r.user_id = u.id " . getWhereDate('r.calculated_at', $whereDateBase) . "
        GROUP BY u.id
    ) t
";
$res = $conn->query($sql);
if ($res) {
    $row = $res->fetch_assoc() ?: [];
    $payload['charts']['activity_bucket'] = [
        ['bucket' => 'วันนี้', 'total' => (int)($row['today'] ?? 0)],
        ['bucket' => '1-7 วัน', 'total' => (int)($row['d1_7'] ?? 0)],
        ['bucket' => '8-30 วัน', 'total' => (int)($row['d8_30'] ?? 0)],
        ['bucket' => '>30 วัน', 'total' => (int)($row['over_30'] ?? 0)],
        ['bucket' => 'ยังไม่เคย', 'total' => (int)($row['never'] ?? 0)],
    ];
}

// Chart: Direction overall (compare last 2 records per user, using weight_kg)
// threshold: 0.1 kg
$sql = "
    SELECT
        SUM(CASE WHEN x.prev_weight IS NULL THEN 1 ELSE 0 END) AS no_prev,
        SUM(CASE WHEN x.prev_weight IS NOT NULL AND (x.last_weight - x.prev_weight) > 0.1 THEN 1 ELSE 0 END) AS up,
        SUM(CASE WHEN x.prev_weight IS NOT NULL AND (x.last_weight - x.prev_weight) < -0.1 THEN 1 ELSE 0 END) AS down,
        SUM(CASE WHEN x.prev_weight IS NOT NULL AND ABS(x.last_weight - x.prev_weight) <= 0.1 THEN 1 ELSE 0 END) AS flat
    FROM (
        SELECT
            u.id AS user_id,
            lr.weight_kg AS last_weight,
            pr.weight_kg AS prev_weight
        FROM users u
        LEFT JOIN bmi_records lr
            ON lr.user_id = u.id
            AND lr.calculated_at = (
                SELECT MAX(r1.calculated_at)
                FROM bmi_records r1
                WHERE r1.user_id = u.id " . getWhereDate('r1.calculated_at', $whereDateBase) . "
            )
        LEFT JOIN bmi_records pr
            ON pr.user_id = u.id
            AND pr.calculated_at = (
                SELECT MAX(r2.calculated_at)
                FROM bmi_records r2
                WHERE r2.user_id = u.id
                  AND lr.calculated_at IS NOT NULL
                  AND r2.calculated_at < lr.calculated_at " . getWhereDate('r2.calculated_at', $whereDateBase) . "
            )
    ) x
";
$res = $conn->query($sql);
if ($res) {
    $row = $res->fetch_assoc() ?: [];
    $payload['charts']['direction_overall'] = [
        ['direction' => 'น้ำหนักเพิ่ม', 'total' => (int)($row['up'] ?? 0)],
        ['direction' => 'น้ำหนักลด', 'total' => (int)($row['down'] ?? 0)],
        ['direction' => 'คงที่', 'total' => (int)($row['flat'] ?? 0)],
        ['direction' => 'ข้อมูลไม่พอ', 'total' => (int)($row['no_prev'] ?? 0)],
    ];
}

// Chart: Age group x BMI category (latest record per user)
$ageGroup = ageGroupCase('t.age');
$latestCategoryCase = bmiCategoryCase('t.bmi');
$sql = "
    SELECT
        {$ageGroup} AS age_group,
        {$latestCategoryCase} AS category,
        COUNT(*) AS total
    FROM (
        SELECT u.id AS user_id, r.age, r.height_cm, r.weight_kg, r.bmi
        FROM users u
        JOIN bmi_records r
          ON r.user_id = u.id
         AND r.calculated_at = (
            SELECT MAX(r1.calculated_at)
            FROM bmi_records r1
            WHERE r1.user_id = u.id " . getWhereDate('r1.calculated_at', $whereDateBase) . "
         )
    ) t
    GROUP BY age_group, category
    ORDER BY age_group ASC
";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $payload['charts']['age_group_bmi_category_latest'][] = [
            'age_group' => $row['age_group'],
            'category' => $row['category'],
            'total' => (int)$row['total'],
        ];
    }
}

// Chart: Age group averages (latest record per user)
$sql = "
    SELECT
        {$ageGroup} AS age_group,
        AVG(t.height_cm) AS avg_height_cm,
        AVG(t.weight_kg) AS avg_weight_kg,
        AVG(t.bmi) AS avg_bmi,
        COUNT(*) AS total_users
    FROM (
        SELECT u.id AS user_id, r.age, r.height_cm, r.weight_kg, r.bmi
        FROM users u
        JOIN bmi_records r
          ON r.user_id = u.id
         AND r.calculated_at = (
            SELECT MAX(r1.calculated_at)
            FROM bmi_records r1
            WHERE r1.user_id = u.id " . getWhereDate('r1.calculated_at', $whereDateBase) . "
         )
    ) t
    GROUP BY age_group
    ORDER BY age_group ASC
";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $payload['charts']['age_group_avg_latest'][] = [
            'age_group' => $row['age_group'],
            'avg_height_cm' => (float)$row['avg_height_cm'],
            'avg_weight_kg' => (float)$row['avg_weight_kg'],
            'avg_bmi' => (float)$row['avg_bmi'],
            'total_users' => (int)$row['total_users'],
        ];
    }
}

echo json_encode($payload, JSON_UNESCAPED_UNICODE);

