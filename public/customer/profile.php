<?php
/**
 * Customer – My profile. Change name and email address.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('customer');

$pdo = getPDO();
$customerId = currentUserId();
$errors = [];

$statement = $pdo->prepare(
    "SELECT full_name, email, created_at FROM users WHERE user_id = ? AND role = 'customer'"
);
$statement->execute([$customerId]);
$profile = $statement->fetch();

if (!$profile) {
    abortWith(404, 'Profile not found.');
}

$name = $profile['full_name'];
$email = $profile['email'];

if (isPostRequest()) {
    verifyCsrfToken();

    $name = postString('full_name', 100);
    $email = strtolower(postString('email', 150));

    if (mb_strlen($name, 'UTF-8') < 2) {
        $errors[] = 'Name must contain at least 2 characters.';
    }

    if (!validEmail($email)) {
        $errors[] = 'Enter a valid email address.';
    }

    // The new email must not belong to another account
    if (!$errors) {
        $statement = $pdo->prepare('SELECT user_id FROM users WHERE email = ? AND user_id <> ?');
        $statement->execute([$email, $customerId]);

        if ($statement->fetch()) {
            $errors[] = 'Email address is already in use.';
        }
    }

    if (!$errors) {
        $update = $pdo->prepare(
            "UPDATE users SET full_name = ?, email = ? WHERE user_id = ? AND role = 'customer'"
        );
        $update->execute([$name, $email, $customerId]);

        // Keep the name in the navigation bar up to date
        $_SESSION['user']['full_name'] = $name;
        $_SESSION['user']['email'] = $email;

        setFlash('success', 'Profile updated.');
        redirect(url('/customer/profile.php'));
    }
}

render('customer/profile', [
    'pageTitle' => 'My profile',
    'name' => $name,
    'email' => $email,
    'memberSince' => $profile['created_at'],
    'errors' => $errors,
]);
