<?php
include 'connectdb.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->first_name) || !isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(['message' => 'ข้อมูลที่ส่งมาไม่ครบถ้วน']);
    exit();
}

$first_name = $conn->real_escape_string($data->first_name);
$last_name = isset($data->last_name) && !empty($data->last_name) ? $conn->real_escape_string($data->last_name) : '';
$email = $conn->real_escape_string($data->email);
$password = $data->password;

$password_hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password_hash, registration_date) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("ssss", $first_name, $last_name, $email, $password_hash);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(['message' => 'สมัครสมาชิกสำเร็จ!']);
} else {
    if ($conn->errno == 1062) {
        http_response_code(409);
        echo json_encode(['message' => 'อีเมลนี้มีผู้ใช้งานแล้ว']);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $stmt->error]);
    }
}

$stmt->close();
$conn->close();
?>