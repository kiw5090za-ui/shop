<template>
  <div class="shoe-store">
    <header>
      <h1>ร้านขายรองเท้า</h1>
      <p>เลือกซื้อรองเท้าคู่โปรดของคุณ!</p>
    </header>
    <section class="products">
      <div v-for="shoe in shoes" :key="shoe.id" class="shoe-card">
        <div class="img-wrap">
          <img :src="shoe.image" :alt="shoe.name" />
        </div>
        <h2>{{ shoe.name }}</h2>
        <p class="price">฿{{ shoe.price }}</p>
        <button @click="addToCart(shoe)">
          <span class="icon">🛒</span> หยิบใส่ตะกร้า
        </button>
      </div>
    </section>
    <footer>
      <button @click="goToCart" class="cart-btn">
        <span class="icon">🛍️</span> ดูตะกร้าสินค้า
      </button>
    </footer>
  </div>
</template>

<script>
export default {
  data() {
    return {
      shoes: [] // 1. เปลี่ยนเป็น Array ว่างเพื่อรอรับข้อมูลจาก Database
    };
  },
  // 2. เพิ่มฟังก์ชัน created() เพื่อให้ VUE เรียกใช้ fetchProducts() ทันทีที่ Component ถูกสร้าง
  async created() {
    await this.fetchProducts();
  },
  methods: {
    // 3. เพิ่มฟังก์ชันสำหรับดึงข้อมูลสินค้าจาก Backend
    async fetchProducts() {
      try {
        const response = await this.$axios.get('/api/products_handler.php');
        // 4. จัดรูปแบบข้อมูลที่ได้รับจาก Backend ให้ตรงกับที่ Template ต้องการ
        this.shoes = response.data.map(product => ({
          id: product.variant_id, // ใช้ variant_id จากฐานข้อมูล
          name: product.model_name,
          price: product.selling_price,
          image: product.image_url
        }));
      } catch (error) {
        console.error('เกิดข้อผิดพลาดในการดึงข้อมูลสินค้า:', error);
      }
    },
    // 5. แก้ไขฟังก์ชัน addToCart ให้ทำงานร่วมกับ Backend
    async addToCart(shoe) {
      // ดึงข้อมูลผู้ใช้จาก localStorage
      const user = JSON.parse(localStorage.getItem('user'));

      if (!user) {
        alert('กรุณาเข้าสู่ระบบก่อนเพิ่มสินค้าลงในตะกร้า');
        this.$router.push('/login');
        return;
      }

      try {
        // ส่ง Request ไปยัง cart_handler.php เพื่อเพิ่มสินค้า
        await this.$axios.post('/api/cart_handler.php', {
          user_id: user.user_id,
          variant_id: shoe.id, // shoe.id คือ variant_id ที่เราได้มาจาก fetchProducts()
          quantity: 1
        });
        alert(`เพิ่ม ${shoe.name} ลงตะกร้าแล้ว!`);
      } catch (error) {
        console.error('เกิดข้อผิดพลาดในการเพิ่มสินค้าลงตะกร้า:', error);
        alert('เกิดข้อผิดพลาดในการเพิ่มสินค้าลงในตะกร้า');
      }
    },
    goToCart() {
      this.$router.push('/cart');
    }
  }
};
</script>

<style scoped>
:root {
  --primary: #6C63FF;
  --secondary: #FFB86C;
  --accent: #FF6C8C;
  --bg: #1c1cac;
  --card-bg: #830404;
  --text: #000000;
  --muted: #9A8C98;
}

.shoe-store {
  max-width: 1000px;
  margin: 2rem auto;
  padding: 2rem 1rem;
  background: linear-gradient(135deg, var(--bg) 60%, #070505 100%);
  border-radius: 18px;
  box-shadow: 0 4px 24px rgba(2, 2, 2, 0.08);
}
header {
  text-align: center;
  margin-bottom: 2.5rem;
}
header h1 {
  font-size: 2.8rem;
  color: var(--primary);
  margin-bottom: 0.5rem;
  letter-spacing: 2px;
  font-weight: 700;
}
header p {
  color: var(--muted);
  font-size: 1.25rem;
  margin-bottom: 0.5rem;
}
.products {
  display: flex;
  gap: 2.5rem;
  justify-content: center;
  flex-wrap: wrap;
}
.shoe-card {
  background: linear-gradient(120deg, var(--card-bg) 80%, #000000 100%);
  border-radius: 14px;
  box-shadow: 0 2px 12px rgba(108,99,255,0.09);
  padding: 1.5rem 1rem;
  width: 240px;
  text-align: center;
  transition: box-shadow 0.2s, transform 0.2s;
  position: relative;
  overflow: hidden;
}
.shoe-card:hover {
  box-shadow: 0 8px 32px rgba(255,184,108,0.16);
  transform: translateY(-6px) scale(1.03);
}
.img-wrap {
  background: linear-gradient(120deg, #060607 60%, var(--card-bg) 100%);
  border-radius: 10px;
  padding: 0.5rem;
  margin-bottom: 1rem;
  box-shadow: 0 1px 6px rgba(255,108,140,0.07);
}
.shoe-card img {
  width: 180px;
  height: 120px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(108,99,255,0.08);
}
.shoe-card h2 {
  font-size: 1.15rem;
  margin: 0.7rem 0 0.3rem 0;
  color: var(--text);
  font-weight: 600;
}
.price {
  color: var(--accent);
  font-weight: bold;
  margin-bottom: 1rem;
  font-size: 1.1rem;
  letter-spacing: 1px;
}
button {
  background: linear-gradient(90deg, var(--primary) 70%, var(--secondary) 100%);
  color: #000000;
  border: none;
  border-radius: 6px;
  padding: 0.6rem 1.4rem;
  cursor: pointer;
  font-size: 1.05rem;
  font-weight: 500;
  transition: background 0.2s, box-shadow 0.2s;
  box-shadow: 0 1px 4px rgba(73, 66, 204, 0.849);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
}
button:hover {
  background: linear-gradient(90deg, var(--secondary) 70%, var(--primary) 100%);
  box-shadow: 0 2px 12px rgba(255,184,108,0.12);
}
.icon {
  font-size: 1.2em;
}
.cart-btn {
  margin-top: 2.5rem;
  background: linear-gradient(90deg, var(--accent) 70%, var(--primary) 100%);
  color: #020101;
  font-size: 1.15rem;
  padding: 0.8rem 2.2rem;
  border-radius: 8px;
  font-weight: 600;
  box-shadow: 0 2px 12px rgba(19, 18, 24, 0.856);
}
footer {
  text-align: center;
}
@media (max-width: 700px) {
  .products {
    flex-direction: column;
    align-items: center;
    gap: 1.5rem;
  }
  .shoe-card {
    width: 90vw;
    max-width: 320px;
  }
}
</style>