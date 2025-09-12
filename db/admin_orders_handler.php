<?php
include 'connectdb.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // --- โค้ดเดิมสำหรับดึงข้อมูลออเดอร์ทั้งหมด (ไม่มีการเปลี่ยนแปลง) ---
    $sql = "SELECT
                o.order_id, o.order_date, o.total_amount, o.order_status,
                u.first_name, u.last_name,
                a.address_line1, a.city, a.province, a.postal_code, a.country
            FROM orders AS o
            JOIN users AS u ON o.user_id = u.user_id
            JOIN addresses AS a ON o.shipping_address_id = a.address_id
            ORDER BY o.order_date DESC";
    $result = $conn->query($sql);
    if ($result) {
        $orders = $result->fetch_all(MYSQLI_ASSOC);
        $stmt_items = $conn->prepare("SELECT oi.order_item_id, oi.quantity, oi.price_per_unit, p.model_name, pv.image_url, pv.variant_id FROM order_items oi JOIN product_variants pv ON oi.variant_id = pv.variant_id JOIN products p ON pv.product_id = p.product_id WHERE oi.order_id = ?");
        foreach ($orders as $key => $order) {
            $stmt_items->bind_param("i", $order['order_id']);
            $stmt_items->execute();
            $orders[$key]['items'] = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        $stmt_items->close();
        http_response_code(200);
        echo json_encode($orders);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการดึงข้อมูลออเดอร์: ' . $conn->error]);
    }
} elseif ($method === 'POST') {
    // --- โค้ดเดิมสำหรับอัปเดตสถานะ (ไม่มีการเปลี่ยนแปลง) ---
    $data = json_decode(file_get_contents("php://input"));
    if (!isset($data->order_id) || !isset($data->status)) {
        http_response_code(400);
        echo json_encode(['message' => 'ข้อมูลที่ส่งมาไม่ครบถ้วน']);
        exit();
    }
    $order_id = intval($data->order_id);
    $status = $conn->real_escape_string($data->status);
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $status, $order_id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'อัปเดตสถานะออเดอร์สำเร็จ']);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการอัปเดตสถานะ: ' . $stmt->error]);
    }
    $stmt->close();
} elseif ($method === 'DELETE') {
    // --- เพิ่มส่วนนี้เข้าไปใหม่ ---
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    if ($order_id <= 0) {
        http_response_code(400);
        echo json_encode(['message' => 'ไม่ได้ระบุ Order ID']);
        exit();
    }
    
    $conn->begin_transaction();
    try {
        // 1. ดึงรายการสินค้าทั้งหมดในออเดอร์เพื่อนำไปคืนสต็อก
        $stmt_get_items = $conn->prepare("SELECT variant_id, quantity FROM order_items WHERE order_id = ?");
        $stmt_get_items->bind_param("i", $order_id);
        $stmt_get_items->execute();
        $items_result = $stmt_get_items->get_result();
        $items = $items_result->fetch_all(MYSQLI_ASSOC);
        
        // 2. คืนสต็อกสินค้าแต่ละรายการ
        $stmt_restock = $conn->prepare("UPDATE product_variants SET quantity_in_stock = quantity_in_stock + ? WHERE variant_id = ?");
        foreach($items as $item) {
            $stmt_restock->bind_param("ii", $item['quantity'], $item['variant_id']);
            $stmt_restock->execute();
        }
        
        // 3. ลบออเดอร์ (รายการสินค้าใน order_items จะถูกลบตามไปด้วยเพราะตั้งค่า ON DELETE CASCADE ไว้)
        $stmt_delete = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
        $stmt_delete->bind_param("i", $order_id);
        $stmt_delete->execute();

        $conn->commit();
        http_response_code(200);
        echo json_encode(['message' => 'ลบออเดอร์สำเร็จ และสินค้าถูกนำกลับเข้าสต็อกแล้ว']);
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการลบออเดอร์: ' . $e->getMessage()]);
    }
}

$conn->close();
?>