<?php
include 'connectdb.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

// --- เปลี่ยนจาก 'PUT' เป็น 'POST' สำหรับการแก้ไข ---
if ($method === 'POST') {
    if (!isset($data->order_item_id) || !isset($data->quantity)) {
        http_response_code(400);
        echo json_encode(['message' => 'ข้อมูลสำหรับแก้ไขไม่ครบถ้วน']);
        exit();
    }
    $order_item_id = intval($data->order_item_id);
    $new_quantity = intval($data->quantity);

    if ($new_quantity <= 0) {
         http_response_code(400);
         echo json_encode(['message' => 'จำนวนต้องมากกว่า 0 (หากต้องการลบให้ใช้ปุ่มลบ)']);
         exit();
    }
    
    $conn->begin_transaction();
    try {
        // ดึงข้อมูลสินค้าเดิม
        $stmt_get = $conn->prepare("SELECT order_id, variant_id, quantity, price_per_unit FROM order_items WHERE order_item_id = ?");
        $stmt_get->bind_param("i", $order_item_id);
        $stmt_get->execute();
        $item = $stmt_get->get_result()->fetch_assoc();
        if (!$item) throw new Exception("ไม่พบรายการสินค้า");

        $order_id = $item['order_id'];
        $variant_id = $item['variant_id'];
        $old_quantity = $item['quantity'];
        $price_per_unit = $item['price_per_unit'];
        $quantity_diff = $new_quantity - $old_quantity;

        // ตรวจสอบสต็อกหากมีการเพิ่มจำนวนสินค้า
        if ($quantity_diff > 0) {
            $stmt_check_stock = $conn->prepare("SELECT quantity_in_stock FROM product_variants WHERE variant_id = ?");
            $stmt_check_stock->bind_param("i", $variant_id);
            $stmt_check_stock->execute();
            $stock_result = $stmt_check_stock->get_result()->fetch_assoc();
            if ($stock_result['quantity_in_stock'] < $quantity_diff) {
                throw new Exception("สินค้าในสต็อกไม่เพียงพอ");
            }
        }

        // ปรับปรุงสต็อกสินค้า (เพิ่ม/ลด)
        $stmt_stock = $conn->prepare("UPDATE product_variants SET quantity_in_stock = quantity_in_stock - ? WHERE variant_id = ?");
        $stmt_stock->bind_param("ii", $quantity_diff, $variant_id);
        $stmt_stock->execute();

        // อัปเดตจำนวนสินค้าในออเดอร์
        $stmt_update_item = $conn->prepare("UPDATE order_items SET quantity = ? WHERE order_item_id = ?");
        $stmt_update_item->bind_param("ii", $new_quantity, $order_item_id);
        $stmt_update_item->execute();

        // อัปเดตยอดรวมของออเดอร์
        $amount_to_change = $quantity_diff * $price_per_unit;
        $stmt_update_order = $conn->prepare("UPDATE orders SET total_amount = total_amount + ? WHERE order_id = ?");
        $stmt_update_order->bind_param("di", $amount_to_change, $order_id);
        $stmt_update_order->execute();

        $conn->commit();
        http_response_code(200);
        echo json_encode(['message' => 'แก้ไขจำนวนสินค้าสำเร็จ']);

    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
    }
}
// --- ส่วนของการลบรายการสินค้าออกจากออเดอร์ ---
elseif ($method === 'DELETE') {
    $order_item_id = isset($_GET['order_item_id']) ? intval($_GET['order_item_id']) : 0;

    if ($order_item_id <= 0) {
        http_response_code(400);
        echo json_encode(['message' => 'ไม่ได้ระบุรหัสรายการสินค้า']);
        exit();
    }
    
    $conn->begin_transaction();
    try {
        // 1. ดึงข้อมูลสินค้าที่จะลบเพื่อนำไปคำนวณ
        $stmt_get = $conn->prepare("SELECT order_id, variant_id, quantity, price_per_unit FROM order_items WHERE order_item_id = ?");
        $stmt_get->bind_param("i", $order_item_id);
        $stmt_get->execute();
        $item_result = $stmt_get->get_result();
        
        if ($item_result->num_rows === 0) {
            throw new Exception("ไม่พบรายการสินค้าในออเดอร์");
        }
        $item = $item_result->fetch_assoc();
        $order_id = $item['order_id'];
        $variant_id = $item['variant_id'];
        $quantity_to_restock = $item['quantity'];
        $amount_to_refund = $item['price_per_unit'] * $quantity_to_restock;

        // 2. คืนสต็อกสินค้า
        $stmt_restock = $conn->prepare("UPDATE product_variants SET quantity_in_stock = quantity_in_stock + ? WHERE variant_id = ?");
        $stmt_restock->bind_param("ii", $quantity_to_restock, $variant_id);
        $stmt_restock->execute();

        // 3. ลบสินค้าออกจากตาราง order_items
        $stmt_delete = $conn->prepare("DELETE FROM order_items WHERE order_item_id = ?");
        $stmt_delete->bind_param("i", $order_item_id);
        $stmt_delete->execute();

        // 4. อัปเดตยอดรวมของออเดอร์
        $stmt_update_order = $conn->prepare("UPDATE orders SET total_amount = total_amount - ? WHERE order_id = ?");
        $stmt_update_order->bind_param("di", $amount_to_refund, $order_id);
        $stmt_update_order->execute();

        $conn->commit();
        http_response_code(200);
        echo json_encode(['message' => 'ลบสินค้าออกจากออเดอร์ และนำกลับเข้าสต็อกแล้ว']);

    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการลบสินค้า: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
}

$conn->close();
?>