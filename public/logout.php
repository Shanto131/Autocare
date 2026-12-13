<?php
/**
 * Logout. Only works with the Logout button (POST with a CSRF token),
 * so another website cannot log the user out with a simple link.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (!isPostRequest()) {
    header('Allow: POST');
    abortWith(405, '405 Method Not Allowed. Please use the logout button.');
}

verifyCsrfToken();
logoutUser();

// Start a new, empty session so the "logged out" message can be shown.
session_start();
session_regenerate_id(true);

setFlash('success', 'You have been logged out successfully.');
redirect(url('/login.php'));
