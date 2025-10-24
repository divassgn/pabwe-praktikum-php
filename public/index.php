<?php
session_start();

/**
 * Cegah request file statis (JS/CSS/font/image) diproses oleh PHP router
 * dan biarkan server (Apache/Nginx/Dev-server) yang menangani, 
 * agar browser tidak menerima file HTML sebagai ganti JS.
 */
$uri = $_SERVER['REQUEST_URI'];
if (preg_match('/\.(js|css|png|jpg|jpeg|gif|woff2?|ttf|svg)$/', $uri)) {
    // Untuk PHP built-in server; 
    // jika pakai Apache/Nginx pastikan file public path sudah benar.
    return false;
}

if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 'index';
}

include('../controllers/TodoController.php');

$todoController = new TodoController();

switch ($page) {
    case 'index':
        $todoController->index();
        break;
    case 'create':
        $todoController->create();
        break;
    case 'update':
        $todoController->update();
        break;
    case 'delete':
        $todoController->delete();
        break;
    case 'detail':
        $todoController->detail();
        break;
    case 'update-sort':
        $todoController->updateSort();
        break;
    default:
        $todoController->index();
        break;
}
