<?php
header('Content-Type: application/json');
require_once '../db.php';

$db = getDB();
$result = $db->query("SELECT * FROM products ORDER BY category, name");
$products = $result->fetch_all(MYSQLI_ASSOC);
$db->close();

echo json_encode($products);
?>
