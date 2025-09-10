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
      shoes: [
        {
          id: 1,
          name: 'Nike Air Max',
          price: 3500,
          image: 'https://encrypted-tbn0.gstatic.com/shopping?q=tbn:ANd9GcRw3-rPXEnzg2OZtXA-zXc8x_nTM9FDbqiaN0iSsplvI8chBndOWv9YpvH6KcpH4fhoFuXVdmFAiOieFPNrJELMjXn_mI6rX8BKnEaooh0xdS1Wu_58fwSzGczBx37JFl-L4vA&usqp=CAc'
        },
        {
          id: 2,
          name: 'Nike Offcourt Adjust',
          price: 1400,
          image: 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/c125be2d-52c3-4dcb-9f70-268993ffcdf2/NIKE+OFFCOURT+ADJUST+SLIDE.png'
        },
        {
          id: 3,
          name: 'Nike Air Force 1 \'07 LV8',
          price: 4700,
          image: 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/c3d437a4-3537-4cf2-968e-271fadd8f702/AIR+FORCE+1+%2707+LV8.png'
        },
        {
          id: 1,
          name: 'Nike Air Max Plus',
          price: 4080,
          image: 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/47b7945e-a379-4c24-b9df-98f4eef178e5/NIKE+AIR+MAX+PLUS.png'
        },
        {
          id: 2,
          name: 'Nike Dunk Low Retro',
          price: 3700,
          image: 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/b1bcbca4-e853-4df7-b329-5be3c61ee057/NIKE+DUNK+LOW+RETRO.png'
        },
        {
          id: 3,
          name: 'Nike Calm RealTree',
          price: 2100,
          image: 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/b1eea62c-2891-4623-a9bd-410c4be02f24/NIKE+CALM+SLIDE+-+REALTREE.png'
        },
        {
          id: 1,
          name: 'Nike Dunk Low Retro SE',
          price: 4700,
          image: 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcQgGHZwnwlj0qiByIvB-Aqf8VmOn-uGPwFRJpaFfaJ3DSLqD3HhGX5AQuj9PZwpEhsP0DbB3nVj5t_HkF1s1wsBVw27X527JMMQQenaCraQHMhu4j4ixnDRd38Oa42HSXUJkjJB5d8&usqp=CAc'
        },
        {
          name: 'Nike Air Monarch IV',
          price: 1900,
          image: 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/d43b949c-246a-4964-8a5c-23f354a4e542/AIR+MONARCH+IV.png'
        },
        {
          id: 3,
          name: 'Nike Zoom Vomero 5',
          price: 6000,
          image: 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/6ee405ce-2fcb-4bdf-8a75-fea640ed4db7/NIKE+ZOOM+VOMERO+5.png'
        }
      ]
    }
  },
  methods: {
    addToCart(shoe) {
      alert(`เพิ่ม ${shoe.name} ลงตะกร้าแล้ว!`)
    },
    goToCart() {
      this.$router.push('/cart')
    }
  }
}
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