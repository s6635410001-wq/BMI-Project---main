// ฐานข้อมูลบทความ
const blogPosts = [
    {
        id: 1,
        title: 'เคล็ดลับหุ่นสวย 2:1:1',
        excerpt: 'อาหารลดน้ำหนักมีหลายรูปแบบ ไม่ว่าจะเป็นการกินแบบ IF หรือการกินแบบ 2 : 1 : 1 แต่ละคนก็จะมีวิธีการควบคุมน้ำหนักที่แตกต่างกัน...',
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
        `,
        category: 'diet',
        date: '2024-02-19',
        author: 'CalDee Team',
        image: 'assets/img/img_021.jpg'
    },
    {
        id: 2,
        title: 'โยเกิร์ตแต่ละแบบ ต่างกันยังไง?',
        excerpt: 'ต่างทั้งเนื้อ รสชาติ และ… แคลอรี่! มาเรียนรู้ความแตกต่างของโยเกิร์ตแต่ละประเภท...',
        content: `
            <div class="modal-text">
                <p>เมื่อเดินเข้าซูเปอร์มาร์เก็ต โยเกิร์ตมีให้เลือกเป็นสิบๆ แบบตู้แช่ แต่ทราบไหมครับว่าถ้าคุณกำลังคุมน้ำหนัก การเลือกโยเกิร์ตให้ถูกประเภทมีความสำคัญมาก</p>
                <h4>1. โยเกิร์ตธรรมดา (Regular Yogurt)</h4>
                <p>มีเนื้อเหลว มีน้ำตาลและผลไม้ผสมอยู่มาก (รสสตรอเบอร์รี่, วุ้นมะพร้าว ฯลฯ) มักจะมีน้ำตาลแฝงถึง 12-20 กรัม ควรระวังหากอยู่ในช่วงไดเอท!</p>
                <h4>2. กรีกโยเกิร์ต (Greek Yogurt)</h4>
                <p>คือการนำโยเกิร์ตธรรมดามากรองเอาน้ำเวย์ออก ทำให้เนื้อแน่น หนึบ <strong>มีโปรตีนสูงกว่าปกติถึง 2 เท่า</strong> และคาร์บน้อยกว่า เหมาะมากในการนำมาเป็นของว่าง หรือทาขนมปังแทนเนย</p>
                <h4>3. โยเกิร์ตสูตรไม่มีไขมัน/น้ำตาล (0% Fat/Sugar)</h4>
                <p>ต้องอ่านฉลากให้ดี บางยี่ห้อไม่มีไขมันจริง แต่ใส่น้ำตาลแทน! หรือไม่มีน้ำตาล แต่ใส่สารให้ความหวานแทน ซึ่งอาจกระตุ้นให้หิวได้</p>
                <p><strong>แนะนำ:</strong> หากต้องการลดน้ำหนักแบบได้ผลที่สุด ให้เลือก "กรีกโยเกิร์ตรสธรรมชาติ" กินคู่กับผลไม้สดหรือถั่ว รับรองว่าอิ่มนานและได้โปรตีนเต็มๆ ครับ</p>
            </div>
        `,
        category: 'nutrition',
        date: '2024-02-18',
        author: 'CalDee Team',
        image: 'assets/img/img_022.jpg'
    },
    {
        id: 3,
        title: 'วิธีเลิกกินหวาน ทำง่ายๆ ไม่ฝืนตัวเอง',
        excerpt: 'สำหรับใครที่ติดกินหวานจนเป็นนิสัยก็อย่ากังวลไป วันนี้ calforlife มี 8 วิธีเลิกกินหวานง่าย ๆ...',
        content: `
            <div class="modal-text">
                <p>คุณเป็นคนหนึ่งที่พอถึงช่วงบ่ายต้องมีชาไข่มุก หรือน้ำผลไม้หวานๆ หรือเปล่า? อาการติดหวานสามารถค่อยๆ ลดลงได้โดยไม่ต้องหักดิบครับ ลองใช้วิธีเหล่านี้ดู:</p>
                <ul>
                    <li><strong>ลดระดับความหวานลงทีละสเต็ป:</strong> จากปกติสั่งหวาน 100% ลองสั่ง 75% ก่อนในสัปดาห์แรก แล้วค่อยๆ ลดเป็น 50% หรือทำจนชินความจืด</li>
                    <li><strong>ดื่มน้ำเปล่าให้มากขึ้น:</strong> หลายครั้งที่ร่างกายโหยของหวาน เพราะร่างกาย "ขาดน้ำ" หยิบแก้วน้ำมาจิบก่อนเลย</li>
                    <li><strong>หาผลไม้ทดแทน:</strong> เมื่อรู้สึกอยากของหวาน ให้กินแอปเปิ้ล กล้วย หรือผลไม้รสหวานอมเปรี้ยวแทนขนมเค้ก คุณจะได้ไฟเบอร์ทำให้อิ่มท้องด้วย</li>
                    <li><strong>เลี่ยงการเก็บขนมในบ้าน:</strong> ถ้าไม่มีของกินล่อตาล่อใจ โอกาสที่จะหยิบกินก็น้อยลงตามสัญชาตญาณ</li>
                </ul>
                <p>การเลิกติดหวาน อาจใช้เวลา 2-3 สัปดาห์ ในการให้ลิ้นปรับสภาพ หากผ่านช่วงแรกไปได้ ร่างกายจะมีความต้านทานน้ำตาลได้เองครับ</p>
            </div>
        `,
        category: 'health',
        date: '2024-02-17',
        author: 'CalDee Team',
        image: 'assets/img/img_023.jpg'
    },
    {
        id: 4,
        title: 'ปลาแซลมอน - อาหารสุดยอดสำหรับสุขภาพ',
        excerpt: 'ปลาแซลมอนเต็มไปด้วยโอเมก้า 3 และโปรตีนคุณภาพสูง เหมาะสำหรับการลดน้ำหนักและสุขภาพ...',
        content: `
            <div class="modal-text">
                <p>ปลาแซลมอน ไม่ได้มีดีแค่รสชาติที่อร่อยนุ่มลิ้น แต่ยังจัดเป็น Superfood ที่แนะนำให้ทานเป็นประจำ</p>
                <h4>ประโยชน์ที่ร่างกายได้รับ</h4>
                <ul>
                    <li><strong>กรดไขมันโอเมก้า 3 สูง:</strong> เป็นไขมันดีที่ร่างกายสร้างเองไม่ได้ ช่วยลดการอักเสบ ป้องกันโรคหัวใจ และบำรุงสมอง</li>
                    <li><strong>ขุมทรัพย์โปรตีน:</strong> แซลมอน 100 กรัม ให้โปรตีนสูงถึง 20-22 กรัม แต่ไม่มีคาร์โบไฮเดรตเลย เหมาะกับการสร้างกล้ามและเสริมการเผาผลาญ</li>
                    <li><strong>ลดความเสี่ยงซึมเศร้าอารมณ์ดิ่ง:</strong> สารอาหารและโอเมก้าในปลาช่วยปรับสมดุลสื่อประสาท ลดความตึงเครียดได้ดีเยี่ยม</li>
                </ul>
                <p><strong>วิธีกินที่ดีที่สุด:</strong> เพื่อไม่ให้รับแคลอรีเกิน แนะนำให้นำไป อบ ย่าง นึ่ง หรือทำสเต็กย่างบนกระทะโดยไม่ใช้น้ำมัน (ปลาแซลมอนมีน้ำมันธรรมชาติเยอะอยู่แล้ว) และเลี่ยงซอสหวานๆ นะครับ</p>
            </div>
        `,
        category: 'nutrition',
        date: '2024-02-16',
        author: 'CalDee Team',
        image: 'assets/img/img_024.jpg'
    },
    {
        id: 5,
        title: 'สูตรอาหาร: ไก่ต้มสมุนไพร',
        excerpt: 'เรียนรู้วิธีทำไก่ต้มสมุนไพรที่อร่อยและมีประโยชน์ต่อสุขภาพ พร้อมข้อมูลโภชนาการ...',
        content: `
            <div class="modal-text">
                <p>เมนูคลาสสิกที่ทำง่าย ใช้ทุนน้อย และเหมาะกับคนที่กำลังสร้างกล้ามเนื้อหรือควบคุมแคลอรี</p>
                <h4>สิ่งที่ต้องเตรียม:</h4>
                <ul>
                    <li>สันในไก่ หรือ อกไก่ (ลอกหนังออก) 300 กรัม</li>
                    <li>ตะไคร้หั่นท่อนบุบ, ข่าแว่น, ใบมะกรูดฉีก</li>
                    <li>หอมแดงบุบ 3-4 หัว</li>
                    <li>เกลือป่นเล็กน้อย และซีอิ๊วขาวสูตรลดโซเดียม 1 ช้อนชา</li>
                </ul>
                <h4>วิธีทำ:</h4>
                <ol>
                    <li>ตั้งน้ำให้เดือด ใส่ตะไคร้ ข่า ใบมะกรูด และหอมแดงลงไปต้มจนกลิ่นหอมออก</li>
                    <li>นำไก่ลงไปต้มในน้ำสมุนไพร ไม่ต้องคนบ่อยๆ รอจนไก่สุกเปลี่ยนเป็นสีขาว</li>
                    <li>ปรุงรสด้วยเกลือและซีอิ๊วขาว โรยหน้าด้วยผักชี พร้อมเสิร์ฟ</li>
                </ol>
                <p><strong>แคลอรีต่อชาม (ประมาณ):</strong> 165 kcal / โปรตีน 30g / คาร์บ 2g / ไขมัน 3g (กินคู่กับข้าวกล้องอิ่มได้ทั้งวัน!)</p>
            </div>
        `,
        category: 'recipe',
        date: '2024-02-15',
        author: 'CalDee Team',
        image: 'assets/img/img_025.jpg'
    },
    {
        id: 6,
        title: 'ผักใบเขียว - ราชินีแห่งสุขภาพ',
        excerpt: 'ผักใบเขียวเต็มไปด้วยวิตามิน แร่ธาตุ และใยอาหาร ช่วยให้ร่างกายแข็งแรง...',
        content: `
            <div class="modal-text">
                <p>ทำไมใครๆ ถึงบ่นว่าต้องกินโปรตีนคู่กับผักใบเขียว? เพราะผักใบเขียวเสมือนไม้กวาดวิเศษของร่างกาย</p>
                <h4>พลังของผักใบสีเขียวเข้ม</h4>
                <p>เช่น ผักโขม เคล(คะน้าใบหยิก) บล็อกโคลี่ ตำลึง ใบกะเพรา ล้วนเป็นมิตรแท้ของการไดเอท คุณสามารถกินได้แบบไม่อั้น เพราะมีแคลอรีต่ำมาก (ส่วนใหญ่ไม่เกิน 30 kcal ต่อ 1 ถ้วย)</p>
                <ul>
                    <li><strong>เคลียร์ลำไส้:</strong> กากใยจะช่วยพองตัวและจับของเสียในลำไส้ออกมา ทำให้ถ่ายท้องง่าย พุงยุบชัดเจน</li>
                    <li><strong>อุดมไปด้วยวิตามิน K:</strong> ช่วยบำรุงกระดูกไม่ให้เปราะบาง</li>
                    <li><strong>มีธาตุเหล็กและแคลเซียม:</strong> โดยเฉพาะผักโขม ช่วยบำรุงเลือดและผิวพรรณ</li>
                </ul>
                <p>พยายามแทรกผักลงไปในอาหารทุกมื้อ ครึ่งจานอย่างที่แนะนำในสูตร 2:1:1 จะดีที่สุดครับ</p>
            </div>
        `,
        category: 'health',
        date: '2024-02-14',
        author: 'CalDee Team',
        image: 'assets/img/img_026.jpg'
    },
    {
        id: 7,
        title: 'ไข่ - อาหารโปรตีนที่ราคาถูก',
        excerpt: 'ไข่มีโปรตีนสูงและราคาถูก เหมาะสำหรับการลดน้ำหนักและสร้างกล้ามเนื้อ...',
        content: `
            <div class="modal-text">
                <p>อาหารหลักสามัญประจำบ้านที่หยิบมาทำเมนูได้สารพัด และราคาประหยัดที่สุดในการหาโปรตีน</p>
                <p>ไข่ไก่ 1 ฟอง (เบอร์ 2) ให้โปรตีนถึง 6-7 กรัม และมีแคลอรีแค่ 70-80 kcal เท่านั้น</p>
                <h4>ไข่แดงกินได้ไหม?</h4>
                <p>หลายคนกลัวการกินไข่แดงเพราะคิดว่ามีคอเลสเตอรอลสูง แต่ความจริงแล้วคอเลสเตอรอลในอาหารมีผลต่อคอเลสเตอรอลในเลือดเราเพียงเล็กน้อยเท่านั้น นอกจากนี้ไข่แดงยังมีวิตามินบี ลูทีน และโคลีน ที่บำรุงสายตาและสมอง</p>
                <p><strong>คนปกติ/ลดน้ำหนัก:</strong> ทานได้วันละ 1-2 ฟองทั้งลูก <br><strong>คนเล่นกล้าม/ดึงไขมัน:</strong> อาจทานไข่ต้มเน้นเฉพาะไข่ขาวในจำนวนมากขึ้นได้เพราะ 1 ฟองไข่ขาวมีพลังงานแค่ 17 kcal เท่านั้น!</p>
            </div>
        `,
        category: 'nutrition',
        date: '2024-02-13',
        author: 'CalDee Team',
        image: 'assets/img/img_027.jpg'
    },
    {
        id: 8,
        title: 'วิธีคำนวณแคลอรี่ที่ถูกต้อง',
        excerpt: 'เรียนรู้วิธีคำนวณแคลอรี่ที่ถูกต้องเพื่อให้บรรลุเป้าหมายด้านสุขภาพ...',
        content: `
            <div class="modal-text">
                <p>การเข้าใจกลไก แคลอรีเข้า (In) และ แคลอรีออก (Out) คือกุญแจสำคัญ</p>
                <h4>1. ทราบ BMR และ TDEE ของตัวเอง</h4>
                <p>BMR คือพลังงานพื้นฐานเหมือนตอนเรานอนหลับ ส่วน TDEE คือบวกกิจกรรมเดินนั่งระหว่างวันแล้ว (คุณคำนวณจากแอปพลิเคชันของเราได้เลย!)</p>
                <h4>2. กฎทอง 7,700 kcal</h4>
                <p>ร่างกายมนุษย์จะสะสมไขมัน 1 กิโลกรัม ก็ต่อเมื่อกินเกิน 7,700 kcal หรือจะเผาผลาญไขมัน 1 กิโลกรัมได้ ก็ต้องตัดแคลอรี่ลงไป 7,700 kcal สะสมกัน</p>
                <h4>3. ควบคุมยังไง?</h4>
                <p>หากคุณมี TDEE = 2,000 kcal แล้วตั้งใจลดน้ำหนัก คุณแค่ต้องกินให้น้อยกว่า TDEE ประมาณ 300-500 kcal ต่อวัน (ควรกินประมาณ 1,500 kcal) เมื่อทำต่อเนื่อง 1 สัปดาห์ น้ำหนักตัวคุณจะลดลงอย่างปลอดภัยถึง 0.5 กิโลกรัม โดยไม่โยโย่แน่นอนครับ!</p>
            </div>
        `,
        category: 'diet',
        date: '2024-02-12',
        author: 'CalDee Team',
        image: 'assets/img/img_028.jpg'
    }
];

// ==========================================
// ส่วนที่ 2: ระบบจัดการการแบ่งหน้า (Pagination) และการแสดงผล
// ==========================================

// ตัวแปรสำหรับ pagination (การแบ่งหน้า)
let currentPage = 1; // หน้าปัจจุบันที่กำลังเปิดอยู่ เริ่มที่หน้า 1
const postsPerPage = 6; // จำนวนบทความที่จะแสดงต่อ 1 หน้า (หน้าละ 6 บทความ)
let filteredPosts = [...blogPosts]; // สร้างสำเนาของบทความทั้งหมดเก็บไว้ในตัวแปรนี้ เพื่อเอาไว้ใช้ตอนค้นหาหรือกรอง (จะได้ไม่กระทบข้อมูลต้นฉบับ)

// ฟังก์ชันหลักสำหรับแสดงบทความบนหน้าเว็บ
function displayBlogPosts() {
    // คำนวณหาตำแหน่งเริ่มต้นและตำแหน่งสิ้นสุดของบทความในหน้านั้นๆ
    const startIndex = (currentPage - 1) * postsPerPage;
    const endIndex = startIndex + postsPerPage;
    
    // ตัดเอาเฉพาะบทความที่จะแสดงในหน้านั้นๆ ออกมา
    const postsToDisplay = filteredPosts.slice(startIndex, endIndex);

    // ดึงอิลิเมนต์สำหรับใส่การ์ดบทความมา และล้างค่าเดิมทิ้งก่อน (เคลียร์หน้าจอ)
    const blogGrid = document.getElementById('blogGrid');
    blogGrid.innerHTML = '';

    // ถ้าไม่มีบทความที่จะแสดงเลย (เช่น ค้นหาแล้วไม่เจอ)
    if (postsToDisplay.length === 0) {
        blogGrid.innerHTML = `
            <div class="empty-state">
                <h3>ไม่พบบทความที่ตรงกัน</h3>
                <p>ลองค้นหาหรือเปลี่ยนตัวกรองใหม่</p>
            </div>
        `;
        return; // จบการทำงานฟังก์ชัน
    }

    // นำบทความที่ตัดมา (postsToDisplay) มาวนลูปสร้างเป็น HTML ทีละการ์ด
    postsToDisplay.forEach(post => {
        const html = `
            <div class="blog-card">
                <img src="${post.image}" alt="${post.title}" class="blog-image">
                <div class="blog-content">
                    <span class="blog-category">${getCategoryName(post.category)}</span>
                    <div class="blog-date">${formatDate(post.date)}</div>
                    <h3>${post.title}</h3>
                    <p class="blog-excerpt">${post.excerpt}</p>
                    <div class="blog-footer">
                        <span class="blog-author">โดย ${post.author}</span>
                        <!-- เมื่อคลิกปุ่มนี้ จะเรียกฟังก์ชัน openModal พร้อมส่ง id ของบทความไปให้ -->
                        <a href="javascript:void(0)" class="read-more-btn" onclick="openModal(${post.id})">อ่านเพิ่มเติม →</a>
                    </div>
                </div>
            </div>
        `;
        blogGrid.innerHTML += html; // นำ HTML ของการ์ดที่ได้ไปต่อท้ายในตารางบทความ
    });

    // เรียกฟังก์ชันอัปเดตปุ่มตัวเลขหน้า (Pagination) ให้ตรงกับจำนวนข้อมูล
    updatePagination();
}

// ฟังก์ชันแปลงชื่อหมวดหมู่ภาษาอังกฤษให้เป็นภาษาไทย
function getCategoryName(category) {
    const categories = {
        health: 'สุขภาพ',
        diet: 'การลดน้ำหนัก',
        nutrition: 'โภชนาการ',
        recipe: 'สูตรอาหาร'
    };
    return categories[category] || category; // ถ้ามีในระบบให้แปล ถ้าไม่มีคืนค่าเดิม
}

// ฟังก์ชันจัดรูปแบบวันที่ให้อ่านง่าย (แปลงเป็นภาษาไทย)
function formatDate(dateString) {
    const date = new Date(dateString); // สร้าง Object วันที่จากข้อความ
    // กำหนดรูปแบบให้แสดง ปีเป็นตัวเลข เดือนเป็นตัวหนังสือแบบเต็ม และวันเป็นตัวเลข
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('th-TH', options); // ใช้ภาษา 'th-TH' (ไทย)
}

// ฟังก์ชันอัปเดตปุ่มตัวเลขหน้า (1, 2, 3...)
function updatePagination() {
    // คำนวณจำนวนหน้าทั้งหมด (จำนวนบทความทั้งหมด หารด้วย จำนวนบทความต่อหน้า ปัดเศษขึ้น)
    const totalPages = Math.ceil(filteredPosts.length / postsPerPage);
    const pageNumbers = document.getElementById('pageNumbers');
    pageNumbers.innerHTML = ''; // ล้างปุ่มตัวเลขเดิมออก

    // วนลูปสร้างปุ่มตัวเลขตามจำนวนหน้าที่มี
    for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement('button');
        // ถ้าปุ่มไหนตรงกับหน้าปัจจุบัน ให้ใส่คลาส active (เพื่อไฮไลต์ปุ่ม)
        btn.className = `page-number ${i === currentPage ? 'active' : ''}`;
        btn.textContent = i;
        
        // ดักจับการคลิกที่ปุ่มตัวเลข
        btn.addEventListener('click', () => {
            currentPage = i; // เปลี่ยนหน้าปัจจุบันเป็นหน้าที่คลิก
            displayBlogPosts(); // เรียกแสดงบทความใหม่
            window.scrollTo({ top: 0, behavior: 'smooth' }); // เลื่อนหน้าจอกลับขึ้นไปด้านบนสุดแบบนุ่มนวล
        });
        pageNumbers.appendChild(btn); // นำปุ่มที่สร้างเสร็จไปใส่ในหน้าเว็บ
    }

    // จัดการเปิด/ปิดการทำงานของปุ่ม "ก่อนหน้า" และ "ถัดไป"
    // ถ้าอยู่หน้า 1 ให้ปิดปุ่ม "ก่อนหน้า" (disabled = true)
    document.querySelector('.prev-page').disabled = currentPage === 1;
    // ถ้าอยู่หน้าสุดท้าย ให้ปิดปุ่ม "ถัดไป" (disabled = true)
    document.querySelector('.next-page').disabled = currentPage === totalPages;
}

// ฟังก์ชันค้นหาบทความ (กรองตามคำค้น)
function filterBySearch(query) {
    const searchTerm = query.toLowerCase(); // แปลงคำค้นหาเป็นพิมพ์เล็ก
    // กรองหาบทความที่มีคำค้นอยู่ใน "ชื่อเรื่อง" หรือ "คำโปรย"
    filteredPosts = blogPosts.filter(post =>
        post.title.toLowerCase().includes(searchTerm) ||
        post.excerpt.toLowerCase().includes(searchTerm)
    );
    currentPage = 1; // เมื่อค้นหาใหม่ ให้กลับไปเริ่มที่หน้า 1 เสมอ
    displayBlogPosts(); // อัปเดตแสดงผล
}

// ฟังก์ชันกรองตามหมวดหมู่
function filterByCategory(category) {
    if (category === '') {
        // ถ้าเลือก 'ทั้งหมด' ให้ดึงข้อมูลต้นฉบับมาทั้งหมด
        filteredPosts = [...blogPosts];
    } else {
        // ถ้าเลือกหมวดหมู่เฉพาะ ให้กรองเอาเฉพาะบทความที่มีหมวดหมู่ตรงกัน
        filteredPosts = blogPosts.filter(post => post.category === category);
    }
    currentPage = 1; // เมื่อเลือกหมวดหมู่ใหม่ ให้กลับไปเริ่มที่หน้า 1 เสมอ
    displayBlogPosts(); // อัปเดตแสดงผล
}

// Event Listeners: รอให้โหลด HTML หน้าเว็บเสร็จก่อนแล้วค่อยเริ่มผูกคำสั่งต่างๆ
document.addEventListener('DOMContentLoaded', () => {
    // 1. ดักจับการพิมพ์ในช่องค้นหา
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            filterBySearch(e.target.value); // ส่งข้อความที่พิมพ์ไปให้ฟังก์ชันค้นหา
        });
    }

    // 2. ดักจับการเปลี่ยนหมวดหมู่ใน Dropdown
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', (e) => {
            filterByCategory(e.target.value); // ส่งค่าหมวดหมู่ไปให้ฟังก์ชันกรอง
        });
    }

    // 3. จัดการปุ่ม "ก่อนหน้า" (Prev)
    const prevBtn = document.querySelector('.prev-page');
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) { // ถ้ายังไม่ถึงหน้าแรกสุด
                currentPage--; // ลดหน้าลง 1
                displayBlogPosts(); // อัปเดตการแสดงผล
                window.scrollTo({ top: 0, behavior: 'smooth' }); // เลื่อนขึ้นบนสุด
            }
        });
    }

    // 4. จัดการปุ่ม "ถัดไป" (Next)
    const nextBtn = document.querySelector('.next-page');
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredPosts.length / postsPerPage);
            if (currentPage < totalPages) { // ถ้ายังไม่ถึงหน้าสุดท้าย
                currentPage++; // เพิ่มหน้าขึ้น 1
                displayBlogPosts(); // อัปเดตการแสดงผล
                window.scrollTo({ top: 0, behavior: 'smooth' }); // เลื่อนขึ้นบนสุด
            }
        });
    }

    // แสดงบทความตอนโหลดหน้าเว็บครั้งแรก
    displayBlogPosts();

    // 5. รองรับการเปิดบทความอัตโนมัติจาก URL (เช่น blog.php?post=1)
    // หากมี ?post=xx ต่อท้าย URL จะเปิดหน้าต่างบทความนั้นให้ทันที
    const params = new URLSearchParams(window.location.search);
    const postIdFromQuery = Number(params.get('post'));
    if (postIdFromQuery) {
        openModal(postIdFromQuery);
    }
});

// ==========================================
// ส่วนที่ 3: ระบบ Modal (หน้าต่าง Pop-up แสดงเนื้อหาบทความเต็ม)
// ==========================================

// ฟังก์ชันเปิด Modal พร้อมโหลดเนื้อหาบทความตาม ID
function openModal(postId) {
    // ค้นหาข้อมูลบทความจาก Database โดยดูว่า id ตรงกับที่ขอมาหรือไม่
    const post = blogPosts.find(p => p.id === postId);
    if (!post) return; // ถ้าไม่เจอบทความให้หยุดการทำงาน

    const modalBody = document.getElementById('modalBody');
    // ประกอบ HTML สำหรับแสดงรายละเอียดบทความเต็มๆ
    modalBody.innerHTML = `
        <h2>${post.title}</h2>
        <div class="modal-meta">
            <span style="background-color: var(--primary-color); color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem; margin-right: 10px;">${getCategoryName(post.category)}</span>
            <span>${formatDate(post.date)} | ${post.author}</span>
        </div>
        <img src="${post.image}" alt="${post.title}">
        ${post.content}
    `;

    // สั่งให้กล่อง Modal แสดงขึ้นมา (เปลี่ยนจาก display: none เป็น block)
    document.getElementById('articleModal').style.display = 'block';
    // ปิดไม่ให้สามารถเลื่อนสกอร์เมาส์ในหน้าหลัก (ฉากหลัง) ได้ขณะที่เปิด Modal อยู่
    document.body.style.overflow = 'hidden'; 
}

// ฟังก์ชันปิด Modal
function closeModal() {
    // ซ่อนกล่อง Modal
    document.getElementById('articleModal').style.display = 'none';
    // คืนค่าให้หน้าหลักสามารถเลื่อนสกอร์เมาส์ได้ตามปกติ
    document.body.style.overflow = 'auto';
}

// ดักจับการคลิกนอกกรอบเนื้อหา Modal
window.onclick = function(event) {
    const modal = document.getElementById('articleModal');
    // ถ้าผู้ใช้คลิกโดนพื้นที่สีดำทะมึนรอบๆ (ตัว Modal) ไม่ใช่ตัวเนื้อหา ให้ทำการปิด Modal ทันที
    if (event.target == modal) {
        closeModal();
    }
}
