// ตัวแปรสำหรับเก็บอาหาร
let foodItems = [];

function setFormMode(isEdit, editId = '') {
    const form = document.getElementById('createFoodForm');
    const submitBtn = document.getElementById('submitFoodBtn');
    const cancelEditBtn = document.getElementById('cancelEditBtn');

    if (!form) return;

    if (isEdit) {
        form.dataset.mode = 'edit';
        form.dataset.editId = String(editId);
        if (submitBtn) submitBtn.textContent = 'อัปเดตอาหาร';
        if (cancelEditBtn) cancelEditBtn.style.display = 'inline-block';
    } else {
        form.dataset.mode = 'add';
        delete form.dataset.editId;
        if (submitBtn) submitBtn.textContent = 'บันทึกอาหาร';
        if (cancelEditBtn) cancelEditBtn.style.display = 'none';
    }
}

// โหลดข้อมูลจาก mysql
function loadFoodItems() {
    return fetch(`get_food.php?_=${Date.now()}`, { cache: 'no-store' })
    .then(Response => Response.json())
    .then(data => {
        foodItems = data;
        displayFoodList();
        updateDailySummary();
    })
    .catch(error => {
        console.error('เกิดข้อผิดพลาดในการโหลดข้อมูลอาหาร:', error);
    });
}

function parseApiResponse(response) {
    return response.text().then(text => {
        try {
            return JSON.parse(text);
        } catch (error) {
            return {
                success: text.trim() === 'success',
                message: text.trim() || 'unexpected response'
            };
        }
    });
}


// ฟังก์ชันเพิ่มอาหารใหม่
function addFoodItem(event) {
    console.log("CLICK SAVE");
    if (event) event.preventDefault();

    const form = document.getElementById('createFoodForm');
    const editId = form.dataset.editId;
    const isEditMode = form.dataset.mode === 'edit' && !!editId;

    const foodName = document.getElementById('foodName').value;
    const servingSize = parseFloat(document.getElementById('servingSize').value) || 0;
    const calories = parseFloat(document.getElementById('calories').value) || 0;
    const protein = parseFloat(document.getElementById('protein').value) || 0;
    const carbs = parseFloat(document.getElementById('carbs').value) || 0;
    const fat = parseFloat(document.getElementById('fat').value) || 0;
    const fiberRaw = document.getElementById('fiber').value;
    const fiber = fiberRaw === '' ? null : (parseFloat(fiberRaw) || 0);
    const category = document.getElementById('category').value;
    const mealDate = document.getElementById('mealDate').value;
    const notesRaw = document.getElementById('notes').value;
    const notes = notesRaw.trim() === '' ? null : notesRaw.trim();

    const showWarning = (msg) => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'ข้อมูลไม่ถูกต้อง',
                text: msg,
                icon: 'warning',
                confirmButtonText: 'ตกลง',
                confirmButtonColor: '#ff5500'
            });
        } else {
            alert(msg);
        }
    };

    const servingSizeRaw = document.getElementById('servingSize').value;
    const caloriesRaw = document.getElementById('calories').value;
    const proteinRaw = document.getElementById('protein').value;
    const carbsRaw = document.getElementById('carbs').value;
    const fatRaw = document.getElementById('fat').value;

    let missingFields = [];
    if (!foodName.trim()) missingFields.push('ชื่ออาหาร');
    if (servingSizeRaw === '') missingFields.push('ปริมาณ (กรัม)');
    if (caloriesRaw === '') missingFields.push('แคลอรี่');
    if (proteinRaw === '') missingFields.push('โปรตีน');
    if (carbsRaw === '') missingFields.push('คาร์โบไฮเดรต');
    if (fatRaw === '') missingFields.push('ไขมัน');
    if (!category) missingFields.push('หมวดหมู่');
    if (!mealDate) missingFields.push('วันที่');

    if (missingFields.length > 0) {
        showWarning('ใส่ข้อมูลไม่ครบถ้วน ขาดข้อมูล: ' + missingFields.join(', '));
        return;
    }

    if (servingSize <= 0) {
        showWarning('ปริมาณอาหารต้องมากกว่า 0');
        return;
    }

    if (servingSize > 5000) { showWarning('ปริมาณอาหารไม่ควรเกิน 5,000 กรัม (5 กก.)'); return; }
    if (calories > 10000) { showWarning('แคลอรี่ไม่ควรเกิน 10,000 kcal ต่อมื้อ'); return; }
    if (protein > 500) { showWarning('โปรตีนไม่ควรเกิน 500 กรัม'); return; }
    if (carbs > 1000) { showWarning('คาร์โบไฮเดรตไม่ควรเกิน 1,000 กรัม'); return; }
    if (fat > 500) { showWarning('ไขมันไม่ควรเกิน 500 กรัม'); return; }
    if (fiber > 200) { showWarning('ใยอาหารไม่ควรเกิน 200 กรัม'); return; }

    const foodData = {
        name: foodName,
        servingSize,
        calories,
        protein,
        carbs,
        fat,
        fiber,
        category,
        mealDate,
        notes
    };

    // โหมดแก้ไข
    if (isEditMode) {
        foodData.id = editId;

        fetch('update_food.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(foodData)
        })
        .then(parseApiResponse)
        .then(result => {
            if (!result.success) {
                throw new Error(result.message || 'update failed');
            }
            alert('อัปเดตอาหารสำเร็จ!');
            form.reset();
            setFormMode(false);
            loadFoodItems();
            document.getElementById('mealDate').value = new Date().toISOString().split('T')[0];
        })
        .catch(error => {
            console.error('เกิดข้อผิดพลาดในการอัปเดตอาหาร:', error);
            alert(`อัปเดตอาหารไม่สำเร็จ: ${error?.message || error}`);
        });
        
    } else {

    fetch('save_food.php',{
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(foodData)
    })
    .then(parseApiResponse)
    .then(result => {
        if (!result.success) {
            throw new Error(result.message || 'save failed');
        }
        alert(`สร้างอาหารสำเร็จ`);
        form.reset();
        return loadFoodItems();
    })
    .then(() => {
        document.getElementById('mealDate').value = new Date().toISOString().split('T')[0];
    })
    .catch(error => {
        console.error('เกิดข้อผิดพลาดในการบันทึกอาหาร:', error);
        alert(`สร้างอาหารไม่สำเร็จ: ${error?.message || error}`);
    });
    } 

}

