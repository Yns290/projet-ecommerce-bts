<?php

session_start();

define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/config/database.php';

require_once BASE_PATH . '/models/Category.php';
require_once BASE_PATH . '/models/Product.php';
require_once BASE_PATH . '/models/User.php';
require_once BASE_PATH . '/models/Address.php';
require_once BASE_PATH . '/models/Livreur.php';
require_once BASE_PATH . '/models/Order.php';
require_once BASE_PATH . '/models/OrderLine.php';

require_once BASE_PATH . '/controllers/HomeController.php';
require_once BASE_PATH . '/controllers/ProductController.php';
require_once BASE_PATH . '/controllers/CartController.php';
require_once BASE_PATH . '/controllers/UserController.php';
require_once BASE_PATH . '/controllers/OrderController.php';
require_once BASE_PATH . '/controllers/AdminController.php';

// --- Helpers ---

function redirect(string $page, string $action = '', array $params = []): void
{
    $url = 'index.php?page=' . $page;
    if ($action) {
        $url .= '&action=' . $action;
    }
    foreach ($params as $k => $v) {
        $url .= '&' . urlencode($k) . '=' . urlencode($v);
    }
    header('Location: ' . $url);
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function isAdmin(): bool
{
    return isLoggedIn() && $_SESSION['user']['role'] === 'admin';
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('danger', 'Vous devez être connecté pour accéder à cette page.');
        redirect('user', 'login');
    }
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        setFlash('danger', 'Accès réservé aux administrateurs.');
        redirect('home');
    }
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function cartCount(): int
{
    if (empty($_SESSION['cart'])) {
        return 0;
    }
    return array_sum(array_column($_SESSION['cart'], 'quantity'));
}

// --- Routeur ---

$page   = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'home':
        $ctrl = new HomeController();
        $ctrl->index();
        break;

    case 'products':
        $ctrl = new ProductController();
        match ($action) {
            'show' => $ctrl->show(),
            default => $ctrl->list(),
        };
        break;

    case 'cart':
        $ctrl = new CartController();
        match ($action) {
            'add'    => $ctrl->add(),
            'update' => $ctrl->update(),
            'remove' => $ctrl->remove(),
            default  => $ctrl->index(),
        };
        break;

    case 'user':
        $ctrl = new UserController();
        match ($action) {
            'register'       => $ctrl->register(),
            'login'          => $ctrl->login(),
            'logout'         => $ctrl->logout(),
            'profile'        => $ctrl->profile(),
            'change_password' => $ctrl->changePassword(),
            'orders'         => $ctrl->orders(),
            'order_detail'   => $ctrl->orderDetail(),
            'addresses'      => $ctrl->addresses(),
            'address_form'   => $ctrl->addressForm(),
            'address_save'   => $ctrl->addressSave(),
            'address_delete' => $ctrl->addressDelete(),
            default          => $ctrl->login(),
        };
        break;

    case 'order':
        $ctrl = new OrderController();
        match ($action) {
            'confirm' => $ctrl->confirm(),
            default   => $ctrl->create(),
        };
        break;

    case 'admin':
        requireAdmin();
        $ctrl = new AdminController();
        match ($action) {
            'dashboard'         => $ctrl->dashboard(),
            'products'          => $ctrl->products(),
            'product_form'      => $ctrl->productForm(),
            'product_save'      => $ctrl->productSave(),
            'product_delete'    => $ctrl->productDelete(),
            'categories'        => $ctrl->categories(),
            'category_form'     => $ctrl->categoryForm(),
            'category_save'     => $ctrl->categorySave(),
            'category_delete'   => $ctrl->categoryDelete(),
            'livreurs'          => $ctrl->livreurs(),
            'livreur_form'      => $ctrl->livreurForm(),
            'livreur_save'      => $ctrl->livreurSave(),
            'livreur_delete'    => $ctrl->livreurDelete(),
            'users'             => $ctrl->users(),
            'orders'            => $ctrl->orders(),
            'order_detail'      => $ctrl->orderDetail(),
            default             => $ctrl->dashboard(),
        };
        break;

    default:
        http_response_code(404);
        require BASE_PATH . '/views/layout/header.php';
        echo '<div class="container my-5 text-center">';
        echo '<h1>404</h1><p class="lead">Page introuvable.</p>';
        echo '<a href="index.php" class="btn btn-primary">Retour à l\'accueil</a>';
        echo '</div>';
        require BASE_PATH . '/views/layout/footer.php';
        break;
}
