<template>
  <div class="contact-us-container">
    <header class="contact-header">
      <h1>ติดต่อเรา</h1>
      <p>มีคำถามเกี่ยวกับรองเท้า หรือต้องการความช่วยเหลือ? ติดต่อเราได้เลย!</p>
    </header>

    <div class="contact-content">
      <div class="contact-info">
        <h2>ข้อมูลร้าน DinoShop</h2>
        <p>
          <strong><i class="icon">📍</i> ที่อยู่:</strong><br>
          123 ถนนสุขุมวิท แขวงคลองเตยเหนือ เขตวัฒนา กรุงเทพมหานคร 10110
        </p>
        <p>
          <strong><i class="icon">📞</i> โทรศัพท์:</strong><br>
          <a href="tel:0812345678">095-419-0266</a>
        </p>
        <p>
          <strong><i class="icon">✉️</i> อีเมล:</strong><br>
          <a href="mailto:contact@geminikicks.com">kiw5090za@gmail.com</a>
        </p>
        <p>
          <strong><i class="icon">⏰</i> เวลาทำการ:</strong><br>
          วันจันทร์ - วันศุกร์: 10:00 - 20:00 น.<br>
          วันเสาร์ - วันอาทิตย์: 11:00 - 19:00 น.
        </p>

      </div>

      <div class="contact-form-wrapper">
        <h2>ส่งข้อความถึงเรา</h2>
        <form @submit.prevent="handleSubmit">
          <div class="form-group">
            <label for="name">ชื่อ-นามสกุล</label>
            <input type="text" id="name" v-model="form.name" required placeholder="กรอกชื่อของคุณ">
          </div>
          <div class="form-group">
            <label for="email">อีเมล</label>
            <input type="email" id="email" v-model="form.email" required placeholder="you@example.com">
          </div>
          <div class="form-group">
            <label for="subject">หัวข้อ</label>
            <input type="text" id="subject" v-model="form.subject" required placeholder="เช่น สอบถามสินค้า, ติดตามสถานะ">
          </div>
          <div class="form-group">
            <label for="message">ข้อความ</label>
            <textarea id="message" rows="6" v-model="form.message" required placeholder="เขียนข้อความของคุณที่นี่..."></textarea>
          </div>
          <button type="submit" class="submit-btn">ส่งข้อความ</button>
        </form>
      </div>
    </div>

    <div class="map-container">
      <h2>แผนที่ร้าน</h2>
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.552341994205!2d100.56372517591655!3d13.74567209669618!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e29ee109dab6e1%3A0xfd1898b83960ada5!2sTerminal%2021%20Asok!5e0!3m2!1sen!2sth!4v1725431548171!5m2!1sen!2sth"
        width="100%"
        height="450"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue';

// ใช้ reactive สำหรับ object ที่มีหลาย property
const form = reactive({
  name: '',
  email: '',
  subject: '',
  message: ''
});

const handleSubmit = () => {
  // ในโปรเจกต์จริง ส่วนนี้คือส่วนที่จะส่งข้อมูลไปยัง Backend (Server)
  // เช่นการใช้ Axios หรือ Fetch API
  console.log('ข้อมูลฟอร์มที่ต้องการส่ง:', form);
  
  // แสดง alert เพื่อให้ผู้ใช้รู้ว่าส่งสำเร็จ (ตัวอย่าง)
  alert(`ขอบคุณ คุณ ${form.name} สำหรับข้อความ! \nเราจะติดต่อกลับไปที่อีเมล ${form.email} โดยเร็วที่สุด`);

  // ล้างข้อมูลในฟอร์มหลังจากส่งสำเร็จ
  form.name = '';
  form.email = '';
  form.subject = '';
  form.message = '';
};
</script>

<style scoped>
/* ใช้ scoped เพื่อให้สไตล์มีผลกับ Component นี้เท่านั้น */

.contact-us-container {
  max-width: 1200px;
  margin: 2rem auto;
  padding: 1rem 2rem;
  font-family: 'Sarabun', sans-serif; /* แนะนำให้ใช้ Font ภาษาไทย */
  color: #333;
}

.contact-header {
  text-align: center;
  margin-bottom: 3rem;
}

.contact-header h1 {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
  color: #1a1a1a;
}

.contact-header p {
  font-size: 1.1rem;
  color: #666;
}

.contact-content {
  display: flex;
  flex-wrap: wrap;
  gap: 3rem;
  margin-bottom: 3rem;
}

.contact-info,
.contact-form-wrapper {
  flex: 1;
  min-width: 300px;
}

.contact-info h2,
.contact-form-wrapper h2 {
  font-size: 1.8rem;
  margin-bottom: 1.5rem;
  border-bottom: 2px solid #007bff;
  padding-bottom: 0.5rem;
  color: #0056b3;
}

.contact-info p {
  line-height: 1.8;
  margin-bottom: 1.2rem;
  font-size: 1rem;
}

.contact-info strong {
  color: #1a1a1a;
}

.contact-info a {
  color: #007bff;
  text-decoration: none;
}

.contact-info a:hover {
  text-decoration: underline;
}

.social-media {
  margin-top: 2rem;
}

.social-media h3 {
  margin-bottom: 1rem;
}

.social-media a {
  display: inline-block;
  margin-right: 1rem;
  padding: 0.5rem 1rem;
  border: 1px solid #ddd;
  border-radius: 5px;
  color: #333;
  transition: background-color 0.3s, color 0.3s;
}

.social-media a:hover {
  background-color: #007bff;
  color: #fff;
  text-decoration: none;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 600;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 0.8rem;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 1rem;
  font-family: 'Sarabun', sans-serif;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #007bff;
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
}

.submit-btn {
  display: block;
  width: 100%;
  padding: 0.9rem;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 1.1rem;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.submit-btn:hover {
  background-color: #0056b3;
}

.map-container {
  margin-top: 3rem;
  text-align: center;
}

.map-container h2 {
  margin-bottom: 1.5rem;
}

.map-container iframe {
  border-radius: 8px;
}


/* สำหรับหน้าจอขนาดเล็ก */
@media (max-width: 768px) {
  .contact-content {
    flex-direction: column;
    gap: 2rem;
  }
}

</style>