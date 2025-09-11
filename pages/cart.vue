<template>
  <div class="cart-page-container">
    <h1>ตะกร้าสินค้าของคุณ</h1>

    <div v-if="loading" class="loading-state">
      <p>กำลังโหลดข้อมูลตะกร้า...</p>
    </div>

    <div v-else-if="!user" class="not-logged-in">
      <p>กรุณา <NuxtLink to="/login">เข้าสู่ระบบ</NuxtLink> เพื่อดูตะกร้าสินค้าของคุณ</p>
    </div>

    <div v-else-if="cartItems.length === 0" class="empty-cart">
      <p>ตะกร้าของคุณว่างเปล่า</p>
      <NuxtLink to="/" class="shopping-button">เลือกซื้อสินค้าต่อ</NuxtLink>
    </div>

    <div v-else class="cart-content">
      <div class="cart-items-list">
        <div v-for="item in cartItems" :key="item.cart_item_id" class="cart-item-card">
          <img :src="item.image_url || 'https://via.placeholder.com/150'" :alt="item.model_name" class="item-image">
          <div class="item-details">
            <h2>{{ item.model_name }}</h2>
            <p class="item-price">฿{{ parseFloat(item.selling_price).toFixed(2) }}</p>
            <p class="item-quantity">จำนวน: {{ item.quantity }}</p>
          </div>
          <button @click="removeItem(item.cart_item_id)" class="remove-button" title="ลบสินค้า">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      </div>

      <div class="cart-summary">
        <h2>สรุปรายการสั่งซื้อ</h2>
        <div class="summary-row">
          <span>ราคาสินค้าทั้งหมด</span>
          <span>฿{{ totalPrice.toFixed(2) }}</span>
        </div>
        <hr>
        <div class="summary-row total">
          <span>ยอดสุทธิ</span>
          <span>฿{{ totalPrice.toFixed(2) }}</span>
        </div>
        <NuxtLink to="/checkout" class="checkout-button">ไปที่หน้าชำระเงิน</NuxtLink>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      user: null,
      cartItems: [],
      loading: true,
    };
  },
  computed: {
    totalPrice() {
      return this.cartItems.reduce((sum, item) => {
        return sum + (parseFloat(item.selling_price) * item.quantity);
      }, 0);
    }
  },
  async mounted() {
    const userData = localStorage.getItem('user');
    if (userData) {
      try {
        this.user = JSON.parse(userData);
        await this.fetchCartItems();
      } catch(e) {
        localStorage.removeItem('user');
        this.loading = false;
      }
    } else {
        this.loading = false;
    }
  },
  methods: {
    async fetchCartItems() {
      this.loading = true;
      if (!this.user) {
        this.loading = false;
        return;
      }
      try {
        const response = await this.$axios.get(`/cart_handler.php?user_id=${this.user.user_id}`);
        this.cartItems = response.data;
      } catch (error) {
        console.error('Error fetching cart items:', error);
        alert('เกิดข้อผิดพลาดในการโหลดข้อมูลตะกร้า');
      } finally {
        this.loading = false;
      }
    },
    async removeItem(cartItemId) {
      if (!confirm('คุณต้องการลบสินค้านี้ออกจากตะกร้าใช่หรือไม่?')) return;
      
      try {
        const response = await this.$axios.delete(`/cart_handler.php?cart_item_id=${cartItemId}&user_id=${this.user.user_id}`);
        alert(response.data.message);
        await this.fetchCartItems();
      } catch (error) {
        const errorMessage = error.response?.data?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
        alert('เกิดข้อผิดพลาด: ' + errorMessage);
        console.error('Error removing item:', error);
      }
    }
  }
};
</script>

<style scoped>
.cart-page-container { max-width: 1200px; margin: 2rem auto; padding: 1rem; font-family: 'Sarabun', sans-serif; }
h1 { text-align: center; margin-bottom: 2rem; }
.loading-state, .empty-cart, .not-logged-in { text-align: center; padding: 4rem 0; color: #888; font-size: 1.2rem; }
.shopping-button { display: inline-block; margin-top: 1rem; padding: 0.8rem 1.5rem; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; transition: background-color 0.2s; }
.shopping-button:hover { background-color: #0056b3; }
.cart-content { display: flex; flex-direction: row; gap: 2rem; flex-wrap: wrap; }
.cart-items-list { flex: 3; min-width: 300px; }
.cart-item-card { display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem; border: 1px solid #eee; border-radius: 8px; margin-bottom: 1rem; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
.item-image { width: 120px; height: 120px; object-fit: cover; border-radius: 4px; }
.item-details { flex-grow: 1; }
.item-details h2 { font-size: 1.3rem; margin: 0 0 0.5rem 0; }
.item-price { font-size: 1.2rem; color: #333; font-weight: bold; }
.item-quantity { color: #666; }
.remove-button { background: none; border: none; color: #dc3545; font-size: 1.5rem; cursor: pointer; padding: 0.5rem; transition: color 0.2s; }
.remove-button:hover { color: #a71d2a; }
.cart-summary { flex: 1; min-width: 300px; padding: 1.5rem; border: 1px solid #eee; border-radius: 8px; height: fit-content; background: #f9f9f9; }
.cart-summary h2 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 1rem; }
.summary-row { display: flex; justify-content: space-between; margin: 1.5rem 0; font-size: 1.1rem; }
.summary-row.total { font-weight: bold; font-size: 1.3rem; }
.checkout-button { width: 100%; padding: 1rem; background-color: #28a745; color: white; border: none; border-radius: 5px; font-size: 1.2rem; cursor: pointer; margin-top: 1rem; transition: background-color 0.2s; }
.checkout-button:hover { background-color: #218838; }
@media (max-width: 768px) {
  .cart-content { flex-direction: column; }
}
</style>