// ฟังก์ชันแก้ไขอาหาร
function editFood(id) {
    console.log("CLICK EDIT", id);

    const food = foodItems.find(item => item.id == id);
    console.log("FOOD =", food);

    if (!food) {
        console.log('ไม่เจอข้อมูล');
        return;
    }

    document.getElementById('foodName').value = food.name;
    document.getElementById('servingSize').value = food.serving_size ?? food.servingSize ?? '';
    document.getElementById('calories').value = food.calories;
    document.getElementById('protein').value = food.protein;
    document.getElementById('carbs').value = food.carbs;
    document.getElementById('fat').value = food.fat;
    document.getElementById('fiber').value = food.fiber ?? '';
    document.getElementById('category').value = food.category;
    document.getElementById('mealDate').value = food.meal_date ?? food.mealDate ?? new Date().toISOString().split('T')[0];
    document.getElementById('notes').value = food.notes ?? '';

    // เก็บ id ไว้ว่า "กำลังแก้"
    setFormMode(true, id);
}

// ฟังก์ชันลบอาหาร
function deleteFood(id) {
    console.log("CLICK DELETE", id);
    if (confirm('คุณแน่ใจหรือว่าต้องการลบอาหารนี้?')) {
        fetch('delete_food.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({id: id})
        })
        .then(res => res.text())
        .then(data => {
            console.log("RESULT =", data);
            loadFoodItems();
        })
        .catch(error => {
            console.error("ERROR =", error);
        });
    }
}

