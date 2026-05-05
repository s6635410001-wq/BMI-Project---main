// ฐานข้อมูลเมนูอาหาร
const foodDatabase = {
    breakfast: [
        { name: 'ไข่ขาวต้ม 2 ฟอง + ขนมปังโปรตีน', calories: 200, protein: 15, carbs: 20, fat: 5 },
        { name: 'โยเกิร์ตกรีก + ผลไม้ + ธัญพืช', calories: 250, protein: 20, carbs: 30, fat: 5 },
        { name: 'ข้าวโพดคั่ว + นม 1 แก้ว', calories: 200, protein: 8, carbs: 35, fat: 5 },
        { name: 'ข้าวต้มกุ้ง + ผักสด', calories: 280, protein: 18, carbs: 35, fat: 6 },
        { name: 'ชาเขียว + ขนมปังไส้ไก่', calories: 220, protein: 12, carbs: 28, fat: 6 }
    ],
    lunch: [
        { name: 'ปลาแซลมอนย่าง + ข้าว + ผักต้ม', calories: 450, protein: 35, carbs: 45, fat: 12 },
        { name: 'ไก่ต้มสมุนไพร + ข้าว + สลัด', calories: 420, protein: 40, carbs: 40, fat: 10 },
        { name: 'เนื้อวัวลวก + ข้าว + ผักลวก', calories: 480, protein: 38, carbs: 48, fat: 14 },
        { name: 'ปลาหมึกย่าง + ข้าว + ผักผัด', calories: 400, protein: 32, carbs: 42, fat: 10 },
        { name: 'ไก่ผัดขิง + ข้าว + ซุปผัก', calories: 430, protein: 36, carbs: 44, fat: 11 }
    ],
    dinner: [
        { name: 'ไก่ย่าง + ข้าว + ผักต้ม', calories: 380, protein: 32, carbs: 38, fat: 10 },
        { name: 'ปลาเบลย่าง + ข้าว + สลัด', calories: 360, protein: 30, carbs: 36, fat: 9 },
        { name: 'เนื้อวัวสเต็ก + ข้าว + ผักสด', calories: 420, protein: 35, carbs: 40, fat: 12 },
        { name: 'ปลาแซลมอน + ข้าวกล้อง + ผัก', calories: 400, protein: 33, carbs: 38, fat: 11 },
        { name: 'ไก่ต้มมะนาว + ข้าว + ผักลวก', calories: 350, protein: 30, carbs: 35, fat: 8 }
    ],
    snack: [
        { name: 'กล้วย 1 ลูก + นมถั่วเหลือง', calories: 150, protein: 8, carbs: 20, fat: 3 },
        { name: 'ถั่วอบ + น้ำเปล่า', calories: 120, protein: 6, carbs: 12, fat: 4 },
        { name: 'ไข่ต้ม 1 ฟอง + ผลไม้', calories: 130, protein: 7, carbs: 15, fat: 4 },
        { name: 'โยเกิร์ต + ธัญพืช', calories: 140, protein: 10, carbs: 16, fat: 3 },
        { name: 'ข้าวโพดคั่ว + น้ำเปล่า', calories: 100, protein: 3, carbs: 18, fat: 2 }
    ]
};

// ข้อมูลสารอาหารที่ขาด
const deficiencyData = {
    vitamins: {
        name: 'วิตามิน',
        sources: ['ผลไม้สด', 'ผักใบเขียว', 'ไข่', 'นม']
    },
    minerals: {
        name: 'แร่ธาตุ',
        sources: ['เนื้อแดง', 'ปลา', 'ถั่ว', 'ผักใบเขียว']
    },
    fiber: {
        name: 'ใยอาหาร',
        sources: ['ข้าวกล้อง', 'ผัก', 'ผลไม้', 'ถั่ว']
    },
    omega3: {
        name: 'โอเมก้า 3',
        sources: ['ปลาแซลมอน', 'ปลาทูน่า', 'เมล็ดแฟลกซ์', 'น้ำมันมะกอก']
    }
};

// ตัวแปรเก็บกราฟ
let overallChart = null;
let cachedUserProfile = null;

// ฟังก์ชันคำนวณอายุจากปี เดือน วัน
function calculateAgeFromBirthDate(year, month, day) {
    const today = new Date();
    const birthDate = new Date(year, month - 1, day);

    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();

    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }

    return age;
}

function getGenderText(gender) {
    return gender === 'male' ? 'ชาย' : 'หญิง';
}

function applyProfileMode(profile) {
    const birthRow = document.getElementById('birthFieldsRow');
    const genderGroup = document.getElementById('genderFieldGroup');
    const ageInput = document.getElementById('age');
    const notice = document.getElementById('profileNotice');

    if (!profile || !profile.has_profile) {
        if (birthRow) birthRow.style.display = '';
        if (genderGroup) genderGroup.style.display = '';
        if (notice) notice.style.display = 'none';
        if (ageInput) ageInput.value = '';
        return;
    }

    if (birthRow) birthRow.style.display = 'none';
    if (genderGroup) genderGroup.style.display = 'none';

    const age = calculateAgeFromBirthDate(profile.birth_year, profile.birth_month, profile.birth_day);
    if (ageInput) ageInput.value = age;

    if (notice) {
        notice.style.display = 'block';
        const birthText = `${profile.birth_day}/${profile.birth_month}/${profile.birth_year + 543}`;
        const genderText = getGenderText(profile.gender);
        notice.innerHTML = `
            <div class="profile-notice__icon" aria-hidden="true">i</div>
            <div class="profile-notice__content">
                <div class="profile-notice__title">ใช้ข้อมูลเดิมจากระบบ</div>
                <div class="profile-notice__text">
                    วันเกิด ${birthText} | เพศ ${genderText}
                </div>
            </div>
        `;
    }
}

