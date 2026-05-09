<?php
include "db.php";

$sql = "SELECT 
    p.ProductID,
    p.Name,
    p.Price,
    p.Stock,
    p.IsPromotion,
    p.DiscountPercent,
    c.CategoryName,  -- Lấy tên danh mục từ bảng danh mục
    pi.ImageURL      -- Lấy link ảnh chính từ bảng hình ảnh
FROM products p
LEFT JOIN categories c ON p.CategoryID = c.CategoryID
LEFT JOIN productimages pi ON p.ProductID = pi.ProductID AND pi.IsMain = 1;";

$result = $conn->query($sql);

$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
?>