<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

session_start();

// ─── Autoload ─────────────────────────────────────────────────────────────
require_once BASE_PATH . '/src/config/Database.php';
require_once BASE_PATH . '/src/models/User.php';
require_once BASE_PATH . '/src/models/Product.php';
require_once BASE_PATH . '/src/middleware/Auth.php';
require_once BASE_PATH . '/src/controllers/AuthController.php';
require_once BASE_PATH . '/src/controllers/HomeController.php';
require_once BASE_PATH . '/src/controllers/AdminController.php';

// ─── Router ───────────────────────────────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

try {
    // Public routes
    if ($uri === '/' || $uri === '/home') {
        (new HomeController())->index();

    } elseif ($uri === '/login') {
        $method === 'POST'
            ? (new AuthController())->login()
            : (new AuthController())->showLogin();

    } elseif ($uri === '/register') {
        $method === 'POST'
            ? (new AuthController())->register()
            : (new AuthController())->showRegister();

    } elseif ($uri === '/logout') {
        (new AuthController())->logout();

    // Admin — Dashboard
    } elseif ($uri === '/admin' || $uri === '/admin/dashboard') {
        Auth::requireAdmin();
        (new AdminController())->dashboard();

    // Admin — Products list
    } elseif ($uri === '/admin/products') {
        Auth::requireAdmin();
        (new AdminController())->products();

    // Admin — Create product
    } elseif ($uri === '/admin/products/create') {
        Auth::requireAdmin();
        $method === 'POST'
            ? (new AdminController())->createProduct()
            : (new AdminController())->showCreateProduct();

    // Admin — Edit product  /admin/products/edit/{id}
    } elseif (preg_match('#^/admin/products/edit/(\d+)$#', $uri, $m)) {
        Auth::requireAdmin();
        $id = (int) $m[1];
        $method === 'POST'
            ? (new AdminController())->updateProduct($id)
            : (new AdminController())->showEditProduct($id);

    // Admin — Delete product  /admin/products/delete/{id}
    } elseif (preg_match('#^/admin/products/delete/(\d+)$#', $uri, $m)) {
        Auth::requireAdmin();
        (new AdminController())->deleteProduct((int) $m[1]);

    // Admin — Users
    } elseif ($uri === '/admin/users') {
        Auth::requireAdmin();
        (new AdminController())->users();

    // 404
    } else {
        http_response_code(404);
        require BASE_PATH . '/src/views/404.php';
    }
} catch (PDOException $e) {
    http_response_code(500);
    $pageTitle = 'Erro de Banco de Dados';
    require BASE_PATH . '/src/views/layouts/header.php';
    echo '<div style="max-width:600px;margin:60px auto;padding:20px;text-align:center;">';
    echo '<h2 style="color:#d63031;">Erro de conexão com o banco de dados</h2>';
    echo '<p style="color:#636e72;margin-top:10px;">Verifique se o banco de dados está online e tente novamente.</p>';
    if (getenv('APP_ENV') === 'development') {
        echo '<pre style="text-align:left;margin-top:20px;padding:16px;background:#f5f5f5;border-radius:8px;font-size:0.8rem;">';
        echo htmlspecialchars($e->getMessage());
        echo '</pre>';
    }
    echo '</div>';
    require BASE_PATH . '/src/views/layouts/footer.php';
} catch (Throwable $e) {
    http_response_code(500);
    if (getenv('APP_ENV') === 'development') {
        echo '<pre style="padding:20px;">';
        echo htmlspecialchars($e->getMessage()) . "\n\n";
        echo htmlspecialchars($e->getTraceAsString());
        echo '</pre>';
    } else {
        echo '<h1>Erro interno do servidor.</h1>';
    }
}
