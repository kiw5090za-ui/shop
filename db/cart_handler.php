<?php
include 'connectdb.php';

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

// --- ตรวจสอบ user_id สำหรับทุก method ยกเว้น OPTIONS ---
if ($method != 'OPTIONS') {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : (isset($data->user_id) ? intval($data->user_id) : 0);

    if ($user_id <= 0) {
        http_response_code(403); // Forbidden
        echo json_encode(['message' => 'จำเป็นต้องเข้าสู่ระบบก่อน']);
        exit();
    }
}

function get_or_create_cart_id($conn, $user_id) {
    $stmt = $conn->prepare("SELECT cart_id FROM carts WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc()['cart_id'];
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
        $stmt_insert->bind_param("i", $user_id);
        $stmt_insert->execute();
        return $conn->insert_id;
    }
}

switch ($method) {
    case 'GET':
        $cart_id = get_or_create_cart_id($conn, $user_id);
        $sql = "SELECT
                    ci.cart_item_id, ci.quantity, p.model_name,
                    pv.variant_id, pv.selling_price, pv.image_url
                FROM cart_items ci
                JOIN product_variants pv ON ci.variant_id = pv.variant_id
                JOIN products p ON pv.product_id = p.product_id
                WHERE ci.cart_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $cart_id);
        $stmt->execute();
        $result = $stmt->get_result();
        echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        break;

    case 'POST':
        if (!isset($data->variant_id) || !isset($data->quantity)) {
            http_response_code(400);
            echo json_encode(['message' => 'ข้อมูลไม่ครบถ้วน']);
            exit();
        }
        $cart_id = get_or_create_cart_id($conn, $user_id);
        $variant_id = intval($data->variant_id);
        $quantity = intval($data->quantity);

        $stmt_check = $conn->prepare("SELECT cart_item_id, quantity FROM cart_items WHERE cart_id = ? AND variant_id = ?");
        $stmt_check->bind_param("ii", $cart_id, $variant_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $item = $result_check->fetch_assoc();
            $new_quantity = $item['quantity'] + $quantity;
            $stmt_update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?");
            $stmt_update->bind_param("ii", $new_quantity, $item['cart_item_id']);
            $stmt_update->execute();
        } else {
            $stmt_insert = $conn->prepare("INSERT INTO cart_items (cart_id, variant_id, quantity) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("iii", $cart_id, $variant_id, $quantity);
            $stmt_insert->execute();
        }
        http_response_code(201);
        echo json_encode(['message' => 'เพิ่มสินค้าลงตะกร้าสำเร็จ']);
        break;

    case 'PUT':
        if (!isset($data->cart_item_id) || !isset($data->quantity)) {
            http_response_code(400);
            echo json_encode(['message' => 'ข้อมูลไม่ครบถ้วน']);
            exit();
        }

        $cart_item_id = intval($data->cart_item_id);
        $quantity = intval($data->quantity);

        if ($quantity <= 0) {
            http_response_code(400);
            echo json_encode(['message' => 'จำนวนต้องมากกว่า 0']);
            exit();
        }
        
        $stmt_check = $conn->prepare("SELECT c.user_id FROM cart_items ci JOIN carts c ON ci.cart_id = c.cart_id WHERE ci.cart_item_id = ?");
        $stmt_check->bind_param("i", $cart_item_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        if ($result_check->num_rows === 0 || $result_check->fetch_assoc()['user_id'] != $user_id) {
            http_response_code(403);
            echo json_encode(['message' => 'ไม่มีสิทธิ์แก้ไขสินค้านี้']);
            exit();
        }

        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?");
        $stmt->bind_param("ii", $quantity, $cart_item_id);

        if ($stmt->execute()) {
            echo json_encode(['message' => 'อัปเดตจำนวนสินค้าสำเร็จ']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'เกิดข้อผิดพลาดในการอัปเดต']);
        }
        break;

    case 'DELETE':
        $cart_item_id = isset($_GET['cart_item_id']) ? intval($_GET['cart_item_id']) : 0;
        if ($cart_item_id <= 0) {
            http_response_code(400);
            echo json_encode(['message' => 'ไม่ได้ระบุรหัสสินค้าในตะกร้า']);
            exit();
        }
        
        $stmt_check = $conn->prepare("SELECT c.user_id FROM cart_items ci JOIN carts c ON ci.cart_id = c.cart_id WHERE ci.cart_item_id = ?");
        $stmt_check->bind_param("i", $cart_item_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        if ($result_check->num_rows === 0 || $result_check->fetch_assoc()['user_id'] != $user_id) {
            http_response_code(403);
            echo json_encode(['message' => 'ไม่มีสิทธิ์ลบสินค้านี้']);
            exit();
        }
        
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_item_id = ?");
        $stmt->bind_param("i", $cart_item_id);
        if ($stmt->execute()) {
            echo json_encode(['message' => 'ลบสินค้าออกจากตะกร้าแล้ว']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'เกิดข้อผิดพลาด']);
        }
        break;
}

$conn->close();
?>