function getEffectiveProfileData() {
    if (cachedUserProfile && cachedUserProfile.has_profile) {
        return {
            birthYear: Number(cachedUserProfile.birth_year),
            birthMonth: Number(cachedUserProfile.birth_month),
            birthDay: Number(cachedUserProfile.birth_day),
            gender: cachedUserProfile.gender
        };
    }

    return {
        birthYear: parseInt(document.getElementById('birthYear').value),
        birthMonth: parseInt(document.getElementById('birthMonth').value),
        birthDay: parseInt(document.getElementById('birthDay').value),
        gender: document.getElementById('gender').value
    };
}

function hydrateResultFromRecord(record) {
    if (!record) return;

    const bmi = parseFloat(record.bmi || 0).toFixed(1);
    const bmr = Math.round(Number(record.bmr || 0));
    const tdee = Math.round(Number(record.tdee || 0));
    const dailyGoal = Math.round(Number(record.daily_goal || 0));
    const bmiStatus = getBMIStatus(bmi);

    document.getElementById('bmiValue').textContent = bmi;
    document.getElementById('bmiStatus').textContent = bmiStatus.status;
    document.getElementById('bmiStatus').style.color = bmiStatus.color;
    document.getElementById('bmrValue').textContent = bmr;
    document.getElementById('tdeeValue').textContent = tdee;
    document.getElementById('dailyGoalValue').textContent = dailyGoal;
    document.getElementById('proteinValue').textContent = Math.round(Number(record.protein || 0));
    document.getElementById('carbsValue').textContent = Math.round(Number(record.carbs || 0));
    document.getElementById('fatValue').textContent = Math.round(Number(record.fat || 0));

    const goal = record.goal || 'maintain';
    const goalInfo = document.getElementById('goalInfo');
    let goalText = '';
    if (goal === 'lose') {
        goalText = `ลดน้ำหนัก: ลดลง ${Math.max(1, Math.round((tdee - dailyGoal) / 350))} กก./สัปดาห์`;
    } else if (goal === 'gain') {
        goalText = `เพิ่มน้ำหนัก: เพิ่มขึ้น ${Math.max(1, Math.round((dailyGoal - tdee) / 350))} กก./สัปดาห์`;
    } else {
        goalText = 'รักษาน้ำหนัก: คงน้ำหนักปัจจุบัน';
    }
    goalInfo.innerHTML = `<p>${goalText}</p>`;

    displayDeficiencies(parseFloat(record.bmi || 0), goal, record.activity || 'moderate');
    displayMenuRecommendations(dailyGoal, goal, {
        protein: Math.round(Number(record.protein || 0)),
        carbs: Math.round(Number(record.carbs || 0)),
        fat: Math.round(Number(record.fat || 0))
    });
}

function loadUserProfile() {
    return fetch('get_calculator_profile.php')
        .then(res => res.json())
        .then(profile => {
            cachedUserProfile = profile;
            applyProfileMode(profile);
            return profile;
        })
        .catch(() => {
            cachedUserProfile = { has_profile: false };
            applyProfileMode(cachedUserProfile);
            return cachedUserProfile;
        });
}

// ฟังก์ชันคำนวณ BMI
function calculateBMI(height, weight) {
    const heightInMeters = height / 100;
    const bmi = weight / (heightInMeters * heightInMeters);
    return bmi.toFixed(1);
}

// ฟังก์ชันหาสถานะ BMI
function getBMIStatus(bmi) {
    bmi = parseFloat(bmi);
    if (bmi < 18.5) return { status: 'น้ำหนักน้อย', color: '#3498db' };
    if (bmi < 25) return { status: 'น้ำหนักปกติ', color: '#2ecc71' };
    if (bmi < 30) return { status: 'น้ำหนักเกิน', color: '#f39c12' };
    return { status: 'อ้วน', color: '#e74c3c' };
}

// ฟังก์ชันคำนวณ BMR (Mifflin-St Jeor Equation)
function calculateBMR(age, gender, height, weight) {
    let bmr;
    if (gender === 'male') {
        bmr = (10 * weight) + (6.25 * height) - (5 * age) + 5;
    } else {
        bmr = (10 * weight) + (6.25 * height) - (5 * age) - 161;
    }
    return Math.round(bmr);
}

// ฟังก์ชันคำนวณ TDEE
function calculateTDEE(bmr, activityLevel) {
    const activityFactors = {
        sedentary: 1.2,
        light: 1.375,
        moderate: 1.55,
        active: 1.725,
        veryactive: 1.9
    };
    return Math.round(bmr * activityFactors[activityLevel]);
}

// ฟังก์ชันคำนวณเป้าหมายแคลอรี่
function calculateDailyGoal(tdee, goal) {
    switch (goal) {
        case 'lose':
            return Math.round(tdee * 0.85);
        case 'maintain':
            return tdee;
        case 'gain':
            return Math.round(tdee * 1.1);
        default:
            return tdee;
    }
}

