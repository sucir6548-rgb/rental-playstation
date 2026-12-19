
<?php

// ======================================
// ROUTING UTAMA APLIKASI RENTAL PS
// ======================================

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memanggil Middleware
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';

// Mengambil parameter halaman dan aksi
$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';

// ======================================
// HALAMAN LOGIN DAN LOGOUT
// ======================================

if ($page === 'login') {

    require_once __DIR__ . '/controllers/AuthController.php';

    $controller = new AuthController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->login();
    } else {
        $controller->index();
    }

    exit;
}

if ($page === 'logout') {

    require_once __DIR__ . '/controllers/AuthController.php';

    $controller = new AuthController();
    $controller->logout();

    exit;
}

// ======================================
// MEMERIKSA LOGIN
// ======================================

AuthMiddleware::check();

// ======================================
// ROUTING DASHBOARD
// ======================================

if ($page === 'dashboard') {

    require_once __DIR__ . '/controllers/DashboardController.php';

    $controller = new DashboardController();
    $controller->index();

    exit;
}

// ======================================
// ROUTING PELANGGAN
// ======================================

if ($page === 'pelanggan') {

    require_once __DIR__ . '/controllers/PelangganController.php';

    $controller = new PelangganController();

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        http_response_code(404);
        echo 'Halaman pelanggan tidak ditemukan.';
    }

    exit;
}

// ======================================
// ROUTING PLAYSTATION
// ======================================

if ($page === 'ps') {

    require_once __DIR__ . '/controllers/PsController.php';

    $controller = new PsController();

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        http_response_code(404);
        echo 'Halaman PS tidak ditemukan.';
    }

    exit;
}

// ======================================
// ROUTING TRANSAKSI
// ======================================

if ($page === 'transaksi') {

    require_once __DIR__ . '/controllers/TransaksiController.php';

    $controller = new TransaksiController();

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        http_response_code(404);
        echo 'Halaman transaksi tidak ditemukan.';
    }

    exit;
}

// ======================================
// ROUTING LAPORAN
// ======================================

if ($page === 'laporan') {

    require_once __DIR__ . '/controllers/LaporanController.php';

    $controller = new LaporanController();

    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        http_response_code(404);
        echo 'Halaman laporan tidak ditemukan.';
    }

    exit;
}

// ======================================
// HALAMAN TIDAK DITEMUKAN
// ======================================

http_response_code(404);
echo '404 - Halaman tidak ditemukan.';
