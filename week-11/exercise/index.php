<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/ProductController.php';

$controller = new ProductController($pdo);

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $controller->list();
        break;

    case 'detail':
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            $controller->detail($id);
        } else {
            $controller->notFound();
        }
        break;

    default:
        $controller->notFound();
        break;
}
