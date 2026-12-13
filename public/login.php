<?php
/**
 * Login page (public). One login form for customers, mechanics and the admin.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

// Users who are already logged in go straight to their dashboard.
if (isLoggedIn()) {
    redirect(dashboardPathForRole(currentUser()['role']));
}

$error = '';
$email = '';

if (isPostRequest()) {
    verifyCsrfToken();

    $email = strtolower(postString('email', 150));
    $password = $_POST['password'] ?? '';

    // bcrypt only uses the first 72 bytes of a password, so longer ones are refused.
    if (!validEmail($email) || !is_string($password) || $password === '' || strlen($password) > 72) {
        $error = 'Please enter a valid email address and password.';
    } else {
        $pdo = getPDO();

        $statement = $pdo->prepare(
            'SELECT user_id, full_name, email, password, role
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if ($user && password_verify($password, (string) $user['password'])) {
            // Upgrade the stored hash if PHP's default algorithm has changed.
            if (password_needs_rehash((string) $user['password'], PASSWORD_DEFAULT)) {
                $update = $pdo->prepare('UPDATE users SET password = :password WHERE user_id = :user_id');
                $update->execute([
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'user_id' => (int) $user['user_id'],
                ]);
            }

            loginUser($user);
            redirect(dashboardPathForRole((string) $user['role']));
        }

        // Same message for a wrong email and a wrong password,
        // so nobody can find out which email addresses are registered.
        $error = 'The email address or password is incorrect.';
    }
}

render('public/login', [
    'pageTitle' => 'Login',
    'styles' => ['auth.css'],
    'error' => $error,
    'email' => $email,
]);
