<template>
  <div class="order-status-container">
    <h1>สถานะการสั่งซื้อ</h1>

    <div v-if="loading" class="loading-state">กำลังโหลดข้อมูล...</div>
    <div v-else-if="!user" class="not-logged-in">
      <p>กรุณา <NuxtLink to="/login">เข้าสู่ระบบ</NuxtLink> เพื่อดูสถานะการสั่งซื้อของคุณ</p>
    </div>
    <div v-else-if="orders.length === 0" class="no-orders">
      <p>ยังไม่มีรายการสั่งซื้อ</p>
    </div>
    <div v-else class="order-list">
      <div v-for="order in orders" :key="order.order_id" class="order-card">
        <div class="order-header">
          <h3>ออเดอร์ #{{ order.order_id }}</h3>
          <span :class="['status-badge', `status-${order.order_status.toLowerCase()}`]">{{ order.order_status }}</span>
        </div>
        <div class="order-body">
          <p><strong>วันที่สั่งซื้อ:</strong> {{ formatDateTime(order.order_date) }}</p>
          <p><strong>ยอดรวม:</strong> ฿{{ parseFloat(order.total_amount).toFixed(2) }}</p>
          <p><strong>ที่อยู่จัดส่ง:</strong> {{ order.address_line1 }}, {{ order.city }}, {{ order.province }} {{ order.postal_code }}</p>
          <h4>รายการสินค้า:</h4>
          <ul>
            <li v-for="item in order.items" :key="item.order_item_id" class="product-item">
              <img :src="item.image_url" :alt="item.model_name" class="product-image">
              <div class="product-details">
                <span>{{ item.model_name }}</span>
                <small>จำนวน: {{ item.quantity }}</small>
              </div>
            </li>
          </ul>
        </div>
        <div class="order-footer" v-if="order.order_status === 'pending' || order.order_status === 'paid'">
            <button @click="cancelOrder(order.order_id)" class="cancel-order-btn">ยกเลิกคำสั่งซื้อ</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      orders: [],
      loading: true,
      user: null,
    };
  },
  async mounted() {
    const userData = localStorage.getItem('user');
    if (userData) {
      this.user = JSON.parse(userData);
      await this.fetchOrders();
    } else {
      this.loading = false;
    }
  },
  methods: {
    async fetchOrders() {
      if (!this.user) return;
      this.loading = true;
      try {
        const response = await this.$axios.get(`/order_status_handler.php?user_id=${this.user.user_id}`);
        this.orders = response.data;
      } catch (error) {
        console.error('Fetch orders error:', error);
      } finally {
        this.loading = false;
      }
    },
    formatDateTime(dateTimeString) {
      if (!dateTimeString) return '-';
      const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
      return new Date(dateTimeString).toLocaleString('th-TH', options);
    },
    // เพิ่มเมธอดนี้
    cancelOrder(orderId) {
        this.$router.push(`/cancel-order?id=${orderId}`);
    }
  },
};
</script>

<style scoped>
.order-status-container {
  max-width: 900px;
  margin: 2rem auto;
  padding: 1rem;
  font-family: 'Sarabun', sans-serif;
}
h1 {
  text-align: center;
  margin-bottom: 2rem;
}
.loading-state, .not-logged-in, .no-orders {
  text-align: center;
  padding: 4rem 0;
  color: #888;
  font-size: 1.2rem;
}
.order-list {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}
.order-card {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
.order-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #eee;
}
.order-header h3 {
  margin: 0;
}
.status-badge {
  padding: 0.25rem 0.75rem;
  border-radius: 12px;
  font-size: 0.9rem;
  font-weight: 600;
  color: #fff;
  text-transform: capitalize;
}
.status-pending { background-color: #ffc107; color: #333; }
.status-paid { background-color: #28a745; }
.status-shipped { background-color: #17a2b8; }
.status-delivered { background-color: #6c757d; }
.status-cancelled { background-color: #dc3545; }
.status-refunded { background-color: #6f42c1; }
.order-body {
  padding: 1.5rem;
}
.order-body p {
  margin: 0 0 1rem;
}
.order-body h4 {
  margin-top: 1.5rem;
  margin-bottom: 0.5rem;
}
.order-body ul {
  list-style: none;
  padding: 0;
}
.product-item {
  display: flex;
  align-items: center;
  margin-bottom: 0.5rem;
}
.product-image {
  width: 50px;
  height: 50px;
  object-fit: cover;
  margin-right: 1rem;
  border-radius: 4px;
}
.product-details {
  display: flex;
  flex-direction: column;
}

/* เพิ่ม Style ใหม่ */
.order-footer {
  padding: 1rem 1.5rem;
  border-top: 1px solid #eee;
  text-align: right;
}
.cancel-order-btn {
  background-color: #dc3545;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: background-color 0.2s;
}
.cancel-order-btn:hover {
  background-color: #c82333;
}
</style>