<?php
include 'connectdb.php';

// ตรวจสอบ HTTP Method ที่ถูกส่งมา
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

// --- ตรวจสอบว่ามี user_id ส่งมาหรือไม่ (ยกเว้น OPTIONS method) ---
if ($method != 'OPTIONS') {
    // รับ user_id จาก GET parameter หรือจาก JSON body
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : (isset($data->user_id) ? intval($data->user_id) : 0);

    if ($user_id <= 0) {
        http_response_code(403); // Forbidden
        echo json_encode(['message' => 'จำเป็นต้องเข้าสู่ระบบก่อน']);
        exit();
    }
}

// --- ฟังก์ชันสำหรับหาหรือสร้าง cart_id ของผู้ใช้ ---
function get_or_create_cart_id($conn, $user_id) {
    $cart_id = 0;
    // หา cart_id ที่มีอยู่
    $stmt = $conn->prepare("SELECT cart_id FROM carts WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $cart_id = $result->fetch_assoc()['cart_id'];
    } else {
        // ถ้าไม่มี ให้สร้าง cart ใหม่
        $stmt_insert = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
        $stmt_insert->bind_param("i", $user_id);
        $stmt_insert->execute();
        $cart_id = $conn->insert_id;
        $stmt_insert->close();
    }
    $stmt->close();
    return $cart_id;
}


// --- จัดการ Request ตาม Method ---
switch ($method) {
    case 'GET': // ดึงข้อมูลสินค้าในตะกร้า
        $cart_id = get_or_create_cart_id($conn, $user_id);

        $sql = "SELECT
                    ci.cart_item_id,
                    ci.quantity,
                    p.product_id,
                    p.model_name,
                    pv.variant_id,
                    pv.selling_price,
                    pv.image_url
                FROM cart_items ci
                JOIN product_variants pv ON ci.variant_id = pv.variant_id
                JOIN products p ON pv.product_id = p.product_id
                WHERE ci.cart_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $cart_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $cart_items = $result->fetch_all(MYSQLI_ASSOC);

        http_response_code(200);
        echo json_encode($cart_items);
        $stmt->close();
        break;

    case 'POST': // เพิ่มสินค้าลงตะกร้า
        if (!isset($data->variant_id) || !isset($data->quantity)) {
            http_response_code(400);
            echo json_encode(['message' => 'ข้อมูลไม่ครบถ้วน']);
            exit();
        }

        $cart_id = get_or_create_cart_id($conn, $user_id);
        $variant_id = intval($data->variant_id);
        $quantity = intval($data->quantity);

        // ตรวจสอบว่ามีสินค้านี้ในตะกร้าแล้วหรือยัง
        $stmt_check = $conn->prepare("SELECT cart_item_id, quantity FROM cart_items WHERE cart_id = ? AND variant_id = ?");
        $stmt_check->bind_param("ii", $cart_id, $variant_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            // ถ้ามีแล้ว -> อัปเดตจำนวน
            $item = $result_check->fetch_assoc();
            $new_quantity = $item['quantity'] + $quantity;
            $stmt_update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE cart_item_id = ?");
            $stmt_update->bind_param("ii", $new_quantity, $item['cart_item_id']);
            $stmt_update->execute();
            $stmt_update->close();
        } else {
            // ถ้ายังไม่มี -> เพิ่มใหม่
            $stmt_insert = $conn->prepare("INSERT INTO cart_items (cart_id, variant_id, quantity) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("iii", $cart_id, $variant_id, $quantity);
            $stmt_insert->execute();
            $stmt_insert->close();
        }

        http_response_code(201);
        echo json_encode(['message' => 'เพิ่มสินค้าลงตะกร้าสำเร็จ']);
        $stmt_check->close();
        break;

    case 'DELETE': // ลบสินค้าออกจากตะกร้า
        $cart_item_id = isset($_GET['cart_item_id']) ? intval($_GET['cart_item_id']) : 0;
        if ($cart_item_id <= 0) {
            http_response_code(400);
            echo json_encode(['message' => 'ไม่ได้ระบุรหัสสินค้าในตะกร้า']);
            exit();
        }

        $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_item_id = ?");
        $stmt->bind_param("i", $cart_item_id);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(['message' => 'ลบสินค้าออกจากตะกร้าแล้ว']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'เกิดข้อผิดพลาด']);
        }
        $stmt->close();
        break;

    default:
        http_response_code(405); // Method Not Allowed
        echo json_encode(['message' => 'Method Not Allowed']);
        break;
}

$conn->close();
?>