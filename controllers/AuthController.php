
<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $user;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->user = new User();
    }

    // Menampilkan halaman login
    public function index(): void
    {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $error = null;
        require __DIR__ . '/../views/auth/login.php';
    }

    // Proses login
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=login');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        try {
            $data = $this->user->findByUsername($username);

            if (
                !$data ||
                !password_verify($password, $data['password'])
            ) {
                $error = 'Username atau password salah.';
                require __DIR__ . '/../views/auth/login.php';
                return;
            }

            if (!in_array($data['role'], ['admin', 'kasir'], true)) {
                $error = 'Role pengguna tidak valid.';
                require __DIR__ . '/../views/auth/login.php';
                return;
            }

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id_user'  => $data['id_user'],
                'nama'     => $data['nama'],
                'username' => $data['username'],
                'role'     => $data['role']
            ];

            header('Location: index.php?page=dashboard');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Terjadi kesalahan pada sistem.';
            require __DIR__ . '/../views/auth/login.php';
        }
    }

    // Logout
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: index.php?page=login');
        exit;
    }
}
