// Contact Form Handling
const contactForm = document.getElementById('contactForm');

if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;

        // Validation
        if (!subject || !message) {
            alert('กรุณากรอกข้อมูลให้ครบถ้วน');
            return;
        }

        // Store contact message (in real app, this would be sent to server)
        const contactData = {
            subject,
            message,
            sentDate: new Date().toISOString()
        };

        // Save to MySQL
        fetch('contact_process.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(contactData)
        })
        .then(response => response.json())
        .then(result => {
            if (!result.success) {
                throw new Error(result.message || 'ส่งข้อมูลไม่สำเร็จ');
            }
            alert('ขอบคุณที่ติดต่อเรา เราจะตอบกลับให้เร็วที่สุด');
            contactForm.reset();
        })
        .catch(error => {
            alert(error.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่');
            console.error(error);
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    console.log('Contact page loaded');
});