// ฟังก์ชันคำนวณสารอาหาร
function calculateNutrients(dailyGoal) {
    return {
        protein: Math.round(dailyGoal * 0.3 / 4),
        carbs: Math.round(dailyGoal * 0.5 / 4),
        fat: Math.round(dailyGoal * 0.2 / 9)
    };
}

// ฟังก์ชันเลือกเมนูอาหารที่เหมาะสมกับเป้าหมาย
function selectMenuItems(mealType, calorieTarget, goal) {
    let meals = [...foodDatabase[mealType]];

    // จัดเรียงเมนูตามเป้าหมาย
    if (goal === 'lose') {
        // ลดน้ำหนัก: เน้นโปรตีนสูง แคลอรี่ต่ำ
        meals.sort((a, b) => (a.calories / a.protein) - (b.calories / b.protein));
    } else if (goal === 'gain') {
        // เพิ่มน้ำหนัก: เน้นแคลอรี่สูง
        meals.sort((a, b) => b.calories - a.calories);
    } else {
        // รักษาน้ำหนัก: สุ่มเพื่อความหลากหลาย
        meals.sort(() => 0.5 - Math.random());
    }

    const selected = [];
    let totalCalories = 0;

    for (let meal of meals) {
        if (totalCalories + meal.calories <= calorieTarget * 1.25) {
            selected.push(meal);
            totalCalories += meal.calories;
        }
        
        // ถ้าได้แคลอรี่เกิน 80% ของเป้าหมายแล้วให้พอ
        if (totalCalories >= calorieTarget * 0.8) {
            break;
        }

        // จำกัดจำนวนเมนูไม่ให้เยอะเกินไปใน 1 มื้อ
        if (selected.length >= 2) {
            break;
        }
    }

    // ถ้าเป้าหมายแคลอรี่น้อยเกินไปจนไม่เข้าเงื่อนไขเลย ให้เลือกเมนูที่แคลอรี่ต่ำสุด
    if (selected.length === 0) {
        meals.sort((a, b) => a.calories - b.calories);
        selected.push(meals[0]);
    }

    return selected;
}

// ฟังก์ชันบันทึกประวัติ
function saveToHistory(data) {
    const params = new URLSearchParams({
        birth_year: data.birthYear,
        birth_month: data.birthMonth,
        birth_day: data.birthDay,
        age: data.age,
        gender: data.gender,
        height: data.height,
        weight: data.weight,
        activity: data.activity,
        activity_factor: data.activityFactor,
        bmi: data.bmi,
        bmi_status: data.bmiStatus,
        bmr: data.bmr,
        tdee: data.tdee,
        daily_goal: data.dailyGoal,
        goal: data.goal,
        protein: data.recommendedProtein,
        carbs: data.recommendedCarbs,
        fat: data.recommendedFat,
        health_score: data.healthScore
    });

    fetch('save_history.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: params.toString()
    })
        .then(async (res) => {
            const text = await res.text();
            let json;
            try {
                json = text ? JSON.parse(text) : {};
            } catch (e) {
                throw new Error(`HTTP ${res.status}: ${text || 'Invalid JSON response'}`);
            }
            if (!res.ok) {
                throw new Error(json.message || `HTTP ${res.status}`);
            }
            return json;
        })
        .then(result => {
            if (result.status !== 'success') {
                throw new Error(result.message || 'ไม่ทราบสาเหตุ');
            }
            refreshHistory();
        })
        .catch((err) => {
            alert(`บันทึกข้อมูลไม่สำเร็จ: ${err.message || 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้'}`);
        });
}

// ฟังก์ชันโหลดและรีเฟรชประวัติ
function refreshHistory() {
    loadHistory().then(history => {
        const filteredHistory = filterHistoryData(history);
        displayHistoryTable(filteredHistory);
        updateOverallChart(filteredHistory);
        displayHealthSummary(filteredHistory);

        if (history.length > 0) {
            const latestRecord = history[history.length - 1];
            hydrateResultFromRecord(latestRecord);
            document.getElementById('resultsSection').style.display = 'block';
        }
    });
}

// ฟังก์ชันกรองประวัติ
function filterHistoryData(data) {
    const filterSelect = document.getElementById('historyFilter');
    const filter = filterSelect ? filterSelect.value : 'all';
    
    const customDateRange = document.getElementById('customDateRange');
    if (customDateRange) {
        customDateRange.style.display = filter === 'custom' ? 'flex' : 'none';
    }

    if (filter === 'all' || data.length === 0) return data;

    const now = new Date();
    now.setHours(0, 0, 0, 0);

    let customStart = null;
    let customEnd = null;

    if (filter === 'custom') {
        const startInput = document.getElementById('startDateFilter');
        const endInput = document.getElementById('endDateFilter');
        if (startInput && startInput.value) {
            customStart = new Date(startInput.value);
            customStart.setHours(0, 0, 0, 0);
        }
        if (endInput && endInput.value) {
            customEnd = new Date(endInput.value);
            customEnd.setHours(23, 59, 59, 999);
        }
        if (!customStart && !customEnd) return data;
    }

    return data.filter(record => {
        let day, month, year;
        if (record.date && record.date.includes('/')) {
            const [datePart] = record.date.split(' ');
            [day, month, year] = datePart.split('/');
        } else {
            // fallback if format is different
            return true;
        }

        const recordDate = new Date(year, month - 1, day);
        recordDate.setHours(0, 0, 0, 0);

        if (filter === 'custom') {
            if (customStart && recordDate < customStart) return false;
            if (customEnd && recordDate > customEnd) return false;
            return true;
        }

        const diffTime = now.getTime() - recordDate.getTime();
        const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

        if (filter === 'weekly') return diffDays <= 7;
        if (filter === 'monthly') return diffDays <= 30;
        return true;
    });
}

