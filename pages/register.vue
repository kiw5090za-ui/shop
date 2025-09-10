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
          <input type="text" id="name" v-model="name" class="input-field" placeholder="ชื่อ-นามสกุลของคุณ" required />
        </div>
        <div class="input-group">
          <label for="email" class="input-label">อีเมล</label>
          <input type="email" id="email" v-model="email" class="input-field" placeholder="you@example.com" required />
        </div>
        <div class="input-group">
          <label for="password" class="input-label">รหัสผ่าน</label>
          <input type="password" id="password" v-model="password" class="input-field" placeholder="••••••••" required />
        </div>
        <div class="input-group">
          <label for="confirmPassword" class="input-label">ยืนยันรหัสผ่าน</label>
          <input type="password" id="confirmPassword" v-model="confirmPassword" class="input-field" placeholder="••••••••" required />
        </div>
        <button type="submit" class="register-btn">สมัครสมาชิก <span class="icon-arrow">→</span></button>
        <div class="links">
          <span class="link-item">ถ้ามีบัญชีอยู่แล้ว? </span>
          <NuxtLink to="/login" class="login-link">เข้าสู่ระบบ</NuxtLink>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Register',
  data() {
    return { name: '', email: '', password: '', confirmPassword: '', errorMessage: '' };
  },
  methods: {
    async registerUser() {
      if (!this.name || !this.email || !this.password || !this.confirmPassword) {
        this.errorMessage = 'กรุณากรอกข้อมูลให้ครบถ้วน';
        return;
      }
      if (this.password !== this.confirmPassword) {
        this.errorMessage = 'รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน';
        return;
      }
      this.errorMessage = '';
      const nameParts = this.name.trim().split(' ').filter(n => n);
      const firstName = nameParts[0] || '';
      const lastName = nameParts.slice(1).join(' ');
      try {
        const response = await this.$axios.post('/register.php', {
          first_name: firstName,
          last_name: lastName,
          email: this.email,
          password: this.password,
        });
        alert(response.data.message);
        this.$router.push('/login');
      } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
          this.errorMessage = error.response.data.message;
        } else {
          this.errorMessage = 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้';
          console.error('Registration Error:', error);
        }
      }
    },
  },
};
</script>

<style scoped>
/* พื้นหลังและจัดตำแหน่ง */
.register-wrapper {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #f0f2f5 0%, #e0e5ec 100%); /* สีพื้นหลังอ่อนๆ */
  padding: 20px;
}

.register-container {
  background: #ffffff;
  padding: 2.5rem 2rem;
  border-radius: 1.5rem; /* ขอบโค้งมน */
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); /* เงาที่ลึกขึ้น */
  width: 100%;
  max-width: 400px; /* จำกัดความกว้าง */
  display: flex;
  flex-direction: column;
  gap: 1.5rem; /* ระยะห่างระหว่างองค์ประกอบ */
}

/* หัวข้อฟอร์ม */
.form-title {
  text-align: center;
  color: #333; /* สีเข้มขึ้น */
  margin-bottom: 0.5rem;
  font-weight: 700; /* ตัวหนาขึ้น */
  font-size: 2.2rem; /* ขนาดใหญ่ขึ้น */
}

.form-subtitle {
  text-align: center;
  color: #666; /* สีเทาอ่อน */
  margin-bottom: 1.5rem;
  font-size: 1rem;
}

/* กลุ่ม Input */
.input-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.input-label {
  color: #555;
  font-weight: 600;
  font-size: 0.95rem;
}

.input-field {
  padding: 0.9rem 1.2rem;
  border: 1px solid #ddd; /* ขอบอ่อนลง */
  border-radius: 0.75rem; /* ขอบโค้งมนขึ้น */
  outline: none;
  font-size: 1.05rem;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
  width: 100%;
  box-sizing: border-box; /* รวม padding ในความกว้าง */
}

.input-field:focus {
  border-color: #007bff; /* สีขอบเมื่อ focus */
  box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2); /* เงารอบ input เมื่อ focus */
}

/* ปุ่มสมัครสมาชิก */
.register-btn {
  background: linear-gradient(90deg, #007bff 0%, #0056b3 100%); /* โทนสีน้ำเงิน */
  color: #ffffff;
  border: none;
  border-radius: 0.75rem;
  padding: 1rem;
  font-size: 1.2rem;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
}

.register-btn:hover {
  background: linear-gradient(90deg, #0056b3 0%, #004085 100%);
  transform: translateY(-2px); /* ยกขึ้นเล็กน้อยเมื่อ hover */
  box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
}

.icon-arrow {
  font-size: 1.3rem;
}

/* ส่วนลิงก์ด้านล่าง */
.links {
  text-align: center;
  margin-top: 1rem;
  font-size: 0.95rem;
  color: #777;
}

.login-link {
  color: #007bff;
  text-decoration: none;
  font-weight: 600;
  transition: color 0.3s ease;
}

.login-link:hover {
  color: #0056b3;
  text-decoration: underline;
}

/* ข้อความ Error */
.error-message {
  color: #dc3545; /* สีแดงสำหรับ Error */
  background-color: #f8d7da; /* พื้นหลังอ่อนๆ */
  border: 1px solid #f5c6cb;
  padding: 12px 15px;
  margin-bottom: 1rem;
  border-radius: 0.75rem;
  text-align: center;
  font-size: 0.95rem;
  font-weight: 500;
}

/* Responsive ปรับขนาดเล็ก */
@media (max-width: 600px) {
  .register-container {
    padding: 1.5rem 1rem;
    margin: 10px;
  }
  .form-title {
    font-size: 1.8rem;
  }
  .register-btn {
    font-size: 1.05rem;
    padding: 0.8rem;
  }
}
</style>