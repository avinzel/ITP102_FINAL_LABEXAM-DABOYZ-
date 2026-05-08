<?php
header('Content-Type: application/json');
require_once '../db.php';

$data = json_decode(file_get_contents('php://input'), true);

$id       = isset($data['id']) ? (int)$data['id'] : 0;
$name     = trim($data['name'] ?? '');
$category = trim($data['category'] ?? 'Other');
$price    = (float)($data['price'] ?? 0);
$cost     = (float)($data['cost'] ?? 0);
$stock    = (int)($data['stock'] ?? 0);

if (!$name) {
    echo json_encode(['error' => 'Product name is required.']); exit;
}
if ($price <= 0) {
    echo json_encode(['error' => 'Valid price is required.']); exit;
}

$db = getDB();

if ($id > 0) {
    // Edit existing
    $stmt = $db->prepare("UPDATE products SET name=?, category=?, price=?, cost=?, stock=? WHERE id=?");
    $stmt->bind_param("ssddii", $name, $category, $price, $cost, $stock, $id);
    $stmt->execute();
    echo json_encode(['success' => true, 'message' => 'Product updated.']);
} else {
    // Add new
    $stmt = $db->prepare("INSERT INTO products (name, category, price, cost, stock) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssddi", $name, $category, $price, $cost, $stock);
    $stmt->execute();
    echo json_encode(['success' => true, 'message' => 'Product added.', 'id' => $db->insert_id]);
}

$stmt->close();
$db->close();
?>