// ฟังก์ชันแสดงรายการอาหาร
function displayFoodList() {
    const foodList = document.getElementById('foodList');
    const searchTerm = document.getElementById('searchFood').value.toLowerCase();
    const selectedCategory = document.getElementById('filterCategory').value;

    let filteredItems = foodItems.filter(item => {
        const matchesSearch = item.name.toLowerCase().includes(searchTerm);
        const matchesCategory = selectedCategory === '' || item.category === selectedCategory;
        return matchesSearch && matchesCategory;
    });

    // เรียงลำดับตามวันที่ (ใหม่ที่สุดก่อน)
    filteredItems.sort((a, b) => {
        let dA = new Date(a.created_at).getTime();
        let dB = new Date(b.created_at).getTime();
        if (isNaN(dA)) dA = 0;
        if (isNaN(dB)) dB = 0;
        return dB - dA;
    });

    if (filteredItems.length === 0) {
        foodList.innerHTML = '<div class="empty-state"><p>ยังไม่มีอาหารที่บันทึก</p></div>';
        return;
    }

    foodList.innerHTML = filteredItems.map(item => {
        let dateObj = new Date(item.created_at);
        let dateStr = isNaN(dateObj.getTime()) ? (item.created_at || '-') : dateObj.toLocaleDateString('th-TH');
        return `
        <div class="food-item">
            <div class="food-item-info">
                <div class="food-item-name">${item.name}</div>
                <div class="food-item-details">
                    <span>📅 ${dateStr}</span>
                    <span>⚖️ ${(item.serving_size ?? item.servingSize ?? '-')} g</span>
                    <span>⚡ ${item.calories} kcal</span>
                    <span>🥩 ${item.protein}g</span>
                    <span>🍞 ${item.carbs}g</span>
                    <span>🧈 ${item.fat}g</span>
                    ${(item.fiber ?? '') !== '' && item.fiber != null ? `<span>🌿 ${item.fiber}g</span>` : ''}
                </div>
                ${(item.notes ?? '') !== '' && item.notes != null ? `<div style="margin-top:6px;color:var(--text-light);font-size:0.9rem;">📝 ${String(item.notes)}</div>` : ''}
            </div>
            <div class="food-item-actions">
                <button class="btn-edit" onclick="editFood(${item.id})">แก้ไข</button>
                <button class="btn-delete" onclick="deleteFood(${item.id})">ลบ</button>
            </div>
        </div>
        `;
    }).join('');
}

// ฟังก์ชันอัปเดตสรุปประจำวัน
function updateDailySummary() {
    const today = new Date().toISOString().split('T')[0];
    
    const todayItems = foodItems;

    const totalCalories = todayItems.reduce((sum, item) => sum + Number(item.calories), 0);
    const totalProtein = todayItems.reduce((sum, item) => sum + Number(item.protein), 0);
    const totalCarbs = todayItems.reduce((sum, item) => sum + Number(item.carbs), 0);
    const totalFat = todayItems.reduce((sum, item) => sum + Number(item.fat), 0);

    document.getElementById('totalCalories').textContent = Math.round(totalCalories);
    document.getElementById('totalProtein').textContent = totalProtein.toFixed(1);
    document.getElementById('totalCarbs').textContent = totalCarbs.toFixed(1);
    document.getElementById('totalFat').textContent = totalFat.toFixed(1);
}

// ฟังก์ชันค้นหา
function handleSearch() {
    displayFoodList();
}

// ฟังก์ชันกรองตามหมวดหมู่
function handleCategoryFilter() {
    displayFoodList();
}



function initializeCreateFoodPage() {
    // โหลดข้อมูล
    loadFoodItems();

    // ตั้งค่าวันที่ปัจจุบัน
    const today = new Date().toISOString().split('T')[0];
    const mealDateInput = document.getElementById('mealDate');
    if (mealDateInput && !mealDateInput.value) {
        mealDateInput.value = today;
    }

    // Submit form (กันการ bind ซ้ำ)
    const form = document.getElementById('createFoodForm');
    if (form && !form.dataset.submitBound) {
        form.addEventListener('submit', addFoodItem);
        form.dataset.submitBound = 'true';
    }
    setFormMode(false);

    const cancelEditBtn = document.getElementById('cancelEditBtn');
    if (cancelEditBtn && !cancelEditBtn.dataset.clickBound) {
        cancelEditBtn.addEventListener('click', () => {
            form.reset();
            setFormMode(false);
            const today = new Date().toISOString().split('T')[0];
            const mealDateInput = document.getElementById('mealDate');
            if (mealDateInput) {
                mealDateInput.value = today;
            }
        });
        cancelEditBtn.dataset.clickBound = 'true';
    }

    // ค้นหา
    const searchInput = document.getElementById('searchFood');
    if (searchInput && !searchInput.dataset.inputBound) {
        searchInput.addEventListener('input', handleSearch);
        searchInput.dataset.inputBound = 'true';
    }

    // กรองตามหมวดหมู่
    const categoryFilter = document.getElementById('filterCategory');
    if (categoryFilter && !categoryFilter.dataset.changeBound) {
        categoryFilter.addEventListener('change', handleCategoryFilter);
        categoryFilter.dataset.changeBound = 'true';
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeCreateFoodPage);
} else {
    initializeCreateFoodPage();
}

console.log("JS โหลดแล้ว");
