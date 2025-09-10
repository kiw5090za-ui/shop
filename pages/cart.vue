<template>
    <div class="cart-container">
        <h1>ตะกร้าสินค้า</h1>
        <div v-if="cartItems.length === 0" class="empty-cart">
            ไม่มีสินค้าที่เลือก
        </div>
        <div v-else>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>สินค้า</th>
                        <th>จำนวน</th>
                        <th>ราคา/ชิ้น</th>
                        <th>ราคารวม</th>
                        <th>ลบ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in cartItems" :key="item.id">
                        <td>{{ item.name }}</td>
                        <td>{{ item.quantity }}</td>
                        <td>{{ formatPrice(item.price) }}</td>
                        <td>{{ formatPrice(item.price * item.quantity) }}</td>
                        <td>
                            <button @click="removeItem(item.id)" class="remove-btn">ลบ</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="cart-summary">
                <span>ราคารวมทั้งหมด: </span>
                <span class="total-price">{{ formatPrice(totalPrice) }} บาท</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'

// ตัวอย่าง mock ข้อมูล cart (ควรเชื่อมกับ store หรือ localStorage จริง)
const cartItems = ref([
    // ตัวอย่างสินค้า
    // { id: 1, name: 'สินค้า A', price: 100, quantity: 2 },
    // { id: 2, name: 'สินค้า B', price: 150, quantity: 1 },
])

// คำนวณราคารวม
const totalPrice = computed(() =>
    cartItems.value.reduce((sum, item) => sum + item.price * item.quantity, 0)
)

// ลบสินค้าออกจากตะกร้า
function removeItem(id) {
    cartItems.value = cartItems.value.filter(item => item.id !== id)
}

// ฟอร์แมตราคา
function formatPrice(price) {
    return price.toLocaleString('th-TH', { minimumFractionDigits: 2 })
}
</script>

<style scoped>
.cart-container {
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    padding: 32px;
}
h1 {
    text-align: center;
    margin-bottom: 24px;
    color: #2d3748;
}
.cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 24px;
}
.cart-table th, .cart-table td {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
}
.cart-table th {
    background: #f7fafc;
    color: #4a5568;
}
.remove-btn {
    background: #e53e3e;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 6px 16px;
    cursor: pointer;
    transition: background 0.2s;
}
.remove-btn:hover {
    background: #c53030;
}
.cart-summary {
    text-align: right;
    font-size: 1.2em;
    margin-top: 16px;
}
.total-price {
    color: #3182ce;
    font-weight: bold;
    margin-left: 8px;
}
.empty-cart {
    text-align: center;
    color: #a0aec0;
    font-size: 1.1em;
    padding: 40px 0;
}
</style>