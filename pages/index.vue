<template>
  <div class="page-container">
    <header class="page-header">
      <h1>ร้านขายรองเท้า DinoShop</h1>
      <p>เลือกซื้อรองเท้าคู่โปรดของคุณ!</p>
    </header>

    <div v-if="loading" class="loading-state">
      <p>กำลังโหลดรายการสินค้า...</p>
    </div>

    <section v-else class="products-grid">
      <div v-for="product in products" :key="product.variant_id" class="shoe-card">
        <div class="img-wrap">
          <img :src="product.image_url" :alt="product.model_name" @error="imageLoadError" />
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
  mounted() {
    const userData = localStorage.getItem('user');
    if (userData) {
      this.user = JSON.parse(userData);
    }
    this.fetchProducts();
  },
  methods: {
    fetchProducts() {
      this.loading = true;
      // --- START: ข้อมูลสินค้าตัวอย่าง 15 รายการ (อัปเดต URL รูปภาพใหม่) ---
      const sampleProducts = [
        { variant_id: 1, product_id: 1, brand_name: 'Nike', model_name: 'Air Max 270', selling_price: '6300.00', image_url: 'https://static.nike.com/a/images/c_limit,w_592,f_auto/t_product_v1/8da9755c-06c6-4bcb-b5f7-13a6b9b5dda4/AIR+MAX+DN+SE.png' },
        { variant_id: 2, product_id: 2, brand_name: 'Adidas', model_name: 'Ultraboost 1.0', selling_price: '6500.00', image_url: 'https://assets.adidas.com/images/h_2000,f_auto,q_auto,fl_lossy,c_fill,g_auto/bad84b99019d4386a67cd03ecc51c0a4_9366/ULTRABOOST_1.0_SHOES_Black_HQ4201_HM1.jpg' },
        { variant_id: 3, product_id: 3, brand_name: 'New Balance', model_name: '550 Sea Salt', selling_price: '3900.00', image_url: 'https://www.newbalance.co.th/media/catalog/product/cache/e8af46e41ac3b8200634ac4f1bc5de76/9/9/9991-NEWMR530SHD00010H-1.jpg' },
        { variant_id: 4, product_id: 4, brand_name: 'Nike', model_name: 'Dunk Low Retro', selling_price: '3700.00', image_url: 'https://static.nike.com/a/images/c_limit,w_592,f_auto/t_product_v1/2990f85d-8844-4e5b-a222-31ed53a5a9d4/NIKE+DUNK+LOW+RETRO.png' },
        { variant_id: 5, product_id: 5, brand_name: 'Adidas', model_name: 'Samba OG', selling_price: '5800.00', image_url: 'https://assets.adidas.com/images/h_2000,f_auto,q_auto,fl_lossy,c_fill,g_auto/5d3a50547d5a454dbc74d3748c997688_9366/SAMBA_BAPE_Black_JR9246_04_standard_hover.jpg' },
        { variant_id: 6, product_id: 6, brand_name: 'Converse', model_name: 'Chuck 70 Vintage', selling_price: '2163.00', image_url: 'https://www.converse.co.th/media/catalog/product/cache/9cb6603074c1afa3a54db1ee967529d2/a/1/a10531c_a_08x1_1.png' },
        { variant_id: 7, product_id: 7, brand_name: 'Vans', model_name: 'Old Skool', selling_price: '2690.00', image_url: 'https://www.jdsports.co.th/cdn/shop/files/jd_VN000D3HY28-W_b.jpg?v=1747104017&width=1007' },
        { variant_id: 8, product_id: 8, brand_name: 'Nike', model_name: 'Air Jordan 1 Mid', selling_price: '5300.00', image_url: 'https://static.nike.com/a/images/c_limit,w_592,f_auto/t_product_v1/u_126ab356-44d8-4a06-89b4-fcdcc8df0245,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/687794b7-56b5-46d2-ae3c-d41dc2428cd2/WMNS+AIR+JORDAN+1+MM+LOW+V3.png' },
        { variant_id: 9, product_id: 9, brand_name: 'Adidas', model_name: 'Gazelle Indoor', selling_price: '4300.00', image_url: 'https://assets.adidas.com/images/h_2000,f_auto,q_auto,fl_lossy,c_fill,g_auto/73f2b1c3e16f423fa300baed88e28b87_9366/Gazelle_Indoor_Shoes_Black_JI2060_01_standard.jpg' },
        { variant_id: 10, product_id: 10, brand_name: 'New Balance', model_name: '990v6', selling_price: '3600.00', image_url: 'https://cdn.shopify.com/s/files/1/0597/4209/3363/files/jd_GC990GL6_b_480x526.jpg?v=1747086543' },
        { variant_id: 11, product_id: 11, brand_name: 'ASICS', model_name: 'GEL-KAYANO 14', selling_price: '5700.00', image_url: 'https://www.jdsports.co.th/cdn/shop/files/jd_1201A019-006_b.jpg?v=1750962843&width=1007' },
        { variant_id: 12, product_id: 12, brand_name: 'Nike', model_name: 'Air Force 1 \'07', selling_price: '4700.00', image_url: 'https://static.nike.com/a/images/c_limit,w_592,f_auto/t_product_v1/5244a1d9-f214-4804-86ac-25bd5b5572ae/AIR+FORCE+1+%2707+LV8.png' },
        { variant_id: 13, product_id: 13, brand_name: 'Adidas', model_name: 'Stan Smith', selling_price: '4000.00', image_url: 'https://assets.adidas.com/images/h_2000,f_auto,q_auto,fl_lossy,c_fill,g_auto/69721f2e7c934d909168a80e00818569_9366/Stan_Smith_Shoes_White_M20324_01_standard.jpg' },
        { variant_id: 14, product_id: 14, brand_name: 'Puma', model_name: 'Suede Classic XXI', selling_price: '2800.00', image_url: 'https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_500,h_500/global/374915/01/sv01/fnd/THA/fmt/png/%E0%B8%A3%E0%B8%AD%E0%B8%87%E0%B9%80%E0%B8%97%E0%B9%89%E0%B8%B2%E0%B8%81%E0%B8%B5%E0%B8%AC%E0%B8%B2-Suede-Classic-XXI-Trainers' },
        { variant_id: 15, product_id: 15, brand_name: 'Reebok', model_name: 'Club C 85 Vintage', selling_price: '3590.00', image_url: 'https://www.carnivalbkk.com/media/catalog/product/cache/420678d58e84bd8881064f80d5d30181/1/0/100209030-2.jpg' }
      ];
      this.products = sampleProducts;
      // --- END: ข้อมูลสินค้าตัวอย่าง ---
      this.loading = false;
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
        alert('เพิ่ม ' + product.model_name + ' ลงในตะกร้าแล้ว (ตัวอย่าง)');
        console.error('Add to cart error (using sample data):', error);
      }
    },
    imageLoadError(event) {
      // หากรูปภาพใหม่ยังโหลดไม่ได้อีก จะเปลี่ยนเป็น icon.png ทันที
      event.target.src = '/icon.png';
    }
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
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 2rem;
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
  padding-top: 100%;
  position: relative;
  background-color: #f7f7f7;
}

.img-wrap img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.card-content {
  padding: 1.5rem;
  text-align: center;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}

.card-content h2 {
  font-size: 1.25rem;
  margin: 0.5rem 0;
  height: 3em;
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
  margin-top: auto;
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