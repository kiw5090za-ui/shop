<template>
  <div>
    <h1>จัดการสินค้า</h1>
    
    <div class="add-product-form">
      <h2>เพิ่มสินค้าใหม่</h2>
      <form @submit.prevent="addProduct">
        <input v-model="newProduct.model_name" placeholder="ชื่อรุ่น" required />
        <textarea v-model="newProduct.description" placeholder="คำอธิบาย" required></textarea>

        <select v-model.number="newProduct.brand_id" required>
          <option :value="null" disabled>-- เลือกแบรนด์ --</option>
          <option v-for="brand in brands" :key="brand.brand_id" :value="brand.brand_id">
            {{ brand.brand_name }}
          </option>
        </select>
        
        <select v-model.number="newProduct.category_id" required>
          <option :value="null" disabled>-- เลือกหมวดหมู่ --</option>
          <option v-for="category in categories" :key="category.category_id" :value="category.category_id">
            {{ category.category_name }}
          </option>
        </select>
        
        <input v-model="newProduct.sku" placeholder="SKU" required />
        <input v-model="newProduct.color" placeholder="สี" />
        <input v-model="newProduct.size" placeholder="ขนาด" />
        <input v-model.number="newProduct.selling_price" type="number" step="0.01" placeholder="ราคา" required />
        <input v-model.number="newProduct.quantity_in_stock" type="number" placeholder="จำนวนในสต็อก" required />
        <input v-model="newProduct.image_url" placeholder="URL รูปภาพ" />
        <button type="submit">เพิ่มสินค้า</button>
      </form>
    </div>

    <h2>รายการสินค้าทั้งหมด</h2>
    <div v-if="loading">กำลังโหลด...</div>
    <table v-else class="product-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>ชื่อรุ่น</th>
          <th>แบรนด์</th>
          <th>ราคา</th>
          <th>สต็อก</th>
          <th>สถานะ</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="product in products" :key="product.variant_id">
          <td>{{ product.product_id }}</td>
          <td>{{ product.model_name }}</td>
          <td>{{ product.brand_name }}</td>
          <td>฿{{ parseFloat(product.selling_price).toFixed(2) }}</td>
          <td>{{ product.quantity_in_stock }}</td>
          <td>{{ product.is_active ? 'Active' : 'Inactive' }}</td>
          <td>
            <button @click="deleteProduct(product.product_id)" class="delete-btn">ลบ</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  layout: 'admin',
  data() {
    return {
      products: [],
      loading: true,
      brands: [],
      categories: [],
      newProduct: {
        model_name: '', description: '', brand_id: null, category_id: null,
        sku: '', color: '', size: '', selling_price: null, quantity_in_stock: null, image_url: ''
      }
    };
  },
  async mounted() {
    if (!localStorage.getItem('admin')) {
      return this.$router.push('/login');
    }
    await this.fetchFormData();
    await this.fetchProducts();
  },
  methods: {
    async fetchFormData() {
        try {
            const response = await this.$axios.get('/admin_form_data_handler.php');
            this.brands = response.data.brands;
            this.categories = response.data.categories;
        } catch (error) {
            alert('ไม่สามารถดึงข้อมูลแบรนด์และหมวดหมู่ได้');
        }
    },
    async fetchProducts() {
      this.loading = true;
      try {
        const response = await this.$axios.get('/admin_products_handler.php');
        this.products = response.data;
      } catch (error) {
        alert('ไม่สามารถดึงข้อมูลสินค้าได้');
      } finally {
        this.loading = false;
      }
    },
    async addProduct() {
      try {
        const response = await this.$axios.post('/admin_products_handler.php', this.newProduct);
        alert(response.data.message);
        this.newProduct = { model_name: '', description: '', brand_id: null, category_id: null, sku: '', color: '', size: '', selling_price: null, quantity_in_stock: null, image_url: '' };
        await this.fetchProducts();
      } catch (error) {
        alert('เกิดข้อผิดพลาดในการเพิ่มสินค้า');
      }
    },
    async deleteProduct(productId) {
      if (!confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้านี้?')) return;
      try {
        const response = await this.$axios.delete(`/admin_products_handler.php?product_id=${productId}`);
        alert(response.data.message);
        await this.fetchProducts();
      } catch (error) {
        alert('เกิดข้อผิดพลาดในการลบสินค้า');
      }
    }
  }
};
</script>

<style scoped>
.add-product-form { margin-bottom: 2rem; padding: 1.5rem; border: 1px solid #ddd; border-radius: 8px; }
.add-product-form h2 { margin-top: 0; }
.add-product-form form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
.add-product-form input, .add-product-form select, .add-product-form textarea { padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
.add-product-form button { grid-column: 1 / -1; padding: 0.75rem; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
.product-table { width: 100%; border-collapse: collapse; }
.product-table th, .product-table td { border: 1px solid #ddd; padding: 8px; }
.delete-btn { background-color: #ef4444; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
</style>