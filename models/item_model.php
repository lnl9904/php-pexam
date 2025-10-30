<?php
require_once __DIR__ . '/../config/database.php';

function getAllItems()
{
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT * FROM item_sale ORDER BY id ASC');
    return $stmt->fetchAll();
}

function getItem($id)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM item_sale WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createItem($data)
{
    $pdo = getPDO();
    // if user provided expried_date use it, otherwise use NOW()
    $date = ($data['expried_date'] ?? '') === '' ? null : date('Y-m-d H:i:s', strtotime($data['expried_date']));
    $sql = "INSERT INTO item_sale (item_code, item_name, quantity, expried_date, note, created_at, updated_at) VALUES (:code, :name, :qty, COALESCE(:date, NOW()), :note, NOW(), NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':code' => $data['item_code'],
        ':name' => $data['item_name'],
        ':qty' => $data['quantity'] === '' ? 0 : $data['quantity'],
        ':date' => $date,
        ':note' => $data['note'] === '' ? null : $data['note'],
    ]);
    return $pdo->lastInsertId();
}

function updateItem($id, $data)
{
    $pdo = getPDO();
    // if user provided expried_date use it, otherwise use NOW()
    $date = ($data['expried_date'] ?? '') === '' ? null : date('Y-m-d H:i:s', strtotime($data['expried_date']));
    $sql = 'UPDATE item_sale SET item_code = :code, item_name = :name, quantity = :qty, expried_date = COALESCE(:date, NOW()), note = :note, updated_at = NOW() WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':code' => $data['item_code'],
        ':name' => $data['item_name'],
        ':qty' => $data['quantity'] === '' ? 0 : $data['quantity'],
        ':date' => $date,
        ':note' => $data['note'] === '' ? null : $data['note'],
        ':id' => $id,
    ]);
}

function deleteItem($id)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('DELETE FROM item_sale WHERE id = ?');
    $ok = $stmt->execute([$id]);

    // If delete succeeded, and table is now empty, reset AUTO_INCREMENT to 1
    if ($ok) {
        $countStmt = $pdo->query('SELECT COUNT(*) FROM item_sale');
        $count = (int)$countStmt->fetchColumn();
        if ($count === 0) {
            // Reset auto-increment to 1
            $pdo->exec('ALTER TABLE item_sale AUTO_INCREMENT = 1');
        }
    }

    return $ok;
}
