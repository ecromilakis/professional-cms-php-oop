<?php

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../includes/functions.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/../models/',
        __DIR__ . '/../controllers/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$page = $_GET['page'] ?? 'login';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$controllerMap = [
    'login' => ['AuthController', 'login'],
    'logout' => ['AuthController', 'logout'],
    'dashboard' => ['DashboardController', 'index'],
    'articles' => ['ArticleController', 'index'],
    'articles_create' => ['ArticleController', 'create'],
    'articles_store' => ['ArticleController', 'store'],
    'articles_edit' => ['ArticleController', 'edit'],
    'articles_update' => ['ArticleController', 'update'],
    'articles_delete' => ['ArticleController', 'delete'],
    'categories' => ['CategoryController', 'index'],
    'categories_create' => ['CategoryController', 'create'],
    'categories_store' => ['CategoryController', 'store'],
    'categories_edit' => ['CategoryController', 'edit'],
    'categories_update' => ['CategoryController', 'update'],
    'categories_delete' => ['CategoryController', 'delete'],
    'comments' => ['CommentController', 'index'],
    'comments_create' => ['CommentController', 'create'],
    'comments_store' => ['CommentController', 'store'],
    'comments_edit' => ['CommentController', 'edit'],
    'comments_update' => ['CommentController', 'update'],
    'comments_delete' => ['CommentController', 'delete'],
    'users' => ['UserController', 'index'],
    'users_create' => ['UserController', 'create'],
    'users_store' => ['UserController', 'store'],
    'users_edit' => ['UserController', 'edit'],
    'users_update' => ['UserController', 'update'],
    'users_delete' => ['UserController', 'delete'],
];

if (!isset($controllerMap[$page])) {
    $page = isset($_SESSION['user_id']) ? 'dashboard' : 'login';
}

[$controllerName, $method] = $controllerMap[$page];
$controller = new $controllerName();

$id === null ? $controller->{$method}() : $controller->{$method}($id);
