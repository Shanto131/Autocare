<?php
/**
 * Login, logout and access control for the three roles:
 * customer, mechanic and admin.
 */

declare(strict_types=1);

/**
 * The logged-in user (user_id, full_name, email, role), or null for visitors.
 */
function currentUser(): ?array
{
    $user = $_SESSION['user'] ?? null;

    return is_array($user) ? $user : null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

/**
 * ID of the logged-in user. Only call this on pages that require a login.
 */
function currentUserId(): int
{
    return (int) (currentUser()['user_id'] ?? 0);
}

/**
 * Sends visitors who are not logged in to the login page.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please log in to access that page.');
        redirect(url('/login.php'));
    }
}

/**
 * Allows only users with one of the given roles, e.g. requireRole('admin').
 */
function requireRole(string|array $roles): void
{
    requireLogin();

    $allowedRoles = is_array($roles) ? $roles : [$roles];
    $role = currentUser()['role'] ?? '';

    if (!in_array($role, $allowedRoles, true)) {
        abortWith(403, '403 Forbidden: You do not have permission to access this page.');
    }
}

/**
 * Dashboard address for each role.
 */
function dashboardPathForRole(string $role): string
{
    return match ($role) {
        'admin' => url('/admin/dashboard.php'),
        'mechanic' => url('/mechanic/dashboard.php'),
        'customer' => url('/customer/dashboard.php'),
        default => url('/login.php'),
    };
}

/**
 * Saves the user in the session after a successful login.
 */
function loginUser(array $user): void
{
    // New session ID at login protects against session fixation.
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'user_id' => (int) $user['user_id'],
        'full_name' => (string) $user['full_name'],
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
    ];
    $_SESSION['last_activity'] = time();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Removes all session data and the session cookie.
 */
function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}
