<?php
// admin/auth.php - Login/logout handling
require_once __DIR__ . '/../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void {
    if (!admin_logged_in()) {
        header('Location: /admin/');
        exit;
    }
}

function generate_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(string $token): bool {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $db = get_db();
            $stmt = $db->prepare('SELECT id, password_hash FROM admin_users WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_user'] = $username;
                header('Location: /admin/dashboard.php');
                exit;
            } else {
                $_SESSION['login_error'] = 'Gecersiz kullanici adi veya sifre.';
                header('Location: /admin/');
                exit;
            }
        } catch (Exception $e) {
            $_SESSION['login_error'] = 'Bir hata olustu.';
            header('Location: /admin/');
            exit;
        }
    }

    if ($_POST['action'] === 'logout') {
        session_destroy();
        header('Location: /admin/');
        exit;
    }
}
