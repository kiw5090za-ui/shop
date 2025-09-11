<template>
  <div class="checkout-container">
    <h1>ชำระเงิน</h1>
    <div v-if="loading" class="loading-state">กำลังโหลด...</div>
    <div v-else-if="!user" class="not-logged-in">
      <p>กรุณา <NuxtLink to="/login">เข้าสู่ระบบ</NuxtLink> ก่อนทำการสั่งซื้อ</p>
    </div>
    <div v-else-if="cartItems.length === 0" class="empty-cart">
      <p>ไม่มีสินค้าในตะกร้าของคุณ</p>
      <NuxtLink to="/" class="shopping-button">เลือกซื้อสินค้าต่อ</NuxtLink>
    </div>
    <div v-else class="checkout-layout">
      <div class="form-section">
        <form @submit.prevent="placeOrder">
          <h2>ที่อยู่ในการจัดส่ง</h2>
          <div class="form-grid">
            <div class="form-group full-width">
              <label for="address1">ที่อยู่ (บ้านเลขที่, ถนน, ตำบล/แขวง)</label>
              <input type="text" id="address1" v-model="shippingAddress.address_line1" required />
            </div>
            <div class="form-group full-width">
              <label for="address2">รายละเอียดเพิ่มเติม (ไม่บังคับ)</label>
              <input type="text" id="address2" v-model="shippingAddress.address_line2" />
            </div>
            <div class="form-group">
              <label for="city">อำเภอ/เขต</label>
              <input type="text" id="city" v-model="shippingAddress.city" required />
            </div>
            <div class="form-group">
              <label for="province">จังหวัด</label>
              <input type="text" id="province" v-model="shippingAddress.province" required />
            </div>
            <div class="form-group">
              <label for="postal_code">รหัสไปรษณีย์</label>
              <input type="text" id="postal_code" v-model="shippingAddress.postal_code" required />
            </div>
             <div class="form-group">
              <label for="country">ประเทศ</label>
              <input type="text" id="country" v-model="shippingAddress.country" required />
            </div>
          </div>
          <h2>วิธีการชำระเงิน</h2>
          <div class="payment-method">
            <label>
              <input type="radio" value="cod" v-model="paymentMethod" />
              เก็บเงินปลายทาง (Cash on Delivery)
            </label>
          </div>
          <button type="submit" class="place-order-btn">ยืนยันการสั่งซื้อ</button>
        </form>
      </div>
      <div class="summary-section">
        <h2>สรุปรายการสั่งซื้อ</h2>
        <div v-for="item in cartItems" :key="item.cart_item_id" class="summary-item">
          <img :src="item.image_url" class="summary-item-image" />
          <div class="summary-item-details">
            <span class="item-name">{{ item.model_name }}</span>
            <span class="item-quantity">จำนวน: {{ item.quantity }}</span>
          </div>
          <span class="item-price">฿{{ (item.selling_price * item.quantity).toFixed(2) }}</span>
        </div>
        <hr />
        <div class="summary-total">
          <strong>ยอดสุทธิ</strong>
          <strong>฿{{ totalPrice.toFixed(2) }}</strong>
        </div>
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
      shippingAddress: {
        address_line1: '',
        address_line2: '',
        city: '',
        province: '',
        postal_code: '',
        country: 'Thailand',
      },
      paymentMethod: 'cod',
      loading: true,
    };
  },
  computed: {
    totalPrice() {
      return this.cartItems.reduce((sum, item) => sum + (parseFloat(item.selling_price) * item.quantity), 0);
    }
  },
  async mounted() {
    const userData = localStorage.getItem('user');
    if (userData) {
      this.user = JSON.parse(userData);
      await this.fetchCartItems();
    } else {
        this.loading = false;
        this.$router.push('/login');
    }
  },
  methods: {
    async fetchCartItems() {
      if (!this.user) return;
      this.loading = true;
      try {
        const response = await this.$axios.get(`/cart_handler.php?user_id=${this.user.user_id}`);
        this.cartItems = response.data;
      } catch (error) {
        console.error('Error fetching cart items:', error);
      } finally {
        this.loading = false;
      }
    },
    async placeOrder() {
        if(!confirm('ยืนยันการสั่งซื้อหรือไม่?')) return;
        
        try {
            const payload = {
                user_id: this.user.user_id,
                shippingAddress: this.shippingAddress,
                totalAmount: this.totalPrice,
                paymentMethod: this.paymentMethod,
                items: this.cartItems
            };

            const response = await this.$axios.post('/order_handler.php', payload);
            alert(response.data.message);
            this.$router.push('/');
        } catch (error) {
            const errorMessage = error.response?.data?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
            alert('เกิดข้อผิดพลาด: ' + errorMessage);
            console.error('Order placement error:', error);
        }
    }
  }
};
</script>

<style scoped>
.checkout-container { max-width: 1200px; margin: 2rem auto; padding: 1rem; font-family: 'Sarabun', sans-serif; }
h1 { text-align: center; margin-bottom: 2rem; }
.loading-state, .empty-cart, .not-logged-in { text-align: center; padding: 4rem 0; color: #888; font-size: 1.2rem; }
.shopping-button { display: inline-block; margin-top: 1rem; padding: 0.8rem 1.5rem; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }

.checkout-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }
.form-section h2 { margin-top: 0; margin-bottom: 1.5rem; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-group { display: flex; flex-direction: column; }
.form-group.full-width { grid-column: 1 / -1; }
.form-group label { margin-bottom: 0.5rem; font-weight: 500; }
.form-group input { padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; }
.payment-method { background: #f9f9f9; padding: 1rem; border-radius: 4px; margin: 1.5rem 0; }
.place-order-btn { width: 100%; padding: 1rem; background-color: #28a745; color: white; border: none; border-radius: 5px; font-size: 1.2rem; font-weight: bold; cursor: pointer; margin-top: 1rem; }
.place-order-btn:hover { background-color: #218838; }

.summary-section { background: #f9f9f9; padding: 1.5rem; border-radius: 8px; height: fit-content; }
.summary-section h2 { margin-top: 0; }
.summary-item { display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; }
.summary-item-image { width: 64px; height: 64px; object-fit: cover; border-radius: 4px; }
.summary-item-details { flex-grow: 1; }
.item-name { display: block; }
.item-quantity { font-size: 0.9rem; color: #666; }
.item-price { font-weight: bold; }
hr { border: 0; border-top: 1px solid #eee; margin: 1.5rem 0; }
.summary-total { display: flex; justify-content: space-between; font-size: 1.2rem; }

@media (max-width: 992px) {
  .checkout-layout { grid-template-columns: 1fr; }
  .summary-section { order: -1; margin-bottom: 2rem; }
}
</style>