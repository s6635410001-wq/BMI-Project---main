// Lightweight article modal for index.php (reuse content style from blog.js)
const indexArticles = [
  {
    id: 1,
    title: 'เคล็ดลับหุ่นสวย 2:1:1',
    category: 'diet',
    date: '2024-02-19',
    author: 'CalDee Team',
    image: 'assets/img/img_021.jpg',
    content: `
      <div class="modal-text">
        <p>สูตรการกินแบบ 2:1:1 หรือที่เรียกกันว่า "จานสุขภาพ (Healthy Eating Plate)" เป็นทฤษฎีง่ายๆ ที่ได้รับการแนะนำโดยกรมอนามัย เพื่อช่วยให้การลดน้ำหนักเป็นไปอย่างสมดุลและไม่ฝืนร่างกายเกินไป โดยแบ่งสัดส่วนบนจานอาหาร 1 ใบ (ขนาดประมาณ 9 นิ้ว) ออกเป็น 4 ส่วน ดังนี้:</p>
        <h4>🥦 2 ส่วน: ผัก (ครึ่งจาน)</h4>
        <p>เลือกผักใบเขียว ผักหลากสี ไม่ว่าจะเป็นลวก ต้ม นึ่ง หรือกินสด เพราะผักมีกากใยสูง แคลอรีต่ำ กินแล้วอิ่มท้องนาน แถมยังกวาดล้างของเสียในลำไส้ได้ดีเยี่ยม</p>
        <h4>🍗 1 ส่วน: โปรตีน (เนื้อสัตว์ ไข่ ถั่ว)</h4>
        <p>เลือกเนื้อสัตว์ไขมันต่ำ เช่น อกไก่ ปลา ไข่ขาว ทอดต้มสลับกัน เพื่อเสริมสร้างกล้ามเนื้อ และลดความหิวจุกจิกระหว่างวัน</p>
        <h4>🍚 1 ส่วน: คาร์โบไฮเดรต (ข้าว แป้ง)</h4>
        <p>เน้นเชิงซ้อน เช่น ข้าวกล้อง ข้าวไรซ์เบอร์รี่ ขนมปังโฮลวีต เพราะจะช่วยควบคุมระดับน้ำตาลในเลือด ไม่ให้อินซูลินพุ่งพรวด</p>
        <p><strong>ข้อควรระวัง:</strong> พยายามฝึกทำอาหารด้วยวิธี ต้ม นึ่ง อบ และเลี่ยงของทอด เพื่อผลลัพธ์ที่ไวขึ้นนะครับ!</p>
      </div>
    `
  },
  {
    id: 2,
    title: 'โยเกิร์ตแต่ละแบบ ต่างกันยังไง?',
    category: 'nutrition',
    date: '2024-02-18',
    author: 'CalDee Team',
    image: 'assets/img/img_022.jpg',
    content: `
      <div class="modal-text">
        <p>เมื่อเดินเข้าซูเปอร์มาร์เก็ต โยเกิร์ตมีให้เลือกเป็นสิบๆ แบบตู้แช่ แต่ทราบไหมครับว่าถ้าคุณกำลังคุมน้ำหนัก การเลือกโยเกิร์ตให้ถูกประเภทมีความสำคัญมาก</p>
        <h4>1. โยเกิร์ตธรรมดา (Regular Yogurt)</h4>
        <p>มีเนื้อเหลว มีน้ำตาลและผลไม้ผสมอยู่มาก มักจะมีน้ำตาลแฝงสูง ควรระวังหากอยู่ในช่วงไดเอท</p>
        <h4>2. กรีกโยเกิร์ต (Greek Yogurt)</h4>
        <p>เนื้อแน่น หนึบ มีโปรตีนสูงกว่าปกติ และคาร์บน้อยกว่า เหมาะมากในการนำมาเป็นของว่าง</p>
        <h4>3. โยเกิร์ตสูตรไม่มีไขมัน/น้ำตาล</h4>
        <p>ควรอ่านฉลากให้ดี บางยี่ห้อไม่มีไขมันแต่ใส่น้ำตาลแทน</p>
      </div>
    `
  },
  {
    id: 3,
    title: 'วิธีเลิกกินหวาน ทำง่ายๆ ไม่ฝืนตัวเอง',
    category: 'health',
    date: '2024-02-17',
    author: 'CalDee Team',
    image: 'assets/img/img_023.jpg',
    content: `
      <div class="modal-text">
        <p>อาการติดหวานสามารถค่อยๆ ลดลงได้โดยไม่ต้องหักดิบครับ ลองใช้วิธีเหล่านี้ดู:</p>
        <ul>
          <li><strong>ลดระดับความหวานลงทีละสเต็ป:</strong> จากหวาน 100% ลอง 75% แล้วค่อยๆ ลดลง</li>
          <li><strong>ดื่มน้ำเปล่าให้มากขึ้น:</strong> บางครั้งร่างกายโหยหวานเพราะขาดน้ำ</li>
          <li><strong>หาผลไม้ทดแทน:</strong> กินผลไม้แทนขนมหวานเพื่อได้ไฟเบอร์</li>
        </ul>
      </div>
    `
  }
];

function getCategoryName(category) {
  const categories = {
    health: 'สุขภาพ',
    diet: 'การลดน้ำหนัก',
    nutrition: 'โภชนาการ',
    recipe: 'สูตรอาหาร'
  };
  return categories[category] || category;
}

function formatDate(dateString) {
  const date = new Date(dateString);
  const options = { year: 'numeric', month: 'long', day: 'numeric' };
  return date.toLocaleDateString('th-TH', options);
}

function openModal(postId) {
  const post = indexArticles.find(p => p.id === Number(postId));
  if (!post) return;

  const modalBody = document.getElementById('modalBody');
  if (!modalBody) return;

  modalBody.innerHTML = `
    <h2>${post.title}</h2>
    <div class="modal-meta">
      <span class="modal-badge">${getCategoryName(post.category)}</span>
      <span>${formatDate(post.date)} | ${post.author}</span>
    </div>
    <img src="${post.image}" alt="${post.title}">
    ${post.content}
    <div class="modal-actions">
      <a class="modal-readmore" href="blog.php?post=${post.id}">อ่านเพิ่มเติมที่หน้าบทความ →</a>
    </div>
  `;

  const modal = document.getElementById('articleModal');
  if (modal) modal.style.display = 'block';
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  const modal = document.getElementById('articleModal');
  if (modal) modal.style.display = 'none';
  document.body.style.overflow = 'auto';
}

function initializeIndexArticleModal() {
  document.querySelectorAll('.js-index-open-article').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      openModal(link.dataset.postId);
    });
  });

  window.addEventListener('click', event => {
    const modal = document.getElementById('articleModal');
    if (event.target === modal) closeModal();
  });

  window.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeIndexArticleModal);
} else {
  initializeIndexArticleModal();
}

