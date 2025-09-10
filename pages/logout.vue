<template>
    <div class="logout-container">
        <div class="logout-card">
            <h2>ออกจากระบบ</h2>
            <p>คุณแน่ใจหรือไม่ว่าต้องการออกจากระบบ?</p>
            <button @click="logout" class="logout-btn">ออกจากระบบ</button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'LogoutPage',
    methods: {
        logout() {
            // ตัวอย่างการลบ token และ redirect
            localStorage.removeItem('token')
            this.$router.push('/login')
        }
    }
}
</script>

<style scoped>
.logout-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    background: linear-gradient(135deg, hsl(0, 0%, 100%) 0%, #ffffff 100%);
}

.logout-card {
    background: #fff;
    padding: 2rem 2.5rem;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(60, 72, 88, 0.12);
    text-align: center;
}

.logout-card h2 {
    margin-bottom: 1rem;
    color: #3b82f6;
}

.logout-card p {
    margin-bottom: 2rem;
    color: #0e0202;
}

.logout-btn {
    background: #3b82f6;
    color: #fff;
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.2s;
}

.logout-btn:hover {
    background: #2563eb;
}
</style>