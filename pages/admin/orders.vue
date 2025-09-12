<template>
  <div>
    <h1>จัดการออเดอร์</h1>
    <div v-if="loading">กำลังโหลดข้อมูล...</div>
    <table v-else class="order-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>วันที่</th>
          <th>ลูกค้า</th>
          <th>ที่อยู่</th>
          <th>ยอดรวม</th>
          <th>สถานะ</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="order in orders" :key="order.order_id">
          <td>{{ order.order_id }}</td>
          <td>{{ new Date(order.order_date).toLocaleDateString() }}</td>
          <td>{{ order.first_name }} {{ order.last_name }}</td>
          <td>{{ order.address_line1 }}, {{ order.city }} {{ order.postal_code }}</td>
          <td>฿{{ parseFloat(order.total_amount).toFixed(2) }}</td>
          <td>{{ order.order_status }}</td>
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
      orders: [],
      loading: true,
    };
  },
  async mounted() {
    if (!localStorage.getItem('admin')) {
      return this.$router.push('/login');
    }
    await this.fetchOrders();
  },
  methods: {
    async fetchOrders() {
      try {
        const response = await this.$axios.get('/admin_orders_handler.php');
        this.orders = response.data;
      } catch (error) {
        alert('ไม่สามารถดึงข้อมูลออเดอร์ได้');
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>

<style scoped>
.order-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
.order-table th, .order-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
.order-table th { background-color: #f2f2f2; }
</style>