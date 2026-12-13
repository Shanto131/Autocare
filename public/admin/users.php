<?php
/**
 * Admin – Users. Search all accounts and create mechanic accounts.
 * (Customers register themselves on register.php.)
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

const USER_ROLES = ['customer', 'mechanic', 'admin'];

$pdo = getPDO();
$errors = [];

// Values of the "Create mechanic" form
$mechanic = ['full_name' => '', 'email' => ''];

if (isPostRequest()) {
    verifyCsrfToken();

    if (($_POST['action'] ?? '') !== 'create_mechanic') {
        $errors[] = 'Invalid action.';
    } else {
        $mechanic = [
            'full_name' => postString('full_name', 100),
            'email' => strtolower(postString('email', 150)),
        ];
        $password = $_POST['password'] ?? '';

        if (mb_strlen($mechanic['full_name'], 'UTF-8') < 2) {
            $errors[] = 'Name must contain at least 2 characters.';
        }

        if (!validEmail($mechanic['email'])) {
            $errors[] = 'Enter a valid email address.';
        }

        if (!is_string($password) || strlen($password) < 10 || strlen($password) > 72) {
            $errors[] = 'Password must be 10–72 characters.';
        }

        if (!$errors) {
            $statement = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
            $statement->execute([$mechanic['email']]);

            if ($statement->fetch()) {
                $errors[] = 'Email address already exists.';
            }
        }

        if (!$errors) {
            try {
                $insert = $pdo->prepare(
                    "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'mechanic')"
                );
                $insert->execute([
                    $mechanic['full_name'],
                    $mechanic['email'],
                    password_hash($password, PASSWORD_DEFAULT),
                ]);

                setFlash('success', 'Mechanic account created.');
                redirect(url('/admin/users.php'));
            } catch (PDOException $exception) {
                error_log('AUTOCARE admin create mechanic: ' . $exception->getMessage());
                $errors[] = 'Could not create mechanic account.';
            }
        }
    }
}

// Search and filter (from the address bar, e.g. ?q=emma&role=customer)
$search = queryString('q');
$roleFilter = queryString('role');

if (!in_array($roleFilter, USER_ROLES, true)) {
    $roleFilter = '';
}

$sql = 'SELECT user_id, full_name, email, role, created_at FROM users WHERE 1 = 1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (full_name LIKE ? OR email LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

if ($roleFilter !== '') {
    $sql .= ' AND role = ?';
    $params[] = $roleFilter;
}

$sql .= ' ORDER BY created_at DESC LIMIT 300';

$statement = $pdo->prepare($sql);
$statement->execute($params);

render('admin/users', [
    'pageTitle' => 'Manage users',
    'errors' => $errors,
    'mechanic' => $mechanic,
    'search' => $search,
    'roleFilter' => $roleFilter,
    'roles' => USER_ROLES,
    'users' => $statement->fetchAll(),
]);
