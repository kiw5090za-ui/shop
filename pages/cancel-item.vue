<template>
  <div class="cancel-container">
    <div class="cancel-card">
      <h2>ยืนยันการยกเลิกสินค้า</h2>
      <p v-if="itemName">
        คุณแน่ใจหรือไม่ว่าต้องการลบ <strong>{{ itemName }}</strong> ออกจากตะกร้าสินค้า?
      </p>
      <div class="button-group">
        <button @click="confirmDelete" class="delete-btn">ยืนยันการลบ</button>
        <button @click="goBack" class="cancel-btn">ยกเลิก</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      itemId: null,
      itemName: '',
      user: null
    };
  },
  created() {
    // ดึง id และ name ของสินค้าจาก URL query
    this.itemId = this.$route.query.id;
    this.itemName = this.$route.query.name;
    
    // ดึงข้อมูลผู้ใช้จาก localStorage
    const userData = localStorage.getItem('user');
    if (userData) {
      this.user = JSON.parse(userData);
    } else {
      // หากไม่มีข้อมูลผู้ใช้ ให้กลับไปหน้า login
      this.$router.push('/login');
    }
  },
  methods: {
    async confirmDelete() {
      if (!this.itemId || !this.user) {
        alert('มีข้อผิดพลาดเกิดขึ้น ไม่พบข้อมูลสินค้าหรือผู้ใช้');
        return;
      }
      try {
        const response = await this.$axios.delete(`/cart_handler.php?cart_item_id=${this.itemId}&user_id=${this.user.user_id}`);
        alert(response.data.message || 'ลบสินค้าสำเร็จ');
        this.$router.push('/cart'); // กลับไปหน้าตะกร้า
      } catch (error) {
        const errorMessage = error.response?.data?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
        alert('เกิดข้อผิดพลาด: ' + errorMessage);
        console.error('Error removing item:', error);
      }
    },
    goBack() {
      this.$router.push('/cart'); // กลับไปหน้าตะกร้า
    }
  }
};
</script>

<style scoped>
.cancel-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  background: #f4f7f6;
}

.cancel-card {
  background: white;
  padding: 2.5rem;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  text-align: center;
  max-width: 450px;
  width: 90%;
}

h2 {
  margin-bottom: 1rem;
  color: #333;
  font-size: 1.8rem;
}

p {
  margin-bottom: 2rem;
  color: #555;
  font-size: 1.1rem;
  line-height: 1.6;
}

.button-group {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

button {
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
}

.delete-btn {
  background-color: #ef4444;
  color: white;
}

.delete-btn:hover {
  background-color: #dc2626;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
}

.cancel-btn {
  background-color: #e5e7eb;
  color: #374151;
}

.cancel-btn:hover {
  background-color: #d1d5db;
}
</style>