// ฟังก์ชันโหลดประวัติ
function loadHistory() {
    return fetch('get_history.php').then(res => res.json());
}

// ฟังก์ชันแสดงตารางประวัติ
function displayHistoryTable(history) {
    const tableBody = document.getElementById('historyTableBody');

    if (history.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="6" class="no-data">ยังไม่มีประวัติการคำนวณ</td></tr>';
        return;
    }

    const reversedHistory = [...history].reverse();
    tableBody.innerHTML = reversedHistory.map((record, index) => `
    <tr>
        <td>${record.date}</td>
        <td>${record.weight} กก.</td>
        <td>${record.bmi}</td>
        <td>${record.bmr}</td>
        <td>${record.tdee}</td>
        <td>${getGoalText(record.goal)}</td>
    </tr>
`).join('');
}

// ฟังก์ชันแปลงเป้าหมายเป็นข้อความ
function getGoalText(goal) {
    const goals = {
        'lose': 'ลดน้ำหนัก',
        'maintain': 'รักษาน้ำหนัก',
        'gain': 'เพิ่มน้ำหนัก'
    };
    return goals[goal] || goal;
}

// ฟังก์ชันคำนวณสถานะร่างกายโดยรวม (0-100)
function calculateOverallHealth(bmi, bmr, tdee) {
    let score = 50; // เริ่มต้นที่ 50

    // ปรับตามสถานะ BMI
    const bmiValue = parseFloat(bmi);
    if (bmiValue >= 18.5 && bmiValue < 25) {
        score += 20; // ปกติ = ดีที่สุด
    } else if (bmiValue >= 25 && bmiValue < 30) {
        score += 10; // เกิน
    } else if (bmiValue >= 30) {
        score += 0; // อ้วน
    } else if (bmiValue < 18.5) {
        score += 5; // น้ำหนักน้อย
    }

    // ปรับตามแนวโน้ม BMR
    if (bmr > 1500) {
        score += 15;
    } else if (bmr > 1200) {
        score += 10;
    }

    return Math.min(100, Math.max(0, score));
}

// ฟังก์ชันอัปเดตกราฟรวม
function updateOverallChart(history) {
    if (history.length === 0) {
        if (overallChart) {
            overallChart.destroy();
            overallChart = null;
        }
        return;
    }

    const dates = history.map(record => record.date.split(' ')[0]);
    const healthScores = history.map(record => {
        return calculateOverallHealth(record.bmi, record.bmr, record.tdee);
    });

    const ctx = document.getElementById('overallChart').getContext('2d');

    if (overallChart) {
        overallChart.destroy();
    }

    overallChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [{
                label: 'สถานะร่างกายโดยรวม',
                data: healthScores,
                borderColor: '#4a90e2',
                backgroundColor: 'rgba(74, 144, 226, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#4a90e2',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: { size: 14, weight: 'bold' }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        font: { size: 12 },
                        callback: function (value) {
                            return value;
                        }
                    },
                    title: {
                        display: true,
                        text: 'คะแนนสุขภาพ'
                    }
                },
                x: {
                    ticks: {
                        font: { size: 12 }
                    }
                }
            }
        }
    });
}

// ฟังก์ชันแสดงสรุปสถานะร่างกาย
function displayHealthSummary(history) {
    const summaryDiv = document.getElementById('healthSummary');

    if (history.length === 0) {
        summaryDiv.innerHTML = '<p style="text-align: center; color: #999;">ยังไม่มีข้อมูลสรุปสำหรับช่วงเวลานี้</p>';
        return;
    }

    const firstRecord = history[0];
    const lastRecord = history[history.length - 1];

    const firstBMI = parseFloat(firstRecord.bmi);
    const lastBMI = parseFloat(lastRecord.bmi);
    const bmiChange = (lastBMI - firstBMI).toFixed(1);
    const bmiStatus = bmiChange > 0 ? 'status-declining' : bmiChange < 0 ? 'status-improving' : 'status-stable';
    const bmiText = bmiChange > 0 ? 'เพิ่มขึ้น' : bmiChange < 0 ? 'ลดลง' : 'คงที่';

    const firstWeight = parseFloat(firstRecord.weight);
    const lastWeight = parseFloat(lastRecord.weight);
    const weightChange = (lastWeight - firstWeight).toFixed(1);
    const weightStatus = weightChange > 0 ? 'status-declining' : weightChange < 0 ? 'status-improving' : 'status-stable';
    const weightText = weightChange > 0 ? 'เพิ่มขึ้น' : weightChange < 0 ? 'ลดลง' : 'คงที่';

    const firstScore = calculateOverallHealth(firstRecord.bmi, firstRecord.bmr, firstRecord.tdee);
    const lastScore = calculateOverallHealth(lastRecord.bmi, lastRecord.bmr, lastRecord.tdee);
    const scoreChange = (lastScore - firstScore).toFixed(0);
    const scoreStatus = scoreChange > 0 ? 'status-improving' : scoreChange < 0 ? 'status-declining' : 'status-stable';
    const scoreText = scoreChange > 0 ? 'ดีขึ้น' : scoreChange < 0 ? 'แย่ลง' : 'คงที่';

    summaryDiv.innerHTML = `
    <h4>📊 สรุปสถานะร่างกาย</h4>
    <div class="summary-item">
        <span class="summary-label">น้ำหนัก:</span>
        <span>
            <span class="summary-value">${firstWeight} → ${lastWeight} กก.</span>
            <span class="summary-status ${weightStatus}">${weightText} ${Math.abs(weightChange).toFixed(1)} กก.</span>
        </span>
    </div>
    <div class="summary-item">
        <span class="summary-label">BMI:</span>
        <span>
            <span class="summary-value">${firstBMI} → ${lastBMI}</span>
            <span class="summary-status ${bmiStatus}">${bmiText} ${Math.abs(bmiChange).toFixed(1)}</span>
        </span>
    </div>
    <div class="summary-item">
        <span class="summary-label">สถานะร่างกายโดยรวม:</span>
        <span>
            <span class="summary-value">${firstScore} → ${lastScore}</span>
            <span class="summary-status ${scoreStatus}">${scoreText} ${Math.abs(scoreChange)} คะแนน</span>
        </span>
    </div>
    <div class="summary-item">
        <span class="summary-label">จำนวนครั้งที่คำนวณ:</span>
        <span class="summary-value">${history.length} ครั้ง</span>
    </div>
`;
}

