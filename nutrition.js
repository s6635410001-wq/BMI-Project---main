// ฐานข้อมูลอาหารและข้อมูลโภชนาการ
const nutritionDatabase = [
    {
        id: 1,
        name: 'ไก่ต้มสมุนไพร',
        image: 'assets/img/img_005.jpg',
        category: 'protein',
        calories: 165,
        protein: 31,
        carbs: 0,
        fat: 3.6,
        fiber: 0,
        vitamins: ['B6', 'B12', 'Niacin'],
        minerals: ['Selenium', 'Phosphorus'],
        benefits: 'โปรตีนสูง, ไขมันต่ำ, ดีต่อการสร้างกล้ามเนื้อ'
    },
    {
        id: 2,
        name: 'ปลาแซลมอน',
        image: 'assets/img/img_006.jpg',
        category: 'protein',
        calories: 208,
        protein: 20,
        carbs: 0,
        fat: 13,
        fiber: 0,
        vitamins: ['D', 'B12', 'B6'],
        minerals: ['Selenium', 'Potassium'],
        benefits: 'โอเมก้า 3 สูง, ดีต่อหัวใจ, ลดอักเสบ'
    },
    {
        id: 3,
        name: 'ไข่ต้ม',
        image: 'assets/img/img_007.jpg',
        category: 'protein',
        calories: 155,
        protein: 13,
        carbs: 1.1,
        fat: 11,
        fiber: 0,
        vitamins: ['A', 'D', 'B12'],
        minerals: ['Selenium', 'Choline'],
        benefits: 'โปรตีนสมบูรณ์, ราคาถูก, ดีต่อสายตา'
    },
    {
        id: 4,
        name: 'ข้าวกล้อง',
        image: 'assets/img/img_008.jpg',
        category: 'carbs',
        calories: 111,
        protein: 2.6,
        carbs: 23,
        fat: 0.9,
        fiber: 1.8,
        vitamins: ['B1', 'B3', 'B6'],
        minerals: ['Manganese', 'Magnesium'],
        benefits: 'ใยอาหารสูง, ย่อยช้า, ให้พลังงาน'
    },
    {
        id: 5,
        name: 'ขนมปังโปรตีน',
        image: 'assets/img/img_009.jpg',
        category: 'carbs',
        calories: 100,
        protein: 10,
        carbs: 12,
        fat: 1,
        fiber: 3,
        vitamins: ['B1', 'B2', 'B3'],
        minerals: ['Iron', 'Magnesium'],
        benefits: 'โปรตีนสูง, ใยอาหารสูง, ให้พลังงาน'
    },
    {
        id: 6,
        name: 'ถั่วลันเตา',
        image: 'assets/img/img_010.png',
        category: 'carbs',
        calories: 31,
        protein: 2.6,
        carbs: 5.7,
        fat: 0.4,
        fiber: 1.6,
        vitamins: ['C', 'K', 'Folate'],
        minerals: ['Iron', 'Manganese'],
        benefits: 'ใยอาหารสูง, โปรตีน, ราคาถูก'
    },
    {
        id: 7,
        name: 'น้ำมันมะกอก',
        image: 'assets/img/img_011.jpg',
        category: 'fat',
        calories: 119,
        protein: 0,
        carbs: 0,
        fat: 13.5,
        fiber: 0,
        vitamins: ['E', 'K'],
        minerals: [],
        benefits: 'โอเมก้า 9, ต้านอนุมูลอิสระ, ดีต่อหัวใจ'
    },
    {
        id: 8,
        name: 'อัลมอนด์',
        image: 'assets/img/img_029.jpg',
        category: 'fat',
        calories: 579,
        protein: 21,
        carbs: 22,
        fat: 50,
        fiber: 12.5,
        vitamins: ['E', 'B2'],
        minerals: ['Magnesium', 'Manganese'],
        benefits: 'โปรตีน, ใยอาหาร, วิตามิน E'
    },
    {
        id: 9,
        name: 'แครอท',
        image: 'assets/img/img_030.jpg',
        category: 'vegetables',
        calories: 41,
        protein: 0.9,
        carbs: 10,
        fat: 0.2,
        fiber: 2.8,
        vitamins: ['A', 'K', 'C'],
        minerals: ['Potassium'],
        benefits: 'เบตาแคโรทีน, ดีต่อสายตา, ต่ำแคลอรี่'
    },
    {
        id: 10,
        name: 'บรอกโคลี',
        image: 'assets/img/img_031.jpg',
        category: 'vegetables',
        calories: 34,
        protein: 2.8,
        carbs: 7,
        fat: 0.4,
        fiber: 2.4,
        vitamins: ['C', 'K', 'Folate'],
        minerals: ['Chromium'],
        benefits: 'วิตามิน C, ต้านอนุมูลอิสระ, ต่ำแคลอรี่'
    },
    {
        id: 11,
        name: 'ผักใบเขียว',
        image: 'assets/img/img_023.jpg',
        category: 'vegetables',
        calories: 23,
        protein: 2.9,
        carbs: 3.6,
        fat: 0.4,
        fiber: 2.2,
        vitamins: ['K', 'A', 'C'],
        minerals: ['Iron', 'Calcium'],
        benefits: 'วิตามิน K สูง, ต่ำแคลอรี่, ต้านอนุมูลอิสระ'
    },
    {
        id: 12,
        name: 'มะเขือเทศ',
        image: 'assets/img/img_013.jpg',
        category: 'vegetables',
        calories: 18,
        protein: 0.9,
        carbs: 3.9,
        fat: 0.2,
        fiber: 1.2,
        vitamins: ['C', 'K', 'A'],
        minerals: ['Potassium'],
        benefits: 'ไลโคปีน, ต่ำแคลอรี่, ต้านอนุมูลอิสระ'
    },
    {
        id: 13,
        name: 'แอปเปิ้ล',
        image: 'assets/img/img_014.jpg',
        category: 'fruits',
        calories: 52,
        protein: 0.3,
        carbs: 14,
        fat: 0.2,
        fiber: 2.4,
        vitamins: ['C', 'K'],
        minerals: ['Potassium'],
        benefits: 'ใยอาหาร, ต่ำแคลอรี่, ต้านอนุมูลอิสระ'
    },
    {
        id: 14,
        name: 'กล้วย',
        image: 'assets/img/img_015.jpg',
        category: 'fruits',
        calories: 89,
        protein: 1.1,
        carbs: 23,
        fat: 0.3,
        fiber: 2.6,
        vitamins: ['B6', 'C'],
        minerals: ['Potassium', 'Manganese'],
        benefits: 'โพแทสเซียม, พลังงาน, ดีต่อหัวใจ'
    },
    {
        "id": 15,
        "name": "มะยงชิด",
        "image": "assets/img/img_016.jpg",
        "category": "fruits",
        "calories": 67,
        "protein": 0.5,
        "carbs": 17,
        "fat": 0.1,
        "fiber": 1.6,
        "vitamins": ["A", "C"],
        "minerals": ["Calcium", "Phosphorus"],
    },
    {
        "id": 16,
        "name": "ฟักทองนึ่ง",
        "image": "assets/img/img_017.jpg",
        "category": "vegetables",
        "calories": 26,
        "protein": 1,
        "carbs": 6.5,
        "fat": 0.1,
        "fiber": 0.5,
        "vitamins": ["A", "C", "E"],
        "minerals": ["Potassium", "Phosphorus"],
        "benefits": "เบต้าแคโรทีนสูง, บำรุงสายตา, เสริมสร้างภูมิคุ้มกัน"
}];

