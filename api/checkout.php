<?php
header('Content-Type: application/json');
require_once '../db.php';

$data  = json_decode(file_get_contents('php://input'), true);
$items = $data['items'] ?? [];
$total = (float)($data['total'] ?? 0);
$cash  = (float)($data['cash'] ?? 0);
$change = (float)($data['change'] ?? 0);

if (empty($items) || $cash < $total) {
    echo json_encode(['error' => 'Invalid transaction data.']); exit;
}

$db = getDB();
$db->begin_transaction();

try {
    // Insert transaction
    $stmt = $db->prepare("INSERT INTO transactions (total, cash, `change`) VALUES (?, ?, ?)");
    $stmt->bind_param("ddd", $total, $cash, $change);
    $stmt->execute();
    $txId = $db->insert_id;
    $stmt->close();

    // Insert items & deduct stock
    foreach ($items as $item) {
        $productId = (int)$item['id'];
        $name      = $item['name'];
        $price     = (float)$item['price'];
        $cost      = (float)($item['cost'] ?? 0);
        $qty       = (int)$item['qty'];

        // Insert transaction item
        $stmt = $db->prepare("INSERT INTO transaction_items (transaction_id, product_id, product_name, price, cost, qty) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisddi", $txId, $productId, $name, $price, $cost, $qty);
        $stmt->execute();
        $stmt->close();

        // Deduct stock
        $stmt = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $stmt->bind_param("iii", $qty, $productId, $qty);
        $stmt->execute();
        if ($stmt->affected_rows === 0) {
            throw new Exception("Insufficient stock for: $name");
        }
        $stmt->close();
    }

    $db->commit();
    echo json_encode(['success' => true, 'transaction_id' => $txId]);

} catch (Exception $e) {
    $db->rollback();
    echo json_encode(['error' => $e->getMessage()]);
}

$db->close();
?>
