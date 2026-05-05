<?php
session_start();

// ป้องกันคนที่ไม่ใช่ admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location:../login.php');
    exit();
}

$adminName = isset($_SESSION['name']) ? (string) $_SESSION['name'] : '';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin CalDee</title>
    <link rel="stylesheet" href="../styles.css?v=<?php echo time(); ?>">
    <style>
        .admin-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .admin-card {
            background: linear-gradient(to bottom, #ffffff 0%, #fefcfb 100%);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .admin-card h1 {
            color: var(--dark-accent);
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 5px;
        }
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
            margin-top: 24px;
        }
        .admin-kpi {
            grid-column: span 4;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-top: 5px solid var(--primary-color);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .admin-kpi:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 85, 0, 0.1);
        }
        .admin-kpi .label {
            color: var(--text-light);
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .admin-kpi .value {
            font-size: 2.8rem;
            font-weight: 800;
            color: transparent;
            background: linear-gradient(135deg, var(--primary-color) 0%, #e64a00 100%);
            -webkit-background-clip: text;
            background-clip: text;
            display: inline-block;
        }
        .admin-panel {
            grid-column: span 6;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .admin-panel:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }
        .admin-panel.full {
            grid-column: span 12;
        }
        .admin-panel h3 {
            margin-bottom: 15px;
            color: var(--dark-accent);
            font-weight: 800;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .admin-panel h3::before {
            content: '📊';
            font-size: 1.4rem;
        }
        .chart-wrap {
            position: relative;
            height: 360px;
            width: 100%;
        }
        @media (max-width: 900px) {
            .admin-kpi { grid-column: span 12; }
            .admin-panel { grid-column: span 12; }
        }
        .admin-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 15px;
            margin-bottom: 25px;
        }
        .admin-actions a {
            text-decoration: none;
        }
        .admin-section {
            margin-top: 30px;
        }
        .admin-section > div > h3 {
            color: var(--dark-accent);
            font-size: 1.6rem;
            font-weight: 800;
        }
        .admin-muted {
            color: var(--text-light);
            font-size: 1rem;
        }
        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: linear-gradient(135deg, var(--dark-accent) 0%, #3a0808 100%);
            color: #fff;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-container">
                <div class="logo">
                    <img src="../img1.jpg" alt="CalDee">
                    <span>CalDee</span>
                </div>

                <ul class="nav-menu">
                    <li><a href="../index.php">หน้าหลัก</a></li>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="./manage_food.php">จัดการอาหาร</a></li>
                    <li><a href="./manage_users.php">จัดการผู้ใช้</a></li>
                    <li><a href="./bmi_records.php">BMI</a></li>
                    <li><a href="./contact_messages.php">ข้อความติดต่อ</a></li>
                    <li><a href="./activity_log.php">Activity Log</a></li>
                </ul>

            </div>
        </nav>
    </header>

    <!-- Dashboard Content -->
    <main class="admin-page">
        <div class="admin-card">
            <h1>Admin Dashboard</h1>

            <p class="admin-muted">ยินดีต้อนรับ: <?php echo htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8'); ?></p>

            <div class="admin-actions">
                <a href="../logout.php" class="btn-logout">ออกจากระบบ</a>
            </div>

            <div class="admin-section">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                    <h3 style="margin: 0;">สรุปภาพรวม</h3>
                    <form id="dateFilterForm" style="display: flex; gap: 12px; align-items: center; background: #fffaf5; padding: 12px 20px; border-radius: 12px; border: 1px solid #ffebe0;">
                        <span class="admin-muted" style="font-weight: 700; color: var(--dark-accent);">📅 ค้นหาวันที่:</span>
                        <input type="date" id="startDate" name="start_date" style="padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border-color); font-family: inherit; outline: none;">
                        <span class="admin-muted" style="font-weight: 600;">-</span>
                        <input type="date" id="endDate" name="end_date" style="padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border-color); font-family: inherit; outline: none;">
                        <button type="submit" style="background: linear-gradient(135deg, var(--primary-color) 0%, #e64a00 100%); color: white; border: none; padding: 8px 20px; border-radius: 8px; cursor: pointer; font-weight: 700; box-shadow: 0 4px 10px rgba(255,85,0,0.2); transition: all 0.2s ease;">กรองข้อมูล</button>
                        <button type="button" id="btnClearFilter" style="background: #f1f1f1; color: #555; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 700; transition: background 0.2s ease;">ล้าง</button>
                    </form>
                </div>
                <p id="dashboardStatus" class="admin-muted">กำลังโหลดข้อมูลแดชบอร์ด…</p>

                <div class="admin-grid">
                    <div class="admin-kpi">
                        <div class="label">จำนวนผู้ใช้ทั้งหมด</div>
                        <div class="value" id="kpiUsersTotal">-</div>
                    </div>
                    <div class="admin-kpi">
                        <div class="label">จำนวนการบันทึกทั้งหมด</div>
                        <div class="value" id="kpiRecordsTotal">-</div>
                    </div>
                    <div class="admin-kpi">
                        <div class="label">ผู้ใช้ที่ใช้งานใน 7 วันล่าสุด</div>
                        <div class="value" id="kpiActive7d">-</div>
                    </div>

                    <div class="admin-panel">
                        <h3>ภาพรวม BMI (ทุกการบันทึก)</h3>
                        <div class="chart-wrap"><canvas id="chartBmiCategory"></canvas></div>
                    </div>

                    <div class="admin-panel">
                        <h3>แนวโน้ม BMI เฉลี่ย (30 วัน)</h3>
                        <div class="chart-wrap"><canvas id="chartAvgBmi30d"></canvas></div>
                    </div>

                    <div class="admin-panel">
                        <h3>การเข้าใช้งานล่าสุด (นับจากการบันทึกล่าสุด)</h3>
                        <div class="chart-wrap"><canvas id="chartActivityBucket"></canvas></div>
                    </div>

                    <div class="admin-panel">
                        <h3>ทิศทางการเปลี่ยนแปลง (เทียบ 2 ครั้งล่าสุด)</h3>
                        <div class="chart-wrap"><canvas id="chartDirection"></canvas></div>
                    </div>

                    <div class="admin-panel full">
                        <h3>ช่วงอายุ x กลุ่ม BMI (จากการบันทึกล่าสุดของแต่ละคน)</h3>
                        <div class="chart-wrap"><canvas id="chartAgeGroupBmi"></canvas></div>
                        <p class="admin-muted" style="margin-top: 10px;">
                            หมายเหตุ: ถ้ายังไม่มีระบบ log การ login ระบบจะใช้ “เวลาบันทึกล่าสุด” แทนการเข้าใช้ล่าสุด
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script defer>
        const chartInstances = {};

        function setKpi(id, value) {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        }

        function buildPieChart(canvasId, labels, values, colors) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;
            if (chartInstances[canvasId]) chartInstances[canvasId].destroy();

            chartInstances[canvasId] = new Chart(canvas, {
                type: 'pie',
                data: {
                    labels,
                    datasets: [{ data: values, backgroundColor: colors }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                },
            });
        }

        function buildBarChart(canvasId, labels, values, label, color) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;
            if (chartInstances[canvasId]) chartInstances[canvasId].destroy();

            chartInstances[canvasId] = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label,
                        data: values,
                        backgroundColor: color,
                        borderRadius: 8,
                    }],
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                    },
                    plugins: { legend: { display: false } },
                },
            });
        }

        function buildLineChart(canvasId, labels, values, label, color) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;
            if (chartInstances[canvasId]) chartInstances[canvasId].destroy();

            chartInstances[canvasId] = new Chart(canvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label,
                        data: values,
                        borderColor: color,
                        backgroundColor: 'rgba(255, 85, 0, 0.12)',
                        borderWidth: 3,
                        pointRadius: 3,
                        tension: 0.25,
                        fill: true,
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        y: { beginAtZero: false },
                    },
                },
            });
        }

        function buildStackedBar(canvasId, labels, datasets) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;
            if (chartInstances[canvasId]) chartInstances[canvasId].destroy();

            chartInstances[canvasId] = new Chart(canvas, {
                type: 'bar',
                data: { labels, datasets },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        x: { stacked: true },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } },
                    },
                },
            });
        }

        async function loadDashboard() {
            const statusEl = document.getElementById('dashboardStatus');
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            let url = 'get_dashboard_summary.php';
            const params = new URLSearchParams();
            if (startDate) params.append('start_date', startDate);
            if (endDate) params.append('end_date', endDate);
            
            if (params.toString()) {
                url += '?' + params.toString();
            }

            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }

                const payload = await res.json();

                setKpi('kpiUsersTotal', (payload.kpis?.users_total ?? 0).toLocaleString());
                setKpi('kpiRecordsTotal', (payload.kpis?.records_total ?? 0).toLocaleString());
                setKpi('kpiActive7d', (payload.kpis?.active_7d_users ?? 0).toLocaleString());

                // Pie: BMI categories overall
                const pie = payload.charts?.bmi_category_overall ?? [];
                buildPieChart(
                    'chartBmiCategory',
                    pie.map((x) => x.category),
                    pie.map((x) => x.total),
                    ['#4CAF50', '#2196F3', '#FFC107', '#F44336']
                );

                // Line: avg bmi by day 30d
                const line = payload.charts?.avg_bmi_by_day_30d ?? [];
                buildLineChart(
                    'chartAvgBmi30d',
                    line.map((x) => x.date),
                    line.map((x) => x.avg_bmi),
                    'BMI เฉลี่ย',
                    '#ff5500'
                );

                // Bar: activity bucket
                const act = payload.charts?.activity_bucket ?? [];
                buildBarChart(
                    'chartActivityBucket',
                    act.map((x) => x.bucket),
                    act.map((x) => x.total),
                    'จำนวนผู้ใช้',
                    'rgba(33, 150, 243, 0.65)'
                );

                // Bar: direction overall
                const dir = payload.charts?.direction_overall ?? [];
                buildBarChart(
                    'chartDirection',
                    dir.map((x) => x.direction),
                    dir.map((x) => x.total),
                    'จำนวนผู้ใช้',
                    'rgba(76, 175, 80, 0.65)'
                );

                // Stacked bar: age group x bmi category (latest)
                const age = payload.charts?.age_group_bmi_category_latest ?? [];
                const ageGroups = [...new Set(age.map((x) => x.age_group))];
                const categories = ['ผอม', 'ปกติ', 'น้ำหนักเกิน', 'อ้วน'];
                const colorMap = {
                    'ผอม': 'rgba(33, 150, 243, 0.65)',
                    'ปกติ': 'rgba(76, 175, 80, 0.65)',
                    'น้ำหนักเกิน': 'rgba(255, 193, 7, 0.75)',
                    'อ้วน': 'rgba(244, 67, 54, 0.75)',
                };

                const datasets = categories.map((cat) => ({
                    label: cat,
                    data: ageGroups.map((g) => {
                        const found = age.find((x) => x.age_group === g && x.category === cat);
                        return found ? found.total : 0;
                    }),
                    backgroundColor: colorMap[cat] || 'rgba(153, 153, 153, 0.6)',
                    borderRadius: 6,
                }));

                buildStackedBar('chartAgeGroupBmi', ageGroups, datasets);

                statusEl.textContent = '';
            } catch (err) {
                statusEl.textContent = 'โหลดแดชบอร์ดไม่สำเร็จ (ลองรีเฟรชหน้าใหม่อีกครั้ง)';
            }
        }

        document.getElementById('dateFilterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            loadDashboard();
        });

        document.getElementById('btnClearFilter').addEventListener('click', function() {
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
            loadDashboard();
        });

        window.addEventListener('DOMContentLoaded', loadDashboard);
    </script>
</body>
</html>

