<?php
include 'connectdb.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

if ($method === 'POST') {
    if (!isset($data->order_id) || !isset($data->user_id)) {
        http_response_code(400);
        echo json_encode(['message' => 'ข้อมูลที่ส่งมาไม่ครบถ้วน']);
        exit();
    }

    $order_id = intval($data->order_id);
    $user_id = intval($data->user_id);

    $conn->begin_transaction();

    try {
        // 1. ตรวจสอบว่าออเดอร์เป็นของผู้ใช้คนนี้จริง และสถานะสามารถยกเลิกได้
        $stmt_verify = $conn->prepare("SELECT order_status FROM orders WHERE order_id = ? AND user_id = ?");
        $stmt_verify->bind_param("ii", $order_id, $user_id);
        $stmt_verify->execute();
        $result = $stmt_verify->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("ไม่พบออเดอร์ หรือคุณไม่มีสิทธิ์ยกเลิกออเดอร์นี้");
        }

        $order = $result->fetch_assoc();
        if (!in_array($order['order_status'], ['pending', 'paid'])) {
            throw new Exception("ไม่สามารถยกเลิกออเดอร์ที่อยู่ในสถานะ '" . $order['order_status'] . "' ได้");
        }

        // 2. ดึงรายการสินค้าทั้งหมดในออเดอร์เพื่อนำไปคืนสต็อก
        $stmt_get_items = $conn->prepare("SELECT variant_id, quantity FROM order_items WHERE order_id = ?");
        $stmt_get_items->bind_param("i", $order_id);
        $stmt_get_items->execute();
        $items_result = $stmt_get_items->get_result();
        $items_to_restock = $items_result->fetch_all(MYSQLI_ASSOC);

        // 3. คืนสต็อกสินค้าแต่ละรายการ
        $stmt_restock = $conn->prepare("UPDATE product_variants SET quantity_in_stock = quantity_in_stock + ? WHERE variant_id = ?");
        foreach ($items_to_restock as $item) {
            $stmt_restock->bind_param("ii", $item['quantity'], $item['variant_id']);
            $stmt_restock->execute();
        }

        // 4. อัปเดตสถานะออเดอร์เป็น 'cancelled'
        $stmt_cancel = $conn->prepare("UPDATE orders SET order_status = 'cancelled' WHERE order_id = ?");
        $stmt_cancel->bind_param("i", $order_id);
        $stmt_cancel->execute();

        $conn->commit();
        http_response_code(200);
        echo json_encode(['message' => 'ยกเลิกออเดอร์สำเร็จแล้ว']);

    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการยกเลิกออเดอร์: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
}

$conn->close();
?>