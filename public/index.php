<?php
// Front controller for the small MVC-like PHP app
require_once __DIR__ . '/../controllers/item_controller.php';

$action = $_GET['action'] ?? 'list';
dispatch($action);
