<?php

// ucitavamo fajlove iz foldera 4.1
require_once __DIR__ . '/zadatak_4_1/Database.php';
require_once __DIR__ . '/zadatak_4_1/OrderRepository.php';
require_once __DIR__ . '/zadatak_4_1/OrderController.php';

// ucitavamo fajlove iz foldera 4.2
require_once __DIR__ . '/zadatak_4_2/UserRepository.php';
require_once __DIR__ . '/zadatak_4_2/UserController.php';

// ucitavamo fajlove iz foldera 4.3
require_once __DIR__ . '/zadatak_4_3/RegisterService.php';
require_once __DIR__ . '/zadatak_4_3/RegisterController.php';

try {

    // konekcija sa bazom (isti DB za 4.1, 4.2 i 4.3)
    $db = (new Database())->connect();

    // 4.1 - Orders API
    $repo = new OrderRepository($db);
    $controller = new OrderController($repo);

    // 4.2 - Register API
    $userRepo = new UserRepository($db);
    $userController = new UserController($userRepo);

    // 4.3 - Full user creation API
    $registerService = new RegisterService($db);
    $registerController = new RegisterController($registerService);

    // definisanje api endpointa (routing)
    // primeri:
    // GET  http://localhost/zadatak_4_i_5/index.php?route=orders
    // POST http://localhost/zadatak_4_i_5/index.php?route=register
    // POST http://localhost/zadatak_4_i_5/index.php?route=create_user_full
    $route = $_GET['route'] ?? '';

    // Routing logika API-ja (if / elseif / else)
    if ($route === 'orders') {
        $controller->list();
        exit;

    } elseif ($route === 'register') {
        $userController->register();
        exit;

    } elseif ($route === 'create_user_full') {
        $registerController->createUser();
        exit;

    } elseif ($route === '') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'message' => 'API is working',
            'routes' => [
                'orders' => 'GET /index.php?route=orders',
                'register' => 'POST /index.php?route=register (requires X-API-KEY header)',
                'create_user_full' => 'POST /index.php?route=create_user_full (requires X-API-KEY header)'
            ]
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;

    } else {
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'error' => 'Route not found',
            'available_routes' => ['orders', 'register', 'create_user_full']
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

} catch (Throwable $e) {

    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// 4.2 i 4.3 mogu da se testiraju preko Thunder Client-a
