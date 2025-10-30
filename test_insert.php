<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/item_model.php';

$data = [
    'item_code' => 'TST' . rand(100,999),
    'item_name' => 'Test Item ' . date('YmdHis'),
    'quantity' => '1',
    'expried_date' => null,
    'note' => 'auto-test'
];

try {
    $id = createItem($data);
    echo "Inserted id: $id\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
