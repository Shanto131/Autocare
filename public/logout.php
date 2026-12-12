<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('405 Method Not Allowed. Please use the logout button.');
}
verifyCsrfToken();
logoutUser();
session_start();
session_regenerate_id(true);
setFlash('success', 'You have been logged out successfully.');
redirect(BASE_URL . '/login.php');
