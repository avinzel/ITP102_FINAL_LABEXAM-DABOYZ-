<?php
header('Content-Type: application/json');
require_once '../db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = (int)($data['id'] ?? 0);

if (!$id) {
    echo json_encode(['error' => 'Invalid product ID.']); exit;
}

$db = getDB();
$stmt = $db->prepare("DELETE FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
$db->close();

echo json_encode(['success' => true, 'message' => 'Product deleted.']);
?>
