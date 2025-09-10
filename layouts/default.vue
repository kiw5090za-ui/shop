<template>
  <div>
    <TopBar />

    <main class="page-content">
      <Nuxt />
    </main>
  </div>
</template>

<script>
// นำเข้าคอมโพเนนต์ TopBar ที่เราสร้างไว้ในโฟลเดอร์ components
import TopBar from '~/components/TopBar.vue';

export default {
  // ประกาศให้ Nuxt รู้จักคอมโพเนนต์ TopBar
  components: {
    TopBar
  }
};
</script>

<style>
/* สไตล์ที่ใช้สำหรับทั้งเว็บไซต์
  สามารถปรับแต่งสีพื้นหลัง, ฟอนต์, หรือการจัดวางโดยรวมได้ที่นี่
*/
html, body {
  margin: 0;
  padding: 0;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  background-color: #fdfcfc; /* สีพื้นหลังอ่อน ๆ เพื่อให้ดูสบายตา */
}

/* สไตล์สำหรับเนื้อหาหลักของหน้าเว็บ
  เพื่อให้มีระยะห่างจากขอบและดูเป็นระเบียบ
*/
.page-content {
  padding: 20px;
  max-width: 1200px;
  margin: 0 auto; /* จัดกึ่งกลางเนื้อหา */
}
</style>