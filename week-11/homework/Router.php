<?php
namespace App\Core;

use App\Controllers\ContactController;

class Router
{
    public function dispatch(): void
    {
        $route = $_GET['route'] ?? 'index';

        $controller = new ContactController();

        switch ($route) {
            case 'index':
            case '':
                $controller->index();
                break;

            case 'create':
                $controller->create();
                break;

            case 'store':
                $controller->store();
                break;

            case 'edit':
                $controller->edit();
                break;

            case 'update':
                $controller->update();
                break;

            case 'delete':
                $controller->delete();
                break;

            default:
                http_response_code(404);
                echo '404 - Page not found';
                break;
        }
    }
}
