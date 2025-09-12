<?php
include 'connectdb.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

    if ($user_id <= 0) {
        http_response_code(403); // Forbidden
        echo json_encode(['message' => 'จำเป็นต้องเข้าสู่ระบบก่อน']);
        exit();
    }

    $sql = "SELECT
                o.order_id, o.order_date, o.total_amount, o.order_status,
                a.address_line1, a.city, a.province, a.postal_code, a.country
            FROM orders AS o
            JOIN addresses AS a ON o.shipping_address_id = a.address_id
            WHERE o.user_id = ?
            ORDER BY o.order_date DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result) {
        $orders = $result->fetch_all(MYSQLI_ASSOC);
        $stmt_items = $conn->prepare("SELECT oi.order_item_id, oi.quantity, oi.price_per_unit, p.model_name, pv.image_url, pv.variant_id FROM order_items oi JOIN product_variants pv ON oi.variant_id = pv.variant_id JOIN products p ON pv.product_id = p.product_id WHERE oi.order_id = ?");
        
        foreach ($orders as $key => $order) {
            $stmt_items->bind_param("i", $order['order_id']);
            $stmt_items->execute();
            $items_result = $stmt_items->get_result();
            $orders[$key]['items'] = $items_result->fetch_all(MYSQLI_ASSOC);
        }
        
        $stmt_items->close();
        http_response_code(200);
        echo json_encode($orders);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการดึงข้อมูลออเดอร์: ' . $conn->error]);
    }
    $stmt->close();
}

$conn->close();
?>