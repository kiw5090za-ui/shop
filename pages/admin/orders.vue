<template>
  <div>
    <h1>จัดการออเดอร์</h1>
    <div v-if="loading">กำลังโหลดข้อมูล...</div>
    <div v-else-if="orders.length === 0" class="no-orders">
      <p>ยังไม่มีรายการสั่งซื้อ</p>
    </div>
    <table v-else class="order-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>วันที่สั่งซื้อ</th>
          <th>ลูกค้า</th>
          <th>ที่อยู่จัดส่ง</th>
          <th>ยอดรวม</th>
          <th>สถานะ</th>
          <th>จัดการ</th> </tr>
      </thead>
      <tbody>
        <tr v-for="order in orders" :key="order.order_id">
          <td>{{ order.order_id }}</td>
          <td>{{ formatDateTime(order.order_date) }}</td>
          <td>{{ order.first_name }} {{ order.last_name }}</td>
          <td>{{ order.address_line1 }}, {{ order.city }} {{ order.postal_code }}</td>
          <td>฿{{ parseFloat(order.total_amount).toFixed(2) }}</td>
          <td>
            <span :class="['status', `status-${order.order_status.toLowerCase()}`]">
              {{ order.order_status }}
            </span>
          </td>
          <td>
            <button
              v-if="order.order_status === 'paid'"
              @click="shipOrder(order)"
              class="ship-btn"
            >
              จัดส่งสินค้า
            </button>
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
        console.error('Fetch orders error:', error);
      } finally {
        this.loading = false;
      }
    },
    formatDateTime(dateTimeString) {
      if (!dateTimeString) return '-';
      const options = {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      };
      return new Date(dateTimeString).toLocaleString('th-TH', options);
    },
    // --- ฟังก์ชันที่เพิ่มเข้ามาใหม่ ---
    async shipOrder(order) {
      if (!confirm(`คุณต้องการยืนยันการจัดส่งออเดอร์ #${order.order_id} ใช่หรือไม่?`)) {
        return;
      }
      try {
        const response = await this.$axios.post('/admin_orders_handler.php', {
          order_id: order.order_id,
          status: 'shipped' // กำหนดสถานะใหม่เป็น 'shipped'
        });

        alert(response.data.message);

        // อัปเดตสถานะในหน้าเว็บทันทีโดยไม่ต้องรีเฟรช
        const orderToUpdate = this.orders.find(o => o.order_id === order.order_id);
        if (orderToUpdate) {
          orderToUpdate.order_status = 'shipped';
        }
      } catch (error) {
        alert('เกิดข้อผิดพลาดในการอัปเดตสถานะ');
        console.error('Ship order error:', error);
      }
    }
  },
};
</script>

<style scoped>
.order-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  background-color: #fff;
}
.order-table th, .order-table td {
  border: 1px solid #ddd;
  padding: 12px 15px;
  text-align: left;
  vertical-align: top;
}
.order-table th {
  background-color: #f2f2f2;
  font-weight: 600;
}
.order-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}
.order-table tbody tr:hover {
  background-color: #f1f1f1;
}
.no-orders {
  text-align: center;
  margin-top: 2rem;
  font-size: 1.2rem;
  color: #888;
}
.status {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  color: white;
  font-weight: bold;
  text-transform: capitalize;
  font-size: 0.9rem;
}
.status-paid {
  background-color: #28a745;
}
.status-pending {
  background-color: #ffc107;
  color: #333;
}
.status-shipped {
  background-color: #17a2b8;
}
.status-cancelled {
  background-color: #dc3545;
}

/* --- สไตล์สำหรับปุ่มจัดส่ง --- */
.ship-btn {
  background-color: #007bff;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: background-color 0.2s;
}
.ship-btn:hover {
  background-color: #0056b3;
}
</style>