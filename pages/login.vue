<template>
    <div class="login-container">
        <form class="login-form" @submit.prevent="onLogin">
            <h2 class="title">เข้าสู่ระบบ</h2>

            <div v-if="errorMessage" class="error-message">
              {{ errorMessage }}
            </div>

            <div class="input-group">
                <label for="username">อีเมล</label>
                <input
                    id="username"
                    v-model="username"
                    type="email"
                    placeholder="กรอกอีเมลของคุณ"
                    required
                />
            </div>
            <div class="input-group">
                <label for="password">รหัสผ่าน</label>
                <input
                    id="password"
                    v-model="password"
                    type="password"
                    placeholder="กรอกรหัสผ่าน"
                    required
                />
            </div>
            <button class="login-btn" type="submit">ล็อคอิน</button>
            <div class="links">
                <span class="link-item">ยังไม่มีบัญชี? </span>
                <NuxtLink to="/register" class="login-link">สมัครสมาชิก</NuxtLink>
            </div>
        </form>
    </div>
</template>

<script>
export default {
  data() {
    return {
      username: '',
      password: '',
      errorMessage: ''
    };
  },
  methods: {
    async onLogin() {
      this.errorMessage = '';
      try {
        const response = await this.$axios.post('/login.php', {
          username: this.username,
          password: this.password
        });

        alert(response.data.message);
        
        const user = response.data.user;
        
        // ตรวจสอบว่าเป็นแอดมินหรือไม่
        if (user && user.is_admin == 1) {
          // ถ้าเป็นแอดมิน ให้เก็บข้อมูลใน localStorage ชื่อ admin
          localStorage.setItem('admin', JSON.stringify(user));
          // และส่งไปหน้าจัดการออเดอร์
          this.$router.push('/admin/orders');
        } else {
          // ถ้าเป็นผู้ใช้ทั่วไป
          localStorage.setItem('user', JSON.stringify(user));
          this.$router.push('/');
        }

      } catch (error) {
        if (error.response && error.response.data && error.response.data.message) {
          this.errorMessage = error.response.data.message;
        } else {
          this.errorMessage = 'การเชื่อมต่อผิดพลาด ไม่สามารถติดต่อเซิร์ฟเวอร์ได้';
          console.error('Login Error:', error);
        }
      }
    }
  }
};
</script>

<style scoped>
/* (โค้ด CSS ของคุณเหมือนเดิม) */
.error-message {
  color: #e74c3c;
  background-color: #fce7e6;
  border: 1px solid #f5c6cb;
  padding: 12px;
  margin-bottom: 1rem;
  border-radius: 8px;
  text-align: center;
  font-size: 14px;
}
.login-container { min-height: 100vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(135deg, #f0f2f5 0%, #e0e5ec 100%); padding: 20px; }
.login-form { background: #ffffff; padding: 2.5rem 2rem; border-radius: 1.5rem; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; display: flex; flex-direction: column; gap: 1.5rem; }
.title { text-align: center; color: #333; margin-bottom: 0.5rem; font-weight: 700; font-size: 2.2rem; }
.input-group { display: flex; flex-direction: column; gap: 0.5rem; }
.input-group label { color: #555; font-weight: 600; font-size: 0.95rem; }
.input-group input { padding: 0.9rem 1.2rem; border: 1px solid #ddd; border-radius: 0.75rem; outline: none; font-size: 1.05rem; transition: border-color 0.3s ease, box-shadow 0.3s ease; width: 100%; box-sizing: border-box; }
.input-group input:focus { border-color: #007bff; box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2); }
.login-btn { background: linear-gradient(90deg, #007bff 0%, #0056b3 100%); color: #ffffff; border: none; border-radius: 0.75rem; padding: 1rem; font-size: 1.2rem; font-weight: bold; cursor: pointer; transition: all 0.3s ease; }
.login-btn:hover { background: linear-gradient(90deg, #0056b3 0%, #004085 100%); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3); }
.links { text-align: center; margin-top: 1rem; font-size: 0.95rem; color: #777; }
.login-link { color: #007bff; text-decoration: none; font-weight: 600; transition: color 0.3s ease; }
.login-link:hover { color: #0056b3; text-decoration: underline; }
</style>