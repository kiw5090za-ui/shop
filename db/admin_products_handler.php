<?php
include 'connectdb.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

if ($method === 'GET') {
    // ดึงข้อมูลสินค้าทั้งหมดสำหรับหน้าแอดมิน (รวมสินค้าที่ไม่มีในสต็อกและไม่ active)
    $sql = "SELECT
                p.product_id, p.model_name, p.description, p.is_active,
                b.brand_name,
                pv.variant_id,
                pv.selling_price, pv.quantity_in_stock, pv.image_url
            FROM products p
            JOIN brands b ON p.brand_id = b.brand_id
            JOIN product_variants pv ON p.product_id = pv.product_id
            ORDER BY p.product_id DESC, pv.variant_id";

    $result = $conn->query($sql);

    if ($result) {
        $products = $result->fetch_all(MYSQLI_ASSOC);
        http_response_code(200);
        echo json_encode($products);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการดึงข้อมูลสินค้า: ' . $conn->error]);
    }
} elseif ($method === 'POST') {
    // เพิ่มสินค้าใหม่
    if (!isset($data->model_name) || !isset($data->brand_id) || !isset($data->category_id) || !isset($data->selling_price) || !isset($data->quantity_in_stock)) {
        http_response_code(400);
        echo json_encode(['message' => 'ข้อมูลที่ส่งมาไม่ครบถ้วน']);
        exit();
    }

    $conn->begin_transaction();
    try {
        // 1. เพิ่มข้อมูลลงในตาราง products
        $stmt_product = $conn->prepare("INSERT INTO products (model_name, description, brand_id, category_id, is_active) VALUES (?, ?, ?, ?, 1)");
        $stmt_product->bind_param("ssii", $data->model_name, $data->description, $data->brand_id, $data->category_id);
        $stmt_product->execute();
        $product_id = $conn->insert_id;

        // 2. เพิ่มข้อมูลลงในตาราง product_variants
        $stmt_variant = $conn->prepare("INSERT INTO product_variants (product_id, selling_price, quantity_in_stock) VALUES (?, ?, ?)");
        $stmt_variant->bind_param("idi", $product_id, $data->selling_price, $data->quantity_in_stock);
        $stmt_variant->execute();

        $conn->commit();
        http_response_code(201);
        echo json_encode(['message' => 'เพิ่มสินค้าสำเร็จแล้ว']);

    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการเพิ่มสินค้า: ' . $e->getMessage()]);
    }

} elseif ($method === 'DELETE') {
    // ลบสินค้า
    $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
    if ($product_id <= 0) {
        http_response_code(400);
        echo json_encode(['message' => 'ไม่ได้ระบุ Product ID']);
        exit();
    }

    // การตั้งค่า ON DELETE CASCADE ในฐานข้อมูลจะช่วยลบข้อมูลใน product_variants ที่เกี่ยวข้องโดยอัตโนมัติ
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            http_response_code(200);
            echo json_encode(['message' => 'ลบสินค้าสำเร็จแล้ว']);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'ไม่พบสินค้าที่ต้องการลบ']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการลบสินค้า: ' . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>