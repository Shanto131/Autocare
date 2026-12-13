<?php
/**
 * Registration page (public). Creates a new customer account.
 * Mechanic accounts are created by the admin (admin/users.php).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (isLoggedIn()) {
    redirect(dashboardPathForRole(currentUser()['role']));
}

$errors = [];
$fullName = '';
$email = '';

if (isPostRequest()) {
    verifyCsrfToken();

    $fullName = postString('full_name', 100);
    $email = strtolower(postString('email', 150));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // 1. Check the form
    if ($fullName === '' || mb_strlen($fullName, 'UTF-8') < 2) {
        $errors[] = 'Please enter your full name (at least 2 characters).';
    }

    if (!validEmail($email)) {
        $errors[] = 'Please enter a valid email address (maximum 150 characters).';
    }

    if (!is_string($password) || strlen($password) < 10 || strlen($password) > 72) {
        $errors[] = 'Password must be 10–72 bytes long.';
    }

    if (!is_string($confirmPassword) || !is_string($password) || !hash_equals($password, $confirmPassword)) {
        $errors[] = 'The password confirmation does not match.';
    }

    // 2. Make sure the email address is not used yet
    if (!$errors) {
        $pdo = getPDO();

        $check = $pdo->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $errors[] = 'An account with this email address already exists.';
        }
    }

    // 3. Save the new customer with a hashed password
    if (!$errors) {
        try {
            $insert = $pdo->prepare(
                "INSERT INTO users (full_name, email, password, role)
                 VALUES (:full_name, :email, :password, 'customer')"
            );
            $insert->execute([
                'full_name' => $fullName,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            setFlash('success', 'Your customer account has been created. You can now log in.');
            redirect(url('/login.php'));
        } catch (PDOException $exception) {
            // 23000 = duplicate email (someone registered it at the same moment)
            if ($exception->getCode() === '23000') {
                $errors[] = 'An account with this email address already exists.';
            } else {
                error_log('AUTOCARE registration error: ' . $exception->getMessage());
                $errors[] = 'Registration could not be completed. Please try again.';
            }
        }
    }
}

render('public/register', [
    'pageTitle' => 'Customer registration',
    'styles' => ['auth.css'],
    'errors' => $errors,
    'fullName' => $fullName,
    'email' => $email,
]);
