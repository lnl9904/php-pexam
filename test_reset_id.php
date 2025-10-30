<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/item_model.php';

// Helper to remove all items by calling deleteItem for each existing item
$pdo = getPDO();
$items = $pdo->query('SELECT id FROM item_sale')->fetchAll(PDO::FETCH_COLUMN);
foreach ($items as $id) {
    deleteItem($id);
}

// Insert a test item to verify AUTO_INCREMENT reset
$data = [
    'item_code' => 'RST001',
    'item_name' => 'Reset Test',
    'quantity' => '1',
    'expried_date' => null,
    'note' => 'reset-test'
];
try {
    $id = createItem($data);
    echo "Inserted id after reset: $id\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