// ฟังก์ชันหลักสำหรับคำนวณ
function calculateHealth() {
    const profileData = getEffectiveProfileData();
    const birthYear = profileData.birthYear;
    const birthMonth = profileData.birthMonth;
    const birthDay = profileData.birthDay;
    const gender = profileData.gender;
    const height = parseInt(document.getElementById('height').value);
    const weight = parseFloat(document.getElementById('weight').value);
    const activity = document.getElementById('activity').value;
    const goal = document.getElementById('goal').value;

    if (!birthYear || !birthMonth || !birthDay || !gender || !height || !weight || !activity || !goal) {
        Swal.fire({
            title: 'ใส่ข้อมูลไม่ครบถ้วน',
            text: 'กรุณากรอกข้อมูลให้ครบถ้วนก่อนคำนวณ',
            icon: 'warning',
            confirmButtonText: 'ตกลง',
            confirmButtonColor: '#ff5500'
        });
        return;
    }

    if (height < 50 || height > 250) { 
        Swal.fire({
            title: 'ข้อมูลดูเกินความจริง',
            text: 'กรุณาระบุส่วนสูงให้อยู่ระหว่าง 50 - 250 ซม.',
            icon: 'warning',
            confirmButtonText: 'แก้ไขข้อมูล',
            confirmButtonColor: '#ff5500'
        });
        return; 
    }
    
    if (weight < 20 || weight > 300) { 
        Swal.fire({
            title: 'ข้อมูลดูเกินความจริง',
            text: 'กรุณาระบุน้ำหนักให้อยู่ระหว่าง 20 - 300 กก.',
            icon: 'warning',
            confirmButtonText: 'แก้ไขข้อมูล',
            confirmButtonColor: '#ff5500'
        });
        return; 
    }

    const age = calculateAgeFromBirthDate(birthYear, birthMonth, birthDay);

    if (age < 1 || age > 150) {
        Swal.fire({
            title: 'ข้อมูลดูเกินความจริง',
            text: 'กรุณาเลือกวันเดือนปีเกิดที่ถูกต้อง (อายุควรอยู่ระหว่าง 1-150 ปี)',
            icon: 'warning',
            confirmButtonText: 'แก้ไขข้อมูล',
            confirmButtonColor: '#ff5500'
        });
        return;
    }

    const bmi = calculateBMI(height, weight);
    const bmiStatus = getBMIStatus(bmi);
    const bmr = calculateBMR(age, gender, height, weight);
    const tdee = calculateTDEE(bmr, activity);
    const dailyGoal = calculateDailyGoal(tdee, goal);
    const nutrients = calculateNutrients(dailyGoal);

    document.getElementById('age').value = age;

    // แสดงผลลัพธ์ BMI
    document.getElementById('bmiValue').textContent = bmi;
    document.getElementById('bmiStatus').textContent = bmiStatus.status;
    document.getElementById('bmiStatus').style.color = bmiStatus.color;

    // แสดงผลลัพธ์ BMR
    document.getElementById('bmrValue').textContent = bmr;

    // แสดงผลลัพธ์ TDEE
    document.getElementById('tdeeValue').textContent = tdee;

    // แสดงเป้าหมายแคลอรี่
    document.getElementById('dailyGoalValue').textContent = dailyGoal;
    const goalInfo = document.getElementById('goalInfo');
    let goalText = '';
    if (goal === 'lose') {
        goalText = `ลดน้ำหนัก: ลดลง ${Math.round((tdee - dailyGoal) / 7 * 0.5)} กก./สัปดาห์`;
    } else if (goal === 'gain') {
        goalText = `เพิ่มน้ำหนัก: เพิ่มขึ้น ${Math.round((dailyGoal - tdee) / 7 * 0.5)} กก./สัปดาห์`;
    } else {
        goalText = 'รักษาน้ำหนัก: คงน้ำหนักปัจจุบัน';
    }
    goalInfo.innerHTML = `<p>${goalText}</p>`;

    // แสดงสารอาหาร
    document.getElementById('proteinValue').textContent = nutrients.protein;
    document.getElementById('carbsValue').textContent = nutrients.carbs;
    document.getElementById('fatValue').textContent = nutrients.fat;

    // แสดงสารอาหารที่ขาด
    displayDeficiencies(bmi, goal, activity);

    // แสดงเมนูอาหาร
    displayMenuRecommendations(dailyGoal, goal, nutrients);

    // หาค่า activity factor แแและ health score
    const activityFactors = {
        sedentary: 1.2,
        light: 1.375,
        moderate: 1.55,
        active: 1.725,
        veryactive: 1.9
    };
    const activity_factor = activityFactors[activity] || 1.2;
    const health_score = calculateOverallHealth(bmi, bmr, tdee);

    // บันทึกประวัติ
    saveToHistory({
        birthYear: birthYear,
        birthMonth: birthMonth,
        birthDay: birthDay,
        age: age,
        gender: gender,
        height: height,
        weight: weight,
        activity: activity,
        activityFactor: activity_factor,
        bmi: bmi,
        bmiStatus: bmiStatus.status,
        bmr: bmr,
        tdee: tdee,
        dailyGoal: dailyGoal,
        goal: goal,
        recommendedProtein: nutrients.protein,
        recommendedCarbs: nutrients.carbs,
        recommendedFat: nutrients.fat,
        healthScore: health_score
    });

    // อัปเดตประวัติ กราฟ และสรุป
    refreshHistory();

    // แสดงส่วนผลลัพธ์
    document.getElementById('resultsSection').style.display = 'block';
    document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth' });

    // รีเซ็ตข้อมูลในฟอร์มเพื่อให้พร้อมสำหรับการคำนวณครั้งต่อไป
    document.getElementById('height').value = '';
    document.getElementById('weight').value = '';
    document.getElementById('activity').value = '';
    document.getElementById('goal').value = '';

    // แสดง Popup แนะนำเพิ่มเติม
    let popupTitle = '';
    let popupText = '';
    let popupIcon = '';

    if (bmiStatus.status === 'อ้วน') {
        popupTitle = 'คำเตือน: น้ำหนักอยู่ในเกณฑ์อ้วน';
        popupText = 'BMI ของคุณอยู่ที่ ' + bmi + ' ซึ่งมีความเสี่ยงต่อสุขภาพ ควรเริ่มลดการทานของหวาน ของทอด และเริ่มออกกำลังกายอย่างสม่ำเสมอเพื่อสุขภาพที่ดีขึ้นครับ';
        popupIcon = 'warning';
    } else if (bmiStatus.status === 'น้ำหนักเกิน') {
        popupTitle = 'คำเตือน: น้ำหนักเกินเกณฑ์มาตรฐาน';
        popupText = 'BMI ของคุณอยู่ที่ ' + bmi + ' ควรควบคุมปริมาณอาหารให้พอดี และเพิ่มการทำคาร์ดิโอ เช่น วิ่ง หรือ ปั่นจักรยาน เพื่อลดไขมันส่วนเกินครับ';
        popupIcon = 'info';
    } else if (bmiStatus.status === 'น้ำหนักปกติ') {
        popupTitle = 'ยอดเยี่ยม: น้ำหนักอยู่ในเกณฑ์ปกติ';
        popupText = 'BMI ของคุณอยู่ที่ ' + bmi + ' รักษาสมดุลการกินและการออกกำลังกายแบบนี้ต่อไป ร่างกายของคุณอยู่ในสภาวะที่ดีมากครับ!';
        popupIcon = 'success';
    } else { // น้ำหนักน้อย
        popupTitle = 'คำแนะนำ: น้ำหนักน้อยกว่าเกณฑ์';
        popupText = 'BMI ของคุณอยู่ที่ ' + bmi + ' ควรเพิ่มการทานอาหารที่มีโปรตีน แคลอรี่ที่ดี รวมถึงเวทเทรนนิ่งเพื่อเพิ่มมวลกล้ามเนื้อครับ';
        popupIcon = 'info';
    }

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: popupTitle,
            text: popupText,
            icon: popupIcon,
            confirmButtonText: 'รับทราบ',
            confirmButtonColor: '#ff5500'
        });
    } else {
        alert(popupTitle + '\n\n' + popupText);
    }
}

