<?php
header('Content-Type: application/json');
require_once '../db.php';

$range = $_GET['range'] ?? 'today';

$db = getDB();

// Build date filter
switch ($range) {
    case 'today':
        $dateFilter = "DATE(t.created_at) = CURDATE()";
        break;
    case 'week':
        $dateFilter = "t.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        break;
    case 'month':
        $dateFilter = "MONTH(t.created_at) = MONTH(NOW()) AND YEAR(t.created_at) = YEAR(NOW())";
        break;
    default:
        $dateFilter = "1=1";
}

// Get transactions
$txResult = $db->query("
    SELECT id, total, cash, `change`,
           DATE_FORMAT(created_at, '%Y-%m-%d') AS date,
           DATE_FORMAT(created_at, '%M %d, %Y %h:%i %p') AS time
    FROM transactions t
    WHERE $dateFilter
    ORDER BY created_at DESC
    LIMIT 100
");
$transactions = $txResult->fetch_all(MYSQLI_ASSOC);

// Attach items to each transaction
foreach ($transactions as &$tx) {
    $txId = (int)$tx['id'];
    $itemResult = $db->query("SELECT * FROM transaction_items WHERE transaction_id = $txId");
    $tx['items'] = $itemResult->fetch_all(MYSQLI_ASSOC);
}

$db->close();
echo json_encode($transactions);
?>
