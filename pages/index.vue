<template>
  <div class="page-container">
    <header class="page-header">
      <h1>ร้านขายรองเท้า</h1>
      <p>เลือกซื้อรองเท้าคู่โปรดของคุณ!</p>
    </header>
    
    <div v-if="loading" class="loading-state">
      <p>กำลังโหลดรายการสินค้า...</p>
    </div>

    <section v-else class="products-grid">
      <div v-for="product in products" :key="product.variant_id" class="shoe-card">
        <div class="img-wrap">
          <img :src="product.image_url || 'https://via.placeholder.com/300'" :alt="product.model_name" />
        </div>
        <div class="card-content">
            <p class="brand">{{ product.brand_name }}</p>
            <h2>{{ product.model_name }}</h2>
            <p class="price">฿{{ parseFloat(product.selling_price).toFixed(2) }}</p>
            <button @click="addToCart(product)" class="add-to-cart-btn">
            <span class="icon">🛒</span> หยิบใส่ตะกร้า
            </button>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  data() {
    return {
      user: null,
      products: [],
      loading: true,
    }
  },
  async mounted() {
    const userData = localStorage.getItem('user');
    if (userData) {
      this.user = JSON.parse(userData);
    }
    await this.fetchProducts();
  },
  methods: {
    async fetchProducts() {
      this.loading = true;
      try {
        const response = await this.$axios.get('/products_handler.php');
        this.products = response.data;
      } catch (error) {
        console.error('Error fetching products:', error);
        alert('เกิดข้อผิดพลาดในการดึงข้อมูลสินค้า');
      } finally {
        this.loading = false;
      }
    },
    async addToCart(product) {
      if (!this.user) {
        alert('กรุณาเข้าสู่ระบบก่อนหยิบสินค้าใส่ตะกร้า');
        this.$router.push('/login');
        return;
      }
      try {
        const response = await this.$axios.post('/cart_handler.php', {
          user_id: this.user.user_id,
          variant_id: product.variant_id,
          quantity: 1
        });
        alert(response.data.message);
      } catch (error) {
        const errorMessage = error.response?.data?.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
        alert('เกิดข้อผิดพลาด: ' + errorMessage);
        console.error('Add to cart error:', error);
      }
    },
  }
}
</script>

<style scoped>
.page-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 2rem;
  font-family: 'Sarabun', sans-serif;
}

.page-header {
  text-align: center;
  margin-bottom: 3rem;
}

.page-header h1 {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
}

.page-header p {
  font-size: 1.2rem;
  color: #666;
}

.loading-state {
  text-align: center;
  padding: 4rem;
  font-size: 1.2rem;
  color: #888;
}

/* --- ส่วนของการจัดเรียงสินค้า --- */
.products-grid {
  display: grid;
  /* กำหนดให้มี 4 คอลัมน์เท่าๆ กัน และปรับลดลงตามขนาดจอ */
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 2rem; /* ระยะห่างระหว่าง card */
}

.shoe-card {
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  flex-direction: column;
}

.shoe-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
}

.img-wrap {
  width: 100%;
  padding-top: 100%; /* ทำให้รูปเป็นสี่เหลี่ยมจัตุรัส */
  position: relative;
  background-color: #f7f7f7;
}

.img-wrap img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover; /* ให้รูปเต็มกรอบโดยไม่เสียสัดส่วน */
}

.card-content {
  padding: 1.5rem;
  text-align: center;
  display: flex;
  flex-direction: column;
  flex-grow: 1; /* ทำให้ card ทุกใบสูงเท่ากัน */
}

.card-content h2 {
  font-size: 1.25rem;
  margin: 0.5rem 0;
  height: 3em; /* กำหนดความสูงเพื่อให้ชื่อสินค้า 2 บรรทัดเท่ากัน */
  overflow: hidden;
}

.brand {
  color: #777;
  font-size: 0.9rem;
  margin-bottom: 1rem;
}

.price {
  font-size: 1.4rem;
  font-weight: bold;
  color: #333;
  margin-top: auto; /* ดันราคาและปุ่มลงล่างสุด */
  margin-bottom: 1.5rem;
}

.add-to-cart-btn {
  background-color: #007bff;
  color: white;
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 600;
  transition: background-color 0.2s;
}

.add-to-cart-btn:hover {
  background-color: #0056b3;
}

.add-to-cart-btn .icon {
  margin-right: 0.5rem;
}
</style>