// ฟังก์ชันแสดงสารอาหารที่ขาด โดยวิเคราะห์จากข้อมูลส่วนบุคคล
function displayDeficiencies(bmi, goal, activity) {
    const deficiencyList = document.getElementById('deficiencyList');
    deficiencyList.innerHTML = '';

    let toShow = [];

    // วิเคราะห์ตาม BMI
    if (bmi < 18.5) {
        toShow.push({ 
            name: 'โปรตีนและแคลเซียม (เพื่อสร้างมวลกล้ามเนื้อและกระดูก)', 
            sources: ['นม', 'ไข่', 'เนื้อสัตว์ไม่ติดมัน', 'เต้าหู้', 'ปลาเล็กปลาน้อย'] 
        });
        toShow.push({ 
            name: 'ธาตุเหล็กและวิตามินบี (ช่วยสร้างเม็ดเลือดแดง)', 
            sources: ['ตับ', 'เนื้อแดง', 'ผักใบเขียวเข้ม', 'ธัญพืช'] 
        });
    } else if (bmi >= 25) {
        toShow.push({ 
            name: 'ใยอาหาร (ไฟเบอร์) (ช่วยเรื่องระบบขับถ่ายและคุมน้ำตาล)', 
            sources: ['ผักใบเขียว', 'ผลไม้หวานน้อย', 'ข้าวโอ๊ต', 'เมล็ดเจีย'] 
        });
    }

    // วิเคราะห์ตามเป้าหมาย
    if (goal === 'lose') {
        toShow.push({ 
            name: 'วิตามินรวมและเกลือแร่ (มักจะขาดเมื่อจำกัดปริมาณอาหาร)', 
            sources: ['ผลไม้ตระกูลเบอร์รี่', 'ส้ม', 'ผักหลากสี', 'ถั่วต่างๆ'] 
        });
        if (bmi < 25) {
            toShow.push({ 
                name: 'ใยอาหาร (ไฟเบอร์) (ช่วยให้อิ่มนานขึ้น)', 
                sources: ['ผักใบเขียว', 'ผลไม้หวานน้อย', 'ธัญพืชขัดสีน้อย'] 
            });
        }
    } else if (goal === 'gain') {
        toShow.push({ 
            name: 'ไขมันดี (HDL) (ให้พลังงานสูงและดีต่อหัวใจ)', 
            sources: ['ปลาแซลมอน', 'อโวคาโด', 'ถั่วอัลมอนด์', 'น้ำมันมะกอก'] 
        });
        toShow.push({ 
            name: 'คาร์โบไฮเดรตเชิงซ้อน (พลังงานยั่งยืนเพื่อเพิ่มน้ำหนัก)', 
            sources: ['ข้าวกล้อง', 'มันเทศ', 'ฟักทอง', 'ธัญพืชเต็มเมล็ด'] 
        });
    } else {
        toShow.push({ 
            name: 'วิตามินซีและอี (ต้านอนุมูลอิสระรักษาสมดุล)', 
            sources: ['ผลไม้ตระกูลส้ม', 'ฝรั่ง', 'อัลมอนด์', 'ผักโขม'] 
        });
        toShow.push({ 
            name: 'โอเมก้า 3 (บำรุงสมองและหัวใจ)', 
            sources: ['ปลาทะเล', 'เมล็ดแฟลกซ์', 'วอลนัต'] 
        });
    }

    // วิเคราะห์ตามกิจกรรม
    if (activity === 'active' || activity === 'veryactive') {
         toShow.push({ 
             name: 'เกลือแร่ (ทดแทนที่เสียไปกับเหงื่อ)', 
             sources: ['กล้วย', 'น้ำมะพร้าว', 'แตงโม', 'เกลือแร่ธรรมชาติ'] 
         });
    } else if (activity === 'sedentary') {
         toShow.push({ 
             name: 'วิตามินดี (มักจะขาดเมื่อไม่ค่อยได้ออกแดด)', 
             sources: ['ปลาแซลมอน', 'เห็ด', 'นมเสริมวิตามินดี', 'ไข่แดง'] 
         });
    }

    // กรองไม่ให้ซ้ำและแสดงผลสูงสุด 4 รายการ
    const uniqueToShow = [];
    const seenNames = new Set();
    for (const item of toShow) {
        const mainName = item.name.split(' ')[0]; 
        if (!seenNames.has(mainName) && uniqueToShow.length < 4) {
            seenNames.add(mainName);
            uniqueToShow.push(item);
        }
    }

    uniqueToShow.forEach(item => {
        const html = `
            <div class="deficiency-item" style="border-left: 4px solid var(--primary-color, #ff5500);">
                <h4>${item.name}</h4>
                <p>แหล่งอาหารที่แนะนำ:</p>
                <ul>
                    ${item.sources.map(source => `<li>${source}</li>`).join('')}
                </ul>
            </div>
        `;
        deficiencyList.innerHTML += html;
    });
}

