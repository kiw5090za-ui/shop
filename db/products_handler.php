<?php
include 'connectdb.php';

// เราจะดึงข้อมูลสินค้าทั้งหมด (products) และรายละเอียด (variants)
// ในระบบจริงอาจจะต้องมีการแบ่งหน้า (pagination) แต่สำหรับตัวอย่างนี้จะดึงมาทั้งหมด
$sql = "SELECT
            p.product_id,
            p.model_name,
            p.description,
            b.brand_name,
            c.category_name,
            pv.variant_id,
            pv.sku,
            pv.color,
            pv.size,
            pv.selling_price,
            pv.quantity_in_stock,
            pv.image_url
        FROM products p
        JOIN brands b ON p.brand_id = b.brand_id
        JOIN categories c ON p.category_id = c.category_id
        JOIN product_variants pv ON p.product_id = pv.product_id
        WHERE p.is_active = 1 AND pv.quantity_in_stock > 0
        ORDER BY p.release_date DESC, p.model_name";

$result = $conn->query($sql);

if ($result) {
    $products = $result->fetch_all(MYSQLI_ASSOC);
    http_response_code(200);
    echo json_encode($products);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'เกิดข้อผิดพลาดในการดึงข้อมูลสินค้า: ' . $conn->error]);
}

$conn->close();
?>