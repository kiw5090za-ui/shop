<template>
  <div class="cancel-container">
    <div class="cancel-card">
      <h2>ยืนยันการยกเลิกคำสั่งซื้อ</h2>
      <p v-if="orderId">
        คุณแน่ใจหรือไม่ว่าต้องการยกเลิกคำสั่งซื้อหมายเลข <strong>#{{ orderId }}</strong>?
        <br>
        <small>สินค้าในคำสั่งซื้อนี้จะถูกนำกลับเข้าสต็อก</small>
      </p>
      <div class="button-group">
        <button @click="confirmCancel" class="delete-btn">ยืนยันการยกเลิก</button>
        <button @click="goBack" class="cancel-btn">กลับไป</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      orderId: null,
      user: null
    };
  },
  created() {
    this.orderId = this.$route.query.id;
    
    const userData = localStorage.getItem('user');
    if (userData) {
      this.user = JSON.parse(userData);
    } else {
      this.$router.push('/login');
    }
  },
  methods: {
    async confirmCancel() {
      if (!this.orderId || !this.user) {
        alert('มีข้อผิดพลาดเกิดขึ้น ไม่พบข้อมูลคำสั่งซื้อหรือผู้ใช้');
        return;
      }
      try {
        const response = await this.$axios.post(`/cancel_order_handler.php`, {
            order_id: this.orderId,
            user_id: this.user.user_id
        });
        alert(response.data.message || 'ยกเลิกคำสั่งซื้อสำเร็จ');
        this.$router.push('/order-status'); // กลับไปหน้าสถานะ
      } catch (error) {
        const errorMessage = error.response?.data?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
        alert('เกิดข้อผิดพลาด: ' + errorMessage);
        console.error('Error cancelling order:', error);
      }
    },
    goBack() {
      this.$router.push('/order-status'); // กลับไปหน้าสถานะ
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
p small {
    color: #777;
    display: block;
    margin-top: 0.5rem;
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