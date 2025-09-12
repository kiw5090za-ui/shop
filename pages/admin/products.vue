<template>
  <div class="product-management-container">
    <header class="page-header">
      <h1>จัดการสินค้า</h1>
    </header>

    <div class="add-product-form-container">
      <h2>เพิ่มสินค้าใหม่</h2>
      <form @submit.prevent="addProduct" class="add-product-form">
        <div class="form-row">
          <div class="form-group">
            <label>ชื่อรุ่น</label>
            <input v-model="newProduct.model_name" placeholder="เช่น Air Max 270" required />
          </div>
          <div class="form-group">
            <label>คำอธิบาย</label>
            <input v-model="newProduct.description" placeholder="คำอธิบายสั้นๆ เกี่ยวกับสินค้า" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>แบรนด์</label>
            <select v-model.number="newProduct.brand_id" required>
              <option :value="null" disabled>-- เลือกแบรนด์ --</option>
              <option v-for="brand in brands" :key="brand.brand_id" :value="brand.brand_id">
                {{ brand.brand_name }}
              </option>
            </select>
          </div>
          <div class="form-group">
            <label>หมวดหมู่</label>
            <select v-model.number="newProduct.category_id" required>
              <option :value="null" disabled>-- เลือกหมวดหมู่ --</option>
              <option v-for="category in categories" :key="category.category_id" :value="category.category_id">
                {{ category.category_name }}
              </option>
            </select>
          </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>ราคา</label>
                <input v-model.number="newProduct.selling_price" type="number" step="0.01" placeholder="0.00" required />
            </div>
            <div class="form-group">
                <label>จำนวนในสต็อก</label>
                <input v-model.number="newProduct.quantity_in_stock" type="number" placeholder="0" required />
            </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="add-btn">
            <i class="fas fa-plus-circle"></i> เพิ่มสินค้า
          </button>
        </div>
      </form>
    </div>

    <div class="product-list-container">
        <h2>รายการสินค้าทั้งหมด</h2>
        <div v-if="loading" class="loading-state">กำลังโหลด...</div>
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
            <td class="product-name-cell">
                <img :src="product.image_url || 'https://via.placeholder.com/40'" :alt="product.model_name" class="product-thumbnail">
                <span>{{ product.model_name }}</span>
            </td>
            <td>{{ product.brand_name }}</td>
            <td>฿{{ parseFloat(product.selling_price).toFixed(2) }}</td>
            <td>{{ product.quantity_in_stock }}</td>
            <td>
                <span :class="['status-badge', product.is_active ? 'active' : 'inactive']">
                {{ product.is_active ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td>
                <button @click="deleteProduct(product.product_id)" class="delete-btn">
                    <i class="fas fa-trash-alt"></i> ลบ
                </button>
            </td>
            </tr>
        </tbody>
        </table>
    </div>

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
        model_name: '',
        description: '',
        brand_id: null,
        category_id: null,
        selling_price: null,
        quantity_in_stock: null,
      },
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
        // เพิ่มค่าว่างสำหรับ field ที่เราลบออกจากฟอร์ม
        const payload = {
            ...this.newProduct,
            sku: '',
            color: '',
            size: '',
            image_url: ''
        };
        const response = await this.$axios.post(
          '/admin_products_handler.php',
          payload
        );
        alert(response.data.message);
        this.newProduct = {
          model_name: '', description: '', brand_id: null, category_id: null,
          selling_price: null, quantity_in_stock: null
        };
        await this.fetchProducts();
      } catch (error) {
        alert('เกิดข้อผิดพลาดในการเพิ่มสินค้า');
      }
    },
    async deleteProduct(productId) {
      if (!confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้านี้?')) return;
      try {
        const response = await this.$axios.delete(
          `/admin_products_handler.php?product_id=${productId}`
        );
        alert(response.data.message);
        await this.fetchProducts();
      } catch (error) {
        alert('เกิดข้อผิดพลาดในการลบสินค้า');
      }
    },
  },
};
</script>

<style scoped>
.product-management-container {
  padding: 1.5rem 2rem;
  font-family: 'Sarabun', sans-serif;
}
.page-header h1 {
  font-size: 2rem;
  margin-bottom: 1.5rem;
}

/* Form Styles */
.add-product-form-container {
  background-color: #ffffff;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  margin-bottom: 2rem;
}
.add-product-form-container h2 {
  margin-top: 0;
  margin-bottom: 1.5rem;
  font-size: 1.4rem;
  border-bottom: 1px solid #eee;
  padding-bottom: 1rem;
}
.add-product-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}
.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}
.form-group {
  display: flex;
  flex-direction: column;
}
.form-group label {
  margin-bottom: 0.5rem;
  font-weight: 600;
  font-size: 0.9rem;
  color: #333;
}
.form-group input,
.form-group select {
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.form-group input:focus,
.form-group select:focus {
  outline: none;
  border-color: #007bff;
  box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
}
.form-actions {
  display: flex;
  justify-content: flex-end;
}
.add-btn {
  background-color: #28a745;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: background-color 0.2s;
}
.add-btn:hover {
  background-color: #218838;
}

/* Table Styles */
.product-list-container h2 {
    font-size: 1.4rem;
    margin-bottom: 1rem;
}
.product-table {
  width: 100%;
  border-collapse: collapse;
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  overflow: hidden;
}
.product-table th,
.product-table td {
  padding: 1rem;
  text-align: left;
  border-bottom: 1px solid #dee2e6;
}
.product-table th {
  background-color: #f8f9fa;
  font-weight: 600;
  font-size: 0.9rem;
}
.product-table tbody tr:hover {
  background-color: #f1f3f5;
}
.product-name-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}
.product-thumbnail {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 4px;
}
.status-badge {
    padding: 0.25rem 0.6rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
    color: white;
}
.status-badge.active {
    background-color: #20c997;
}
.status-badge.inactive {
    background-color: #6c757d;
}
.delete-btn {
  background-color: #dc3545;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  transition: background-color 0.2s;
}
.delete-btn:hover {
  background-color: #c82333;
}
</style>