// ==========================================
// ส่วนที่ 2: ฟังก์ชันต่างๆ สำหรับการทำงานของหน้าเว็บ
// ==========================================

// ฟังก์ชันหลักสำหรับแสดงรายการอาหารบนหน้าเว็บ (จะถูกเรียกใช้ตอนโหลดหน้าแรก และตอนพิมพ์ค้นหาหรือเลือกหมวดหมู่)
function displayNutritionItems() {
    // 1. ดึงอิลิเมนต์ (Element) ที่เป็นกริดสำหรับใส่การ์ดอาหารมาเก็บไว้ในตัวแปร
    const nutritionGrid = document.getElementById('nutritionGrid');
    
    // 2. ดึงข้อความจากช่องพิมพ์ค้นหา (Search Box) และแปลงเป็นตัวพิมพ์เล็กทั้งหมด (.toLowerCase()) เพื่อให้ค้นหาง่ายขึ้น (ไม่สนใจพิมพ์เล็ก-ใหญ่)
    const searchTerm = document.getElementById('searchNutrition').value.toLowerCase();
    
    // 3. ดึงค่าจาก Dropdown ที่ให้เลือกหมวดหมู่ (เช่น protein, carbs)
    const selectedCategory = document.getElementById('categoryFilter').value;

    // 4. ทำการกรองข้อมูล (Filter) จากฐานข้อมูล nutritionDatabase ทั้งหมด
    let filteredItems = nutritionDatabase.filter(item => {
        // ตรวจสอบว่าชื่ออาหาร (พิมพ์เล็ก) มีคำค้นหาที่ผู้ใช้พิมพ์มาหรือไม่
        const matchesSearch = item.name.toLowerCase().includes(searchTerm);
        
        // ตรวจสอบว่าหมวดหมู่ของอาหารตรงกับที่เลือกใน Dropdown หรือไม่ 
        // (ถ้าค่า Dropdown เป็น '' คือเลือก 'ทั้งหมด' ก็ถือว่าผ่านเงื่อนไข)
        const matchesCategory = selectedCategory === '' || item.category === selectedCategory;
        
        // อาหารที่จะถูกแสดง ต้องผ่านทั้ง 2 เงื่อนไข คือ ตรงกับคำค้นหา และตรงกับหมวดหมู่ที่เลือก
        return matchesSearch && matchesCategory;
    });

    // 5. กรณีที่กรองข้อมูลแล้วไม่พบอาหารเลย (ความยาว array เป็น 0)
    if (filteredItems.length === 0) {
        // ให้แสดงข้อความแจ้งเตือนแทน
        nutritionGrid.innerHTML = '<div class="empty-state"><h3>ไม่พบข้อมูลโภชนาการ</h3></div>';
        return; // จบการทำงานของฟังก์ชันนี้ทันที ไม่ทำโค้ดด้านล่างต่อ
    }

    // 6. ถ้ายกกรองแล้วพบข้อมูล ให้นำข้อมูลแต่ละตัว (item) มาสร้างเป็นโครงสร้าง HTML (การ์ดอาหาร)
    // ใช้ .map() แปลงข้อมูลแต่ละชิ้นเป็น Text HTML และใช้ .join('') เพื่อต่อข้อความทั้งหมดเข้าด้วยกันโดยไม่มีลูกน้ำคั่น
    nutritionGrid.innerHTML = filteredItems.map(item => `
    <div class="nutrition-item">

        <div class="nutrition-item-header">
            <div class="nutrition-item-name">${item.name}</div>
            <img src="${item.image}" class="nutrition-img-header">
            <div class="nutrition-item-category">${getCategoryName(item.category)}</div>
        </div>

        <div class="nutrition-item-content">
            <div class="nutrition-item-info">
                <label>แคลอรี่ (ต่อ 100g)</label>
                <value>${item.calories} kcal</value>
            </div>

            <div class="nutrition-item-info">
                <label>สารอาหาร</label>
                <span>โปรตีน: ${item.protein}g | คาร์บ: ${item.carbs}g | ไขมัน: ${item.fat}g</span>
            </div>

            <div class="nutrition-item-info">
                <label>ประโยชน์</label>
                <value>${item.benefits}</value>
            </div>
        </div>

    </div>
`).join('');
}

