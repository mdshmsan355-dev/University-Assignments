<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}
function is_admin(): bool {
    return !empty($_SESSION['is_admin']);
}
function require_admin(): void {
    if (!is_admin()) {
        header('Location: users_page.php');
        exit;
    }
}
function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
function asset(string $path): string {
    return 'assets/' . ltrim($path, '/');
}
