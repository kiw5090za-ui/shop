<template>
  <div class="register-wrapper">
    <div class="register-container">
      <form @submit.prevent="registerUser" class="register-form">
        <h2 class="form-title">สร้างบัญชีใหม่</h2>
        <p class="form-subtitle">กรอกข้อมูลเพื่อสมัครสมาชิก</p>

        <div v-if="errorMessage" class="error-message">
          {{ errorMessage }}
        </div>

        <div class="input-group">
          <label for="name" class="input-label">ชื่อ-นามสกุล</label>
          <input
            type="text"
            id="name"
            v-model="name"
            class="input-field"
            placeholder="ชื่อ-นามสกุลของคุณ"
            required
          />
        </div>
        
        <div class="input-group">
          <label for="email" class="input-label">อีเมล</label>
          <input
            type="email"
            id="email"
            v-model="email"
            class="input-field"
            placeholder="เช่น user@example.com"
            required
          />
        </div>

        <div class="input-group">
          <label for="password" class="input-label">รหัสผ่าน</label>
          <input
            type="password"
            id="password"
            v-model="password"
            class="input-field"
            placeholder="••••••••"
            required
          />
        </div>

        <div class="input-group">
          <label for="confirmPassword" class="input-label">ยืนยันรหัสผ่าน</label>
          <input
            type="password"
            id="confirmPassword"
            v-model="confirmPassword"
            class="input-field"
            placeholder="••••••••"
            required
          />
        </div>

        <button type="submit" class="register-btn">
          สมัครสมาชิก
          <span class="icon-arrow">→</span>
        </button>

        <div class="links">
          <a href="#" class="link-item">มีบัญชีอยู่แล้ว? เข้าสู่ระบบ</a>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Register',
  data() {
    return {
      name: '',
      email: '',
      password: '',
      confirmPassword: '',
      errorMessage: '',
    };
  },
  methods: {
    registerUser() {
      // 1. ตรวจสอบว่ากรอกข้อมูลครบถ้วนหรือไม่
      if (!this.name || !this.email || !this.password || !this.confirmPassword) {
        this.errorMessage = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        return;
      }

      // 2. ตรวจสอบว่ารหัสผ่านและยืนยันรหัสผ่านตรงกันหรือไม่
      if (this.password !== this.confirmPassword) {
        this.errorMessage = 'รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน';
        return;
      }
      
      // 3. ตรวจสอบความซับซ้อนของรหัสผ่าน (เพิ่มได้ตามต้องการ)
      if (this.password.length < 6) {
        this.errorMessage = 'รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร';
        return;
      }

      // 4. ล้างข้อความผิดพลาดเดิมหากผ่านการตรวจสอบ
      this.errorMessage = '';

      // --- ส่วนนี้คือจุดที่ควรจะเรียก API เพื่อส่งข้อมูลไปสมัครสมาชิกที่เซิร์ฟเวอร์ ---
      console.log('ข้อมูลผู้ใช้ใหม่:', {
        name: this.name,
        email: this.email,
        password: this.password,
      });

      // ตัวอย่างการจำลองการทำงานสำเร็จ
      alert('สมัครสมาชิกสำเร็จ!');
      console.log('สมัครสมาชิกสำเร็จ!');
      
      // หลังจากสมัครสำเร็จ สามารถ Redirect ไปยังหน้า Login หรือหน้าแรกได้
      // เช่น: this.$router.push('/login');
    },
  },
};
</script>

<style scoped>
/* การจัดรูปแบบและดีไซน์ทั้งหมดเหมือนกับหน้า Sign-in เพื่อความสอดคล้องกัน */
.register-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
  padding: 20px;
  box-sizing: border-box;
}

.register-container {
  background-color: #ffffff;
  padding: 45px 50px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  width: 100%;
  max-width: 450px;
  transition: transform 0.3s ease;
}

.register-container:hover {
  transform: translateY(-5px);
}

.form-title {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 10px;
  font-size: 28px;
  font-weight: bold;
}

.form-subtitle {
  text-align: center;
  color: #7f8c8d;
  margin-bottom: 30px;
  font-size: 16px;
}

.input-group {
  margin-bottom: 25px;
}

.input-label {
  display: block;
  margin-bottom: 10px;
  color: #34495e;
  font-size: 15px;
  font-weight: 600;
}

.input-field {
  width: 100%;
  padding: 14px;
  border: 1px solid #dcdfe6;
  border-radius: 8px;
  box-sizing: border-box;
  font-size: 16px;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.input-field:focus {
  border-color: #fdfdfd;
  box-shadow: 0 0 0 3px rgba(246, 246, 247, 0.25);
  outline: none;
}

.register-btn {
  width: 100%;
  padding: 14px;
  border: none;
  background-color: #2ecc71; /* เปลี่ยนสีปุ่มเป็นสีเขียว */
  color: white;
  border-radius: 8px;
  font-size: 17px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 15px;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.register-btn:hover {
  background-color: #27ae60;
  transform: translateY(-2px);
}

.register-btn .icon-arrow {
  margin-left: 10px;
  font-size: 18px;
}

.links {
  text-align: center;
  margin-top: 30px;
  font-size: 14px;
}

.link-item {
  color: #000000;
  text-decoration: none;
  transition: color 0.3s ease;
}

.link-item:hover {
  color: #000000;
  text-decoration: underline;
}

.link-separator {
  color: #bdc3c7;
  margin: 0 12px;
}

.error-message {
  color: #e74c3c;
  background-color: #fce7e6;
  border: 1px solid #e74c3c;
  padding: 12px;
  margin-bottom: 20px;
  border-radius: 6px;
  text-align: center;
  font-size: 14px;
}

@media (max-width: 600px) {
  .register-container {
    padding: 30px 25px;
    margin: 15px;
  }
  .form-title {
    font-size: 24px;
  }
  .form-subtitle {
    font-size: 14px;
  }
  .input-label,
  .input-field,
  .register-btn,
  .links {
    font-size: 14px;
  }
}
</style>