// ฟังก์ชันสำหรับแปลงชื่อหมวดหมู่ภาษาอังกฤษ (ที่มีในโค้ด) ให้แสดงผลเป็นภาษาไทยพร้อมอีโมจิบนหน้าเว็บ
function getCategoryName(category) {
    // กำหนด Object แผนผัง (Dictionary) เพื่อจับคู่คำ
    const categories = {
        protein: '🥩 โปรตีน',
        carbs: '🍞 คาร์โบไฮเดรต',
        fat: '🧈 ไขมัน',
        vegetables: '🥬 ผัก',
        fruits: '🍎 ผลไม้'
    };
    // ถ้าหมวดหมู่มีในระบบให้คืนค่าภาษาไทย ถ้าไม่มีให้คืนค่าเดิมของมัน
    return categories[category] || category;
}

// ฟังก์ชันสำหรับรองรับการค้นหา (ทำงานเมื่อผู้ใช้พิมพ์ข้อความในช่องค้นหา)
function handleSearch() {
    displayNutritionItems(); // เรียกใช้ฟังก์ชันแสดงอาหาร เพื่อคำนวณและโชว์เฉพาะสิ่งที่ค้นหา
}

// ฟังก์ชันสำหรับรองรับการเปลี่ยนหมวดหมู่ (ทำงานเมื่อผู้ใช้เลือก Dropdown)
function handleCategoryFilter() {
    displayNutritionItems(); // เรียกใช้ฟังก์ชันแสดงอาหาร เพื่อคำนวณและโชว์เฉพาะหมวดที่เลือก
}

