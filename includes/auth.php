<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    if (!headers_sent()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    }
    $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && strtolower((string)$_SERVER['HTTPS']) !== 'off';
    session_name('AUTOCARE_SESSION');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => BASE_URL . '/', 'domain' => '',
        'secure' => $https, 'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
    if (!isset($_SESSION['created_at'])) {
        session_regenerate_id(true);
        $_SESSION['created_at'] = time();
    }
    if (isset($_SESSION['last_activity']) && time() - (int)$_SESSION['last_activity'] > 1800) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['last_activity'] = time();
}
startSecureSession();

function currentUser(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}
function isLoggedIn(): bool { return currentUser() !== null; }

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please log in to access that page.');
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}
function requireRole(string|array $roles): void
{
    requireLogin();
    $allowed = is_array($roles) ? $roles : [$roles];
    $user = currentUser();
    if (!$user || !in_array($user['role'] ?? '', $allowed, true)) {
        http_response_code(403);
        exit('403 Forbidden: You do not have permission to access this page.');
    }
}
function dashboardPathForRole(string $role): string
{
    return match ($role) {
        'admin' => BASE_URL . '/admin/dashboard.php',
        'mechanic' => BASE_URL . '/mechanic/dashboard.php',
        'customer' => BASE_URL . '/customer/dashboard.php',
        default => BASE_URL . '/login.php'
    };
}
function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'user_id' => (int)$user['user_id'],
        'full_name' => (string)$user['full_name'],
        'email' => (string)$user['email'],
        'role' => (string)$user['role']
    ];
    $_SESSION['last_activity'] = time();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time()-42000, 'path' => $p['path'], 'domain' => $p['domain'],
            'secure' => $p['secure'], 'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?? 'Lax'
        ]);
    }
    session_destroy();
}
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(csrfToken(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
}
function verifyCsrfToken(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') return;
    $submitted = $_POST['csrf_token'] ?? '';
    $known = $_SESSION['csrf_token'] ?? '';
    if (!is_string($submitted) || !is_string($known) || $submitted === '' ||
        $known === '' || !hash_equals($known, $submitted)) {
        http_response_code(419);
        exit('419: Invalid or expired form token. Please return and try again.');
    }
}
