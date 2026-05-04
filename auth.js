// ==========================================
// ส่วนที่ 1: จัดการฟอร์มสมัครสมาชิก (Register Form)
// ==========================================
const registerForm = document.getElementById('registerForm'); // ค้นหาฟอร์มสมัครสมาชิกจาก ID

// ถ้ามีฟอร์มสมัครสมาชิกในหน้านี้ ให้ดักจับเหตุการณ์ตอนกดปุ่ม Submit
if (registerForm) {
    registerForm.addEventListener('submit', (e) => {
        
        // ดึงค่าข้อมูลต่างๆ ที่ผู้ใช้กรอกเข้ามาในฟอร์ม
        const fullname = document.getElementById('fullname').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm-password').value;
        const terms = document.getElementById('terms').checked; // เช็คว่าติ๊กยอมรับเงื่อนไขหรือไม่

        // ==========================================
        // การตรวจสอบความถูกต้องของข้อมูล (Validation)
        // ==========================================
        
        // 1. ตรวจสอบว่ากรอกข้อมูลครบทุกช่องหรือไม่
        if (!fullname || !email || !phone || !password || !confirmPassword) {
            e.preventDefault(); // ยกเลิกการส่งฟอร์ม (ไม่ให้หน้าเว็บโหลดใหม่)
            alert('กรุณากรอกข้อมูลให้ครบถ้วน'); // แจ้งเตือนผู้ใช้
            return; // หยุดการทำงานของฟังก์ชัน
        }

        // 2. ตรวจสอบว่ารหัสผ่านและการยืนยันรหัสผ่านตรงกันหรือไม่
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('รหัสผ่านไม่ตรงกัน');
            return;
        }

        // 3. ตรวจสอบว่าผู้ใช้กดยอมรับข้อตกลงและเงื่อนไขหรือไม่
        if (!terms) {
            e.preventDefault();
            alert('กรุณายอมรับข้อตกลงและเงื่อนไข');
            return;
        }
    });
}

// ==========================================
// ส่วนที่ 2: จัดการฟอร์มเข้าสู่ระบบ (Login Form)
// ==========================================
const loginForm = document.getElementById('loginForm'); // ค้นหาฟอร์มเข้าสู่ระบบจาก ID

// ถ้ามีฟอร์มเข้าสู่ระบบในหน้านี้ ให้ดักจับเหตุการณ์ตอนกดปุ่ม Submit
if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
        
        // ดึงค่าอีเมลและรหัสผ่านจากฟอร์ม
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;
        
        // ตรวจสอบว่าผู้ใช้กรอกอีเมลและรหัสผ่านครบหรือไม่
        if (!email || !password) {
            e.preventDefault(); // ยกเลิกการส่งฟอร์ม
            alert('กรุณากรอกข้อมูลให้ครบ'); // แจ้งเตือนผู้ใช้
            return; // หยุดการทำงาน
        }   
    });
}