<?php
// Simple controller handling list/add/edit/delete actions
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/item_model.php';

function dispatch($action)
{
    switch ($action) {
        case 'add':
            handle_add();
            break;
        case 'edit':
            handle_edit();
            break;
        case 'delete':
            handle_delete();
            break;
        default:
            handle_list();
            break;
    }
}

function handle_list()
{
    $items = getAllItems();
    require __DIR__ . '/../views/list.php';
}

function handle_add()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'item_code' => $_POST['item_code'] ?? '',
            'item_name' => $_POST['item_name'] ?? '',
            'quantity' => $_POST['quantity'] ?? '0',
            'expried_date' => $_POST['expried_date'] ?? '',
            'note' => $_POST['note'] ?? '',
        ];

        $errors = validate_item($data);
        if (empty($errors)) {
            createItem($data);
            header('Location: index.php');
            exit;
        }
    }
    require __DIR__ . '/../views/add.php';
}

function handle_edit()
{
    $id = $_GET['id'] ?? $_POST['id'] ?? null;
    if (!$id || !ctype_digit((string)$id)) {
        header('Location: index.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'item_code' => $_POST['item_code'] ?? '',
            'item_name' => $_POST['item_name'] ?? '',
            'quantity' => $_POST['quantity'] ?? '0',
            'expried_date' => $_POST['expried_date'] ?? '',
            'note' => $_POST['note'] ?? '',
        ];

        $errors = validate_item($data);
        if (empty($errors)) {
            updateItem($id, $data);
            header('Location: index.php');
            exit;
        }
        $values = array_merge(['id'=>$id], $data);
    } else {
        $values = getItem($id);
        if (!$values) {
            header('Location: index.php');
            exit;
        }
    }

    require __DIR__ . '/../views/edit.php';
}

function handle_delete()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php');
        exit;
    }
    $id = $_POST['id'] ?? null;
    if (!$id || !ctype_digit((string)$id)) {
        header('Location: index.php');
        exit;
    }
    deleteItem($id);
    header('Location: index.php');
    exit;
}

function validate_item($data)
{
    $errors = [];
    if (trim($data['item_code']) === '') {
        $errors['item_code'] = 'Item code is required.';
    } elseif (!preg_match('/^[A-Za-z0-9]{1,6}$/', $data['item_code'])) {
        $errors['item_code'] = 'Item code must be 1-6 characters and contain no special characters.';
    }

    if (trim($data['item_name']) === '') {
        $errors['item_name'] = 'Item name is required.';
    } elseif (!preg_match('/^[A-Za-z0-9\s]{1,50}$/', $data['item_name'])) {
        $errors['item_name'] = 'Item name must be 1-50 characters and contain no special characters.';
    }

    if ($data['quantity'] !== '' && !is_numeric($data['quantity'])) {
        $errors['quantity'] = 'Quantity must be a number.';
    }

    if ($data['expried_date'] !== '') {
        // Accept either date-only (YYYY-MM-DD) or datetime-local (YYYY-MM-DDTHH:MM or with seconds)
        $dateVal = $data['expried_date'];
        $ok = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateVal) || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?$/', $dateVal);
        if (!$ok) {
            $errors['expried_date'] = 'Invalid date/time format.';
        }
    }

    return $errors;
}