// ฟังก์ชันสำหรับสลับหน้าต่าง (Tab) ตรงส่วน สารอาหารหลัก, สารอาหารรอง, แนวทางการบริโภค
function switchTab(tabName, element) {
    // 1. ค้นหาเนื้อหาของ Tab ทั้งหมด (บรรดากล่องข้อมูลทั้งหมด) และซ่อนมันโดยลบคลาส 'active' ออก
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(tab => tab.classList.remove('active'));

    // 2. ค้นหาปุ่ม Tab ทั้งหมด และเอาสีไฮไลต์การกดออกโดยลบคลาส 'active'
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(btn => btn.classList.remove('active'));

    // 3. ไปแสดงเนื้อหาของ Tab ที่ตรงกับชื่อ (id) ที่ถูกกดเลือกเข้ามา (tabName)
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.classList.add('active'); // ใส่คลาส active เพื่อให้เนื้อหากล่องนั้นโชว์ขึ้นมา
    }

    // 4. ทำให้ปุ่มที่เพิ่งถูกคลิก (element) มีสถานะเป็นปุ่มที่ถูกเลือก (ใส่คลาส active เพื่อไฮไลต์ปุ่ม)
    element.classList.add('active');
}

// Event Listeners: รอจนกว่าโครงสร้างหน้าเว็บ (HTML) ทั้งหมดจะถูกโหลดเสร็จเรียบร้อยก่อน ถึงจะเริ่มทำงานโค้ดส่วนนี้
document.addEventListener('DOMContentLoaded', () => {
    // === ส่วนจัดการการพิมพ์ช่องค้นหา ===
    const searchInput = document.getElementById('searchNutrition');
    if (searchInput) {
        // ดักจับเหตุการณ์ 'input' (ทุกครั้งที่มีการพิมพ์หรือลบตัวอักษร) แล้วไปเรียกฟังก์ชัน handleSearch
        searchInput.addEventListener('input', handleSearch);
    }

    // === ส่วนจัดการตัวเลือกหมวดหมู่ ===
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        // ดักจับเหตุการณ์ 'change' (ทุกครั้งที่มีการเปลี่ยนค่าใน Dropdown) แล้วไปเรียกฟังก์ชัน handleCategoryFilter
        categoryFilter.addEventListener('change', handleCategoryFilter);
    }

    // === ส่วนจัดการการกดปุ่ม Tab ข้อมูลโภชนาการ ===
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(btn => {
        // นำปุ่มแต่ละปุ่มมาดักจับการคลิก ('click')
        btn.addEventListener('click', (e) => {
            // ดึงชื่อ Tab (เช่น macronutrients) จาก attribute 'data-tab' ของปุ่มที่ถูกคลิก
            const tabName = btn.getAttribute('data-tab');
            // เรียกใช้ฟังก์ชันเปลี่ยน Tab พร้อมส่งชื่อ Tab และตัวปุ่มที่ถูกกด (e.currentTarget) เข้าไปทำงาน
            switchTab(tabName, e.currentTarget);
        });
    });

    // === เรียกแสดงผลรายการอาหารครั้งแรกสุด ===
    // ตอนโหลดหน้าเว็บเสร็จปุ๊บ ต้องให้แสดงรายการอาหารทั้งหมดขึ้นมาก่อนเลย
    displayNutritionItems();
});

// ฟังก์ชันสำหรับเปิด-ปิดเมนูแถบข้าง (Hamburger Menu สำหรับหน้าจอมือถือ)
function toggleMenu() {
    const menu = document.getElementById("mobileMenu"); // แถบเมนู
    const btn = document.getElementById("menuBtn");     // ปุ่มแฮมเบอร์เกอร์

    // สลับคลาส 'active' ถ้ามีอยู่ให้ลบทิ้ง (ซ่อนเมนู) ถ้าไม่มีให้เพิ่ม (โชว์เมนู)
    menu.classList.toggle("active");
    btn.classList.toggle("active");

    // เปลี่ยนไอคอนปุ่ม ถ้าเมนูเปิดอยู่(มีคลาส active) ใช้ตัวอักษร ✖ (กากบาท) ถ้าปิดใช้ ☰ (ขีดสามขีด)
    btn.innerHTML = menu.classList.contains("active") ? "✖" : "☰";
}