<template>
  <nav class="top-bar">
    <div class="logo-section">
      <NuxtLink to="/">DinoShop</NuxtLink>
    </div>
    <div class="right-side-actions">
      <div class="nav-links">
        <NuxtLink to="/register">สมัครสามชิก</NuxtLink>
        <NuxtLink to="/login">เข้าสู่ระบบ</NuxtLink>
         <NuxtLink to="/cart">ตะกร้าสินค้า</NuxtLink>
         <NuxtLink to="/order-status">สถานะการสั่งซื้อ</NuxtLink>
        <NuxtLink to="/contact">ติดต่อเรา</NuxtLink>
        <NuxtLink to="/logout">ออกจากระบบ</NuxtLink>
      </div>
      <div class="user-actions">
        <button><i class="fas fa-bell"></i></button>
        <button><i class="fas fa-user-circle"></i></button>
      </div>
    </div>
  </nav>
</template>

<style scoped>
.top-bar {
  display: flex;
  justify-content: space-between; /* คงไว้เพื่อแยกโลโก้ไปซ้าย และเมนูไปขวา */
  align-items: center;
  padding: 1rem 2rem;
  background-color: #010102;
  color: white;
}

.logo-section a {
  font-size: 1.5rem;
  font-weight: bold;
  color: rgb(255, 255, 255);
  text-decoration: none;
}

.right-side-actions {
  display: flex;
  align-items: center;
}

.nav-links a {
  margin-left: 1.5rem;
  color: rgb(255, 255, 255);
  text-decoration: none;
  transition: color 0.2s;
}

.nav-links a:hover {
  color: #fcfcfd;
}

.user-actions button {
  background: none;
  border: none;
  color: white;
  font-size: 1.2rem;
  margin-left: 1rem;
  cursor: pointer;
}
</style>