// ฟังก์ชันแสดงเมนูอาหาร โดยคำนึงถึงเป้าหมายและสารอาหาร
function displayMenuRecommendations(dailyGoal, goal, nutrients) {
    const mealRatios = { breakfast: 0.25, lunch: 0.35, dinner: 0.30, snack: 0.10 };

    ['breakfast', 'lunch', 'dinner', 'snack'].forEach(meal => {
        const ratio = mealRatios[meal];
        const calorieTarget = Math.round(dailyGoal * ratio);
        const macrosTarget = {
            protein: Math.round(nutrients.protein * ratio),
            carbs: Math.round(nutrients.carbs * ratio),
            fat: Math.round(nutrients.fat * ratio)
        };
        
        const items = selectMenuItems(meal, calorieTarget, goal);
        displayMealItems(`${meal}Menu`, items, calorieTarget, macrosTarget);
    });
}

// ฟังก์ชันแสดงรายการอาหารในแต่ละมื้อ
function displayMealItems(elementId, items, calorieTarget, macrosTarget) {
    const container = document.getElementById(elementId);
    container.innerHTML = '';

    let totalCalories = 0;
    let totalProtein = 0;
    let totalCarbs = 0;
    let totalFat = 0;

    items.forEach(item => {
        totalCalories += item.calories;
        totalProtein += item.protein;
        totalCarbs += item.carbs;
        totalFat += item.fat;
        const html = `
            <div class="menu-item">
                <div class="menu-item-name">${item.name}</div>
                <div class="menu-item-calories">${item.calories} แคลอรี่</div>
                <div class="menu-item-nutrition">
                    โปรตีน: ${item.protein}g | คาร์บ: ${item.carbs}g | ไขมัน: ${item.fat}g
                </div>
            </div>
        `;
        container.innerHTML += html;
    });

    let advice = '';
    if (totalCalories < calorieTarget * 0.8) {
        advice = '<p style="color: #f39c12; font-size: 0.85rem; margin-top: 8px; margin-bottom: 0;">* แนะนำให้เพิ่มปริมาณอาหาร หรือทานผลไม้/ถั่วเพิ่ม เพื่อให้ได้แคลอรี่ตามเป้าหมาย</p>';
    } else if (totalCalories > calorieTarget * 1.2) {
        advice = '<p style="color: #e74c3c; font-size: 0.85rem; margin-top: 8px; margin-bottom: 0;">* แนะนำให้ลดปริมาณลงเล็กน้อย เพื่อไม่ให้แคลอรี่เกินเป้าหมาย</p>';
    }

    const summaryHtml = `
        <div style="margin-top: 1rem; padding: 1rem; background-color: #fcfcfc; border-radius: 8px; text-align: center; border: 1px solid #eaeaea;">
            <strong style="color: #333; font-size: 1.05rem;">รวมพลังงาน: ${totalCalories} / เป้าหมาย ${calorieTarget} แคลอรี่</strong><br>
            <span style="font-size: 0.9rem; color: #666; display: inline-block; margin-top: 5px;">
            (เป้าหมายมื้อนี้: โปรตีน ~${macrosTarget.protein}g | คาร์บ ~${macrosTarget.carbs}g | ไขมัน ~${macrosTarget.fat}g)
            </span>
            ${advice}
        </div>
    `;
    container.innerHTML += summaryHtml;
}

