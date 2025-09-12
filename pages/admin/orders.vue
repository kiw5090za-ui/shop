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
          <th>รายการสินค้า</th>
          <th>ยอดรวม</th>
          <th>สถานะ</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="order in orders" :key="order.order_id" :class="{ 'cancelled-order': order.order_status === 'cancelled' }">
          <td>{{ order.order_id }}</td>
          <td>{{ formatDateTime(order.order_date) }}</td>
          <td>
            {{ order.first_name }} {{ order.last_name }}<br />
            <small>{{ order.address_line1 }}, {{ order.city }}</small>
          </td>
          <td>
            <div v-if="order.items && order.items.length > 0">
              <div
                v-for="item in order.items"
                :key="item.order_item_id"
                class="product-item"
              >
                <img :src="item.image_url" alt="Product" class="product-image" />
                <div class="product-details">
                  <span>{{ item.model_name }}</span>
                  <small>จำนวน: {{ item.quantity }}</small>
                </div>
                <div class="item-actions">
                  <button @click="openEditModal(item)" class="item-btn edit-btn" title="แก้ไขจำนวน">✏️</button>
                  <button @click="deleteOrderItem(item)" class="item-btn delete-btn" title="ลบสินค้า">🗑️</button>
                </div>
              </div>
            </div>
             <div v-else class="no-items">-- ไม่มีสินค้า --</div>
          </td>
          <td>฿{{ parseFloat(order.total_amount).toFixed(2) }}</td>
          <td>
            <select v-model="order.order_status" @change="updateOrderStatus(order, $event)" 
                    :class="['status-select', `status-${order.order_status.toLowerCase()}`]">
              <option v-for="status in statuses" :key="status" :value="status">
                {{ status }}
              </option>
            </select>
          </td>
          <td>
            <div class="action-buttons">
              <button @click="deleteOrder(order.order_id)" class="order-delete-btn">
                ลบออเดอร์
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="isEditModalVisible" class="modal-overlay" @click="closeEditModal">
      <div class="modal-content" @click.stop>
        <h3>แก้ไขจำนวนสินค้า</h3>
        <div v-if="editingItem" class="edit-item-info">
          <img :src="editingItem.image_url" class="edit-item-image"/>
          <p><strong>สินค้า:</strong> {{ editingItem.model_name }}</p>
          <div class="form-group">
            <label for="quantity">ใส่จำนวนใหม่:</label>
            <input type="number" id="quantity" v-model.number="editingItem.newQuantity" min="1" class="quantity-input" @keyup.enter="updateItemQuantity">
          </div>
        </div>
        <div class="modal-actions">
          <button @click="closeEditModal" class="modal-btn cancel-btn">ยกเลิก</button>
          <button @click="updateItemQuantity" class="modal-btn save-btn">บันทึก</button>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
export default {
  layout: 'admin',
  data() {
    return {
      orders: [],
      loading: true,
      isEditModalVisible: false,
      editingItem: null,
      statuses: ['pending', 'paid', 'shipped', 'delivered', 'cancelled', 'refunded'],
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
      this.loading = true;
      try {
        const response = await this.$axios.get('/admin_orders_handler.php');
        this.orders = response.data;
      } catch (error) {
        console.error('Fetch orders error:', error);
      } finally {
        this.loading = false;
      }
    },
    formatDateTime(dateTimeString) {
      if (!dateTimeString) return '-';
      const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
      return new Date(dateTimeString).toLocaleString('th-TH', options);
    },
    async updateOrderStatus(order, event) {
      const newStatus = event.target.value;
      if (!confirm(`ยืนยันการเปลี่ยนสถานะออเดอร์ #${order.order_id} เป็น ${newStatus}?`)) {
        event.target.value = order.order_status;
        return;
      }
      try {
        const response = await this.$axios.post('/admin_orders_handler.php', {
          order_id: order.order_id,
          status: newStatus,
        });
        alert(response.data.message);
        await this.fetchOrders();
      } catch (error) {
        alert('เกิดข้อผิดพลาดในการอัปเดตสถานะ');
      }
    },
    async deleteOrder(orderId) {
      if (!confirm(`ยืนยันการลบออเดอร์ #${orderId} ทั้งหมด?`)) return;
      try {
        const response = await this.$axios.delete(`/admin_orders_handler.php?order_id=${orderId}`);
        alert(response.data.message);
        await this.fetchOrders();
      } catch (error) {
        alert('เกิดข้อผิดพลาด: ' + (error.response?.data?.message || 'ไม่สามารถลบออเดอร์ได้'));
      }
    },
    async deleteOrderItem(item) {
        if (!confirm(`ยืนยันการลบ "${item.model_name}" ออกจากออเดอร์นี้?`)) return;
        try {
            const response = await this.$axios.delete(`/admin_order_items_handler.php?order_item_id=${item.order_item_id}`);
            alert(response.data.message);
            await this.fetchOrders();
        } catch (error) {
            alert('เกิดข้อผิดพลาด: ' + (error.response?.data?.message || 'ไม่สามารถลบได้'));
        }
    },
    openEditModal(item) {
      this.editingItem = { ...item, newQuantity: item.quantity };
      this.isEditModalVisible = true;
    },
    closeEditModal() {
      this.isEditModalVisible = false;
      this.editingItem = null;
    },
    async updateItemQuantity() {
      const newQuantity = this.editingItem.newQuantity;

      if (!newQuantity || newQuantity <= 0 || !Number.isInteger(newQuantity)) {
        alert('กรุณาใส่จำนวนเป็นตัวเลขจำนวนเต็มที่มากกว่า 0');
        return;
      }
      if (newQuantity === this.editingItem.quantity) {
        return this.closeEditModal();
      }

      try {
        const response = await this.$axios.put('/admin_order_items_handler.php', {
          order_item_id: this.editingItem.order_item_id,
          quantity: newQuantity,
        });
        alert(response.data.message);
        this.closeEditModal();
        await this.fetchOrders();
      } catch (error) {
        alert('เกิดข้อผิดพลาด: ' + (error.response?.data?.message || 'ไม่สามารถแก้ไขได้'));
      }
    }
  },
};
</script>

