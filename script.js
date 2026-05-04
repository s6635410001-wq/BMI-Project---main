// ==========================================
// ส่วนที่ 1: ระบบเปิด-ปิดเมนูบนมือถือ (Mobile Menu Toggle)
// ==========================================
const navMenu = document.querySelector('.nav-menu'); // หาเมนูหลัก
const navToggle = document.querySelector('.nav-toggle'); // หาปุ่มแฮมเบอร์เกอร์ (ถ้ามีในมือถือ)

// ถ้ามีปุ่มและเมนูอยู่บนหน้าจอ ให้ดักจับการคลิก
if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
        // สลับคลาส 'active' เพื่อแสดงหรือซ่อนเมนู
        navMenu.classList.toggle('active');
    });
}

// ==========================================
// ส่วนที่ 2: ระบบสไลด์โชว์รูปภาพในหน้าแรก (Hero Slider)
// ==========================================
const prevBtn = document.querySelector('.slider-btn.prev'); // ปุ่มเลื่อนซ้าย
const nextBtn = document.querySelector('.slider-btn.next'); // ปุ่มเลื่อนขวา
const slides = document.querySelectorAll('.hero .slide'); // รูปภาพสไลด์ทั้งหมด
let currentSlide = 0; // ตัวแปรเก็บตำแหน่งสไลด์ปัจจุบัน
let slideInterval; // ตัวแปรเก็บการตั้งเวลาเล่นสไลด์อัตโนมัติ

// ฟังก์ชันเริ่มต้นการทำงานของสไลด์
function initSlider() {
    // เช็คก่อนว่ามีสไลด์และปุ่มอยู่บนหน้านี้หรือไม่ (ป้องกัน Error ในหน้าอื่นที่ไม่มีสไลด์)
    if (slides.length > 0 && prevBtn && nextBtn) {
        // เมื่อกดปุ่มย้อนกลับ
        prevBtn.addEventListener('click', () => {
            changeSlide(currentSlide - 1);
            resetSlideInterval(); // รีเซ็ตเวลาเพื่อไม่ให้มันสไลด์อัตโนมัติต่อทันที
        });

        // เมื่อกดปุ่มถัดไป
        nextBtn.addEventListener('click', () => {
            changeSlide(currentSlide + 1);
            resetSlideInterval();
        });

        // เริ่มตั้งเวลาสไลด์อัตโนมัติ
        startSlideInterval();
    }
}

// ฟังก์ชันเปลี่ยนสไลด์ตามลำดับ
function changeSlide(newIndex) {
    // 1. เอาคลาส 'active' ออกจากสไลด์ปัจจุบัน (ซ่อนรูปเดิม)
    slides[currentSlide].classList.remove('active');
    
    // 2. คำนวณลำดับใหม่ (ถ้าถึงภาพสุดท้ายแล้วกด +1 จะวนกลับไปภาพแรก หรือถ้าย้อนรูปแรกจะไปภาพสุดท้าย)
    currentSlide = (newIndex + slides.length) % slides.length;
    
    // 3. ใส่คลาส 'active' ให้กับสไลด์ใหม่ (แสดงรูปใหม่)
    slides[currentSlide].classList.add('active');
}

// ฟังก์ชันสั่งให้สไลด์เปลี่ยนรูปอัตโนมัติทุกๆ 5 วินาที
function startSlideInterval() {
    slideInterval = setInterval(() => {
        changeSlide(currentSlide + 1);
    }, 5000); // 5000 มิลลิวินาที = 5 วินาที
}

// ฟังก์ชันรีเซ็ตเวลาใหม่ (ใช้ตอนผู้ใช้กดเปลี่ยนรูปเอง จะได้ยืดเวลา 5 วินาทีนับใหม่)
function resetSlideInterval() {
    clearInterval(slideInterval);
    startSlideInterval();
}

// สั่งให้สไลด์เริ่มทำงานเมื่อโหลดไฟล์
initSlider();

// ==========================================
// ส่วนที่ 3: ระบบเลื่อนหน้าจอแบบนุ่มนวล (Smooth Scroll)
// ==========================================
// ค้นหาทุกลิงก์ที่ href ขึ้นต้นด้วย '#' (ลิงก์กระโดดไปส่วนต่างๆ ภายในหน้าเดียวกัน)
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        // หาเป้าหมายที่ต้องการจะเลื่อนไป
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault(); // ป้องกันพฤติกรรมกระตุกทันทีแบบปกติ
            // สั่งให้เลื่อนหน้าจอไปยังตำแหน่งนั้นแบบนุ่มนวล (Smooth)
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start' // ให้เลื่อนไปพอดีกับด้านบนสุดของส่วนนั้น
            });
        }
    });
});

// ==========================================
// ส่วนที่ 4: ระบบทำแถบเมนู Active ตามหน้าปัจจุบัน
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    // ดึงเฉพาะชื่อไฟล์หน้าปัจจุบัน เช่น 'index.php', 'calculator.php'
    const CurrentPage = window.location.pathname.split('/').pop();

    // ดึงทุกลิงก์ในแถบเมนู (แก้คลาสจาก .nav-menua เป็น .nav-menu a ให้ถูกต้อง)
    const navLinks = document.querySelectorAll('.nav-menu a');

    // วนลูปตรวจสอบทุกลิงก์
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');

        // ถ้ายูอาร์แอลของลิงก์ตรงกับหน้าปัจจุบัน
        if (linkPage === CurrentPage) {
            // ให้เพิ่มคลาส 'active' เพื่อไฮไลต์ปุ่มในแถบเมนู
            link.classList.add('active');
        }
    });

    console.log('Calforlife webpage loaded - JavaScript is working');
});
