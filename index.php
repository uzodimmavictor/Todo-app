<?php

session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/TodoModel.php';
require_once __DIR__ . '/controllers/TodoController.php';

$controller = new TodoController();
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

try {
    switch ($action) {
        case 'index':
            $controller->index();
            break;
        case 'create':
            $controller->create();
            break;
        case 'store':
            $controller->store();
            break;
        case 'edit':
            $controller->edit($id);
            break;
        case 'update':
            $controller->update();
            break;
        case 'toggle':
            $controller->toggle($id);
            break;
        case 'delete':
            $controller->delete($id);
            break;
        default:
            $controller->index();
    }
} catch (Exception $e) {
    die('Erreur : ' . htmlspecialchars($e->getMessage()));
}
?>