<style scoped>
.order-table { width: 100%; border-collapse: collapse; margin-top: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); background-color: #fff; }
.order-table th, .order-table td { border: 1px solid #ddd; padding: 12px 15px; text-align: left; vertical-align: top; }
.order-table th { background-color: #f2f2f2; font-weight: 600; }
.order-table tbody tr:hover { background-color: #f1f1f1; }
.status-select {
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  border: 1px solid #ccc;
  font-weight: bold;
  text-transform: capitalize;
}
.status-select.status-paid { background-color: #28a745; color: white; }
.status-select.status-pending { background-color: #ffc107; color: #333; }
.status-select.status-shipped { background-color: #17a2b8; color: white; }
.status-select.status-cancelled { background-color: #dc3545; color: white; }
.status-select.status-delivered { background-color: #6c757d; color: white; }
.status-select.status-refunded { background-color: #6f42c1; color: white; }
.product-item { display: flex; align-items: center; margin-bottom: 8px; }
.product-item:last-child { margin-bottom: 0; }
.product-image { width: 50px; height: 50px; object-fit: cover; margin-right: 10px; border-radius: 4px; }
.product-details { flex-grow: 1; display: flex; flex-direction: column; }
.product-details small { color: #666; font-size: 0.85rem; }
td small { font-size: 0.85rem; color: #555; }
.item-actions { display: flex; gap: 6px; margin-left: 10px; }
.item-btn { background: none; border: 1px solid transparent; cursor: pointer; font-size: 1rem; padding: 4px; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; transition: background-color 0.2s; }
.edit-btn:hover { background-color: #e0e7ff; }
.delete-btn:hover { background-color: #fee2e2; }
.action-buttons { display: flex; flex-direction: column; gap: 8px; }
.order-delete-btn { background-color: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.9rem; }
.no-items { color: #999; font-style: italic; }
.modal-overlay {
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background-color: rgba(0, 0, 0, 0.6);
  display: flex; justify-content: center; align-items: center;
  z-index: 1000;
}
.modal-content {
  background: white; padding: 2rem; border-radius: 8px;
  width: 90%; max-width: 400px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}
.modal-content h3 { margin-top: 0; margin-bottom: 1.5rem; }
.edit-item-info { display: flex; flex-direction: column; align-items: center; gap: 1rem; }
.edit-item-image { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
.form-group { width: 100%; }
.form-group label { display: block; margin-bottom: 0.5rem; text-align: center; }
.quantity-input {
  width: 100%; padding: 0.75rem; border: 1px solid #ccc;
  border-radius: 4px; font-size: 1.2rem; text-align: center;
}
.modal-actions {
  margin-top: 1.5rem; display: flex; justify-content: flex-end; gap: 1rem;
}
.modal-btn {
  padding: 0.6rem 1.2rem; border-radius: 6px; border: none;
  cursor: pointer; font-weight: 500; font-size: 1rem;
}
.cancel-btn { background-color: #f1f3f5; border: 1px solid #dee2e6; }
.save-btn { background-color: #007bff; color: white; }
.save-btn:hover { background-color: #0056b3; }
.cancelled-order {
  background-color: #f8d7da;
  text-decoration: line-through;
  opacity: 0.7;
}
</style>