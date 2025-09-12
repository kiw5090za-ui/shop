<?php
include 'connectdb.php';

$brands_sql = "SELECT brand_id, brand_name FROM brands ORDER BY brand_name ASC";
$categories_sql = "SELECT category_id, category_name FROM categories ORDER BY category_name ASC";

$brands_result = $conn->query($brands_sql);
$categories_result = $conn->query($categories_sql);

if ($brands_result && $categories_result) {
    $brands = $brands_result->fetch_all(MYSQLI_ASSOC);
    $categories = $categories_result->fetch_all(MYSQLI_ASSOC);

    http_response_code(200);
    echo json_encode([
        'brands' => $brands,
        'categories' => $categories
    ]);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'เกิดข้อผิดพลาดในการดึงข้อมูล']);
}

$conn->close();
?>