<?php
include 'connectdb.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // 1. ดึงข้อมูลออเดอร์หลัก
    $sql_orders = "SELECT
                o.order_id,
                o.order_date,
                o.total_amount,
                o.order_status,
                u.first_name,
                u.last_name,
                a.address_line1, a.city, a.province, a.postal_code, a.country
            FROM orders AS o
            JOIN users AS u ON o.user_id = u.user_id
            JOIN addresses AS a ON o.shipping_address_id = a.address_id
            ORDER BY o.order_date DESC";

    $result_orders = $conn->query($sql_orders);

    if ($result_orders) {
        $orders = $result_orders->fetch_all(MYSQLI_ASSOC);

        // 2. เตรียม statement สำหรับดึงข้อมูลสินค้าในแต่ละออเดอร์
        $stmt_items = $conn->prepare(
            "SELECT 
                oi.quantity, 
                p.model_name, 
                pv.image_url,
                pv.variant_id
             FROM order_items oi
             JOIN product_variants pv ON oi.variant_id = pv.variant_id
             JOIN products p ON pv.product_id = p.product_id
             WHERE oi.order_id = ?"
        );

        // 3. วนลูปเพื่อดึงสินค้าของแต่ละออเดอร์และผนวกเข้าไป
        foreach ($orders as $key => $order) {
            $stmt_items->bind_param("i", $order['order_id']);
            $stmt_items->execute();
            $result_items = $stmt_items->get_result();
            // เพิ่ม array ของ 'items' เข้าไปในแต่ละออเดอร์
            $orders[$key]['items'] = $result_items->fetch_all(MYSQLI_ASSOC);
        }
        
        $stmt_items->close();

        http_response_code(200);
        echo json_encode($orders);

    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการดึงข้อมูลออเดอร์: ' . $conn->error]);
    }

} elseif ($method === 'POST') {
    // --- ส่วนสำหรับอัปเดตสถานะ (โค้ดเดิม) ---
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
        if ($stmt->affected_rows > 0) {
            http_response_code(200);
            echo json_encode(['message' => 'อัปเดตสถานะออเดอร์สำเร็จ']);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'ไม่พบออเดอร์ที่ต้องการอัปเดต']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการอัปเดตสถานะ: ' . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>