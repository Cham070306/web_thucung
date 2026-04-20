<?php
include "db.php";

header('Content-Type: application/json; charset=utf-8');

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 6;
$offset = ($page - 1) * $limit;

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$minPrice = isset($_GET['minPrice']) && $_GET['minPrice'] !== '' ? (float)$_GET['minPrice'] : null;
$maxPrice = isset($_GET['maxPrice']) && $_GET['maxPrice'] !== '' ? (float)$_GET['maxPrice'] : null;

$where = [];
$params = [];
$types = '';

if ($keyword !== '') {
    $where[] = "p.Name LIKE ?";
    $params[] = "%" . $keyword . "%";
    $types .= 's';
}

if ($category !== '') {
    $where[] = "c.CategoryName = ?";
    $params[] = $category;
    $types .= 's';
}

$priceExpression = "(CASE 
    WHEN p.IsPromotion = 1 THEN (p.Price - (p.Price * p.DiscountPercent / 100))
    ELSE p.Price
END)";

if ($minPrice !== null) {
    $where[] = "$priceExpression >= ?";
    $params[] = $minPrice;
    $types .= 'd';
}

if ($maxPrice !== null) {
    $where[] = "$priceExpression <= ?";
    $params[] = $maxPrice;
    $types .= 'd';
}

$whereSql = '';
if (!empty($where)) {
    $whereSql = " WHERE " . implode(" AND ", $where);
}

$countSql = "SELECT COUNT(*) AS total
             FROM products p
             JOIN categories c ON p.CategoryID = c.CategoryID
             $whereSql";

$countStmt = $conn->prepare($countSql);
if (!$countStmt) {
    echo json_encode([
        "error" => true,
        "message" => "Lỗi prepare count: " . $conn->error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}

$countStmt->execute();
$countResult = $countStmt->get_result();
$total = (int)$countResult->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($total / $limit));

$dataSql = "SELECT p.*, c.CategoryName
            FROM products p
            JOIN categories c ON p.CategoryID = c.CategoryID
            $whereSql
            ORDER BY p.ProductID DESC
            LIMIT ? OFFSET ?";

$dataStmt = $conn->prepare($dataSql);
if (!$dataStmt) {
    echo json_encode([
        "error" => true,
        "message" => "Lỗi prepare data: " . $conn->error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$dataParams = $params;
$dataTypes = $types . 'ii';
$dataParams[] = $limit;
$dataParams[] = $offset;

$dataStmt->bind_param($dataTypes, ...$dataParams);
$dataStmt->execute();
$dataResult = $dataStmt->get_result();

$products = [];
while ($row = $dataResult->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode([
    "error" => false,
    "products" => $products,
    "pagination" => [
        "page" => $page,
        "limit" => $limit,
        "total" => $total,
        "totalPages" => $totalPages
    ]
], JSON_UNESCAPED_UNICODE);
?>