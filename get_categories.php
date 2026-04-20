<?php
include "db.php";

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT CategoryID, CategoryName FROM categories ORDER BY CategoryName ASC";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "error" => true,
        "message" => $conn->error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$categories = [];

while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

echo json_encode([
    "error" => false,
    "categories" => $categories
], JSON_UNESCAPED_UNICODE);
?>