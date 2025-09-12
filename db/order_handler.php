<?php
include 'connectdb.php';

// รับข้อมูลที่ส่งมาแบบ POST
$data = json_decode(file_get_contents("php://input"));

// ตรวจสอบว่าข้อมูลที่จำเป็นครบถ้วนหรือไม่
if (
    !isset($data->user_id) ||
    !isset($data->shippingAddress) ||
    !isset($data->totalAmount) ||
    !isset($data->paymentMethod)
) {
    http_response_code(400); // Bad Request
    echo json_encode(['message' => 'ข้อมูลที่ส่งมาไม่ครบถ้วน']);
    exit();
}

$user_id = intval($data->user_id);
$address = $data->shippingAddress;
$total_amount = floatval($data->totalAmount);
$payment_method = $data->paymentMethod;
$order_status = ($payment_method === 'cod') ? 'paid' : 'pending'; // ถ้าเป็นเก็บเงินปลายทางให้จ่ายเงินแล้ว

// --- เริ่มต้น Transaction ---
$conn->begin_transaction();

try {
    // 1. บันทึกที่อยู่จัดส่งลงในตาราง addresses
    $stmt_address = $conn->prepare(
        "INSERT INTO addresses (user_id, address_line1, address_line2, city, province, postal_code, country, is_default_shipping) VALUES (?, ?, ?, ?, ?, ?, ?, 0)"
    );
    $stmt_address->bind_param(
        "issssss",
        $user_id,
        $address->address_line1,
        $address->address_line2,
        $address->city,
        $address->province,
        $address->postal_code,
        $address->country
    );
    $stmt_address->execute();
    $shipping_address_id = $conn->insert_id; // ดึง ID ของที่อยู่ที่เพิ่งสร้าง

    // 2. สร้างออเดอร์ใหม่ในตาราง orders
    $stmt_order = $conn->prepare(
        "INSERT INTO orders (user_id, total_amount, order_status, shipping_address_id, payment_method) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt_order->bind_param(
        "iddis",
        $user_id,
        $total_amount,
        $order_status,
        $shipping_address_id,
        $payment_method
    );
    $stmt_order->execute();
    $order_id = $conn->insert_id; // ดึง ID ของออเดอร์ที่เพิ่งสร้าง

    // 3. ดึงสินค้าทั้งหมดจากตะกร้า (carts) ของผู้ใช้
    $stmt_cart_items = $conn->prepare(
        "SELECT ci.variant_id, ci.quantity, pv.selling_price
         FROM cart_items ci
         JOIN carts c ON ci.cart_id = c.cart_id
         JOIN product_variants pv ON ci.variant_id = pv.variant_id
         WHERE c.user_id = ?"
    );
    $stmt_cart_items->bind_param("i", $user_id);
    $stmt_cart_items->execute();
    $cart_items_result = $stmt_cart_items->get_result();
    
    // ตรวจสอบว่ามีสินค้าในตะกร้าหรือไม่
    if ($cart_items_result->num_rows === 0) {
        throw new Exception("ไม่พบสินค้าในตะกร้า");
    }

    // 4. ย้ายสินค้าจากตะกร้าไปยัง order_items และตัดสต็อก
    while ($item = $cart_items_result->fetch_assoc()) {
        // เพิ่มสินค้าใน order_items
        $stmt_order_item = $conn->prepare(
            "INSERT INTO order_items (order_id, variant_id, quantity, price_per_unit) VALUES (?, ?, ?, ?)"
        );
        $stmt_order_item->bind_param(
            "iiid",
            $order_id,
            $item['variant_id'],
            $item['quantity'],
            $item['selling_price']
        );
        $stmt_order_item->execute();

        // ตัดสต็อกสินค้า
        $stmt_update_stock = $conn->prepare(
            "UPDATE product_variants SET quantity_in_stock = quantity_in_stock - ? WHERE variant_id = ? AND quantity_in_stock >= ?"
        );
        $stmt_update_stock->bind_param(
            "iii",
            $item['quantity'],
            $item['variant_id'],
            $item['quantity']
        );
        $stmt_update_stock->execute();

        // ตรวจสอบว่าตัดสต็อกสำเร็จหรือไม่
        if ($stmt_update_stock->affected_rows === 0) {
            throw new Exception("สินค้าหมดสต็อกหรือไม่เพียงพอ");
        }
    }

    // 5. ล้างตะกร้าสินค้าของผู้ใช้
    $stmt_clear_cart = $conn->prepare(
        "DELETE ci FROM cart_items ci JOIN carts c ON ci.cart_id = c.cart_id WHERE c.user_id = ?"
    );
    $stmt_clear_cart->bind_param("i", $user_id);
    $stmt_clear_cart->execute();
    
    // --- ยืนยัน Transaction ---
    $conn->commit();
    
    http_response_code(201); // Created
    echo json_encode(['message' => 'สั่งซื้อสินค้าสำเร็จ!', 'order_id' => $order_id]);

} catch (Exception $e) {
    // --- หากมีข้อผิดพลาด ให้ยกเลิกทั้งหมด ---
    $conn->rollback();
    
    http_response_code(500); // Internal Server Error
    echo json_encode(['message' => 'เกิดข้อผิดพลาดในการสั่งซื้อ: ' . $e->getMessage()]);
}

$conn->close();
?>