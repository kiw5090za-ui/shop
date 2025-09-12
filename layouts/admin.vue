<template>
  <div>
    <header class="admin-header">
      <nav>
        <NuxtLink to="/admin/orders">จัดการออเดอร์</NuxtLink>
        <NuxtLink to="/admin/products">จัดการสินค้า</NuxtLink>
        <a href="#" @click.prevent="logout">ออกจากระบบ</a>
      </nav>
    </header>
    <main class="admin-content">
      <Nuxt />
    </main>
  </div>
</template>

<script>
export default {
  methods: {
    logout() {
      localStorage.removeItem('admin');
      localStorage.removeItem('user');
      this.$router.push('/login');
    }
  }
}
</script>

<style scoped>
.admin-header {
  background-color: #34495e;
  padding: 1rem;
  color: white;
}
.admin-header nav {
  display: flex;
  gap: 1.5rem;
  max-width: 1200px;
  margin: 0 auto;
}
.admin-header a {
  color: white;
  text-decoration: none;
  font-weight: bold;
}
.admin-header a:hover {
  text-decoration: underline;
}
.admin-content {
  max-width: 1200px;
  margin: 2rem auto;
  padding: 1rem;
}
</style>