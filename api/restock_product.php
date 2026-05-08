<?php
header('Content-Type: application/json');
require_once '../db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id  = (int)($data['id'] ?? 0);
$qty = (int)($data['qty'] ?? 0);

if (!$id || $qty <= 0) {
    echo json_encode(['error' => 'Invalid product ID or quantity.']); exit;
}

$db = getDB();
$stmt = $db->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
$stmt->bind_param("ii", $qty, $id);
$stmt->execute();
$stmt->close();
$db->close();

echo json_encode(['success' => true, 'message' => "Restocked +{$qty} units."]);
?>