// ฟังก์ชันสร้างรายการปี
function populateYears() {
    const yearSelect = document.getElementById('birthYear');
    if (!yearSelect) {
        console.error('birthYear element not found');
        return;
    }

    const currentYear = new Date().getFullYear();

    for (let year = currentYear; year >= 1950; year--) {
        const option = document.createElement('option');
        option.value = year;
        option.textContent = year + 543;
        yearSelect.appendChild(option);
    }
}

// ฟังก์ชันสร้างรายการวัน
function populateDays() {
    const daySelect = document.getElementById('birthDay');
    daySelect.innerHTML = '<option value="">-- เลือกวัน --</option>';

    const year = parseInt(document.getElementById('birthYear').value);
    const month = parseInt(document.getElementById('birthMonth').value);

    if (!year || !month) return;

    const daysInMonth = new Date(year, month, 0).getDate();

    for (let day = 1; day <= daysInMonth; day++) {
        const option = document.createElement('option');
        option.value = day;
        option.textContent = day;
        daySelect.appendChild(option);
    }
}

// ฟังก์ชันล้างประวัติ
function clearHistory() {
    if (confirm('คุณแน่ใจหรือว่าต้องการลบประวัติทั้งหมด?')) {
        fetch('clear_history.php', { method: 'POST' })
            .then(res => res.json())
            .then(() => {
                refreshHistory();
                alert('ลบประวัติเสร็จแล้ว');
            });
    }
}

// ฟังก์ชันดาวน์โหลดข้อมูล
function exportHistory() {
    loadHistory().then(history => {
        const filteredHistory = filterHistoryData(history);
        if (filteredHistory.length === 0) {
            alert('ไม่มีข้อมูลให้ดาวน์โหลด');
            return;
        }

        let csv = 'วันที่,น้ำหนัก (กก.),BMI,BMR,TDEE,เป้าหมาย\n';
        filteredHistory.forEach(record => {
            csv += `${record.date},${record.weight},${record.bmi},${record.bmr},${record.tdee},${getGoalText(record.goal)}\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);

        link.setAttribute('href', url);
        link.setAttribute('download', 'calculator_history.csv');
        link.style.visibility = 'hidden';

        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
}

// เริ่มต้นเมื่อหน้าโหลด
document.addEventListener('DOMContentLoaded', () => {
    console.log('Calculator page loaded');

    populateYears();

    const yearSelect = document.getElementById('birthYear');
    const monthSelect = document.getElementById('birthMonth');

    if (yearSelect) {
        yearSelect.addEventListener('change', populateDays);
    }

    if (monthSelect) {
        monthSelect.addEventListener('change', populateDays);
    }

    // เพิ่ม event listener สำหรับปุ่มควบคุมประวัติ
    const clearBtn = document.getElementById('clearHistoryBtn');
    const exportBtn = document.getElementById('exportHistoryBtn');
    const filterSelect = document.getElementById('historyFilter');

    if (clearBtn) {
        clearBtn.addEventListener('click', clearHistory);
    }

    if (exportBtn) {
        exportBtn.addEventListener('click', exportHistory);
    }

    if (filterSelect) {
        filterSelect.addEventListener('change', refreshHistory);
    }

    const startDateFilter = document.getElementById('startDateFilter');
    const endDateFilter = document.getElementById('endDateFilter');

    if (startDateFilter) {
        startDateFilter.addEventListener('change', refreshHistory);
    }
    
    if (endDateFilter) {
        endDateFilter.addEventListener('change', refreshHistory);
    }

    // โหลดข้อมูลผู้ใช้ก่อน แล้วค่อยโหลดประวัติ
    loadUserProfile().then(() => {
        refreshHistory();
    });
});