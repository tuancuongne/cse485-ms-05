<?php
session_start();
// Front Controller

$controllerName = $_GET['controller'] ?? 'category';
$actionName = $_GET['action'] ?? 'index';

// Whitelist để bảo mật hệ thống
$map = [
    'category' => 'CategoryController'
];

$actions = ['index', 'create', 'edit', 'delete'];

if (!array_key_exists($controllerName, $map)) {
    http_response_code(404);
    die("Controller '$controllerName' không được hỗ trợ.");
}

if (!in_array($actionName, $actions)) {
    http_response_code(404);
    die("Action '$actionName' không được hỗ trợ.");
}

// Nạp file Controller và khởi chạy action
$className = $map[$controllerName];
$controllerFile = __DIR__ . "/../controllers/$className.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerInstance = new $className();
    if (method_exists($controllerInstance, $actionName)) {
        $controllerInstance->$actionName();
    } else {
        http_response_code(404);
        die("Phương thức '$actionName' không tồn tại trong controller '$className'.");
    }
} else {
    http_response_code(404);
    die("Không tìm thấy file controller tương ứng.");
}
