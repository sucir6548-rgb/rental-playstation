
<?php

require_once __DIR__ . '/AuthMiddleware.php';

class RoleMiddleware
{
    public static function check(array $roles): void
    {
        // Pastikan pengguna sudah login
        AuthMiddleware::check();

        // Ambil role pengguna
        $role = $_SESSION['user']['role'] ?? '';

        // Periksa hak akses
        if (!in_array($role, $roles, true)) {
            http_response_code(403);

            echo '403 - Anda tidak memiliki hak akses.';
            exit;
        }
    }
}
