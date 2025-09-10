<template>
    <div class="login-container">
        <form class="login-form" @submit.prevent="onLogin">
            <h2 class="title">เข้าสู่ระบบ</h2>
            <div class="input-group">
                <label for="username">ชื่อผู้ใช้</label>
                <input
                    id="username"
                    v-model="username"
                    type="text"
                    placeholder="กรอกชื่อผู้ใช้"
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
        </form>
    </div>
</template>

<script setup>
import { ref } from 'vue'

const username = ref('')
const password = ref('')

function onLogin() {
    // เพิ่ม logic การล็อคอินที่นี่
    alert(`Username: ${username.value}\nPassword: ${password.value}`)
}
</script>

<style scoped>
.login-container {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
}

.login-form {
    background: #ffffff;
    padding: 2.5rem 2rem;
    border-radius: 1.5rem;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
    width: 100%;
    max-width: 350px;
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.title {
    text-align: center;
    color: #090410;
    margin-bottom: 1rem;
    font-weight: bold;
    font-size: 2rem;
    letter-spacing: 1px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.input-group label {
    color: #050308;
    font-weight: 500;
}

.input-group input {
    padding: 0.7rem 1rem;
    border: 1px solid #000000;
    border-radius: 0.7rem;
    outline: none;
    font-size: 1rem;
    transition: border 0.2s;
}

.input-group input:focus {
    border: 1.5px solid #000000;
}

.login-btn {
    background: linear-gradient(90deg, #3b373b 0%, #0f0808 100%);
    color: #ffffff;
    border: none;
    border-radius: 0.7rem;
    padding: 0.8rem;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s;
}

.login-btn:hover {
    background: linear-gradient(90deg, #000000 0%, #7d7d81 100%);
}
</style>