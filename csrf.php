<?php
/**
 * Protection against cross-site request forgery (CSRF).
 *
 * Every form that changes data contains a hidden secret token.
 * The server only accepts the form if the token matches the one in the session.
 */

declare(strict_types=1);

/**
 * Returns the secret token for this session (creates it if needed).
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Hidden form field that carries the token. Print it inside every POST form.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/**
 * Stops the request (HTTP 419) if a POST form was sent without a valid token.
 */
function verifyCsrfToken(): void
{
    if (!isPostRequest()) {
        return;
    }

    $submitted = $_POST['csrf_token'] ?? '';
    $known = $_SESSION['csrf_token'] ?? '';

    $isValid = is_string($submitted)
        && is_string($known)
        && $submitted !== ''
        && $known !== ''
        && hash_equals($known, $submitted);

    if (!$isValid) {
        abortWith(419, '419: Invalid or expired form token. Please return and try again.');
    }
}
