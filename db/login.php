<?php
include 'connectdb.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->username) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "กรุณากรอกอีเมลและรหัสผ่าน"]);
    exit();
}

$email = $conn->real_escape_string($data->username);
$password = $data->password;

// แก้ไข SQL query ให้ดึงคอลัมน์ is_admin มาด้วย
$stmt = $conn->prepare("SELECT user_id, first_name, last_name, email, password_hash, is_admin FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401); // Unauthorized
    echo json_encode(["message" => "อีเมลหรือรหัสผ่านไม่ถูกต้อง"]);
    exit();
}

$user = $result->fetch_assoc();

if (password_verify($password, $user['password_hash'])) {
    http_response_code(200);
    unset($user['password_hash']); // ไม่ส่ง password hash กลับไป
    echo json_encode([
        "message" => "เข้าสู่ระบบสำเร็จ!",
        "user" => $user // ข้อมูล user จะมี field is_admin ติดไปด้วย
    ]);
} else {
    http_response_code(401); // Unauthorized
    echo json_encode(["message" => "อีเมลหรือรหัสผ่านไม่ถูกต้อง"]);
}

$stmt->close();
$conn->close();
?>