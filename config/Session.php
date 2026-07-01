<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Session
{
    public static function login(array $user): void
    {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['nim']      = $user['nim'];
        $_SESSION['nama']     = $user['nama_lengkap'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['login_time'] = time();
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . self::baseUrl() . 'index.php?page=login');
            exit;
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_unset();
        session_destroy();
    }

    public static function baseUrl(): string
    {
        return '/';
    }

    public static function flash(string $key, ?string $message = null)
    {
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
            return null;
        }
        $msg = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
}
