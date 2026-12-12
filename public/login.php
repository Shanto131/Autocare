<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect(dashboardPathForRole(currentUser()['role']));
}

$error = '';
$email = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verifyCsrfToken();
    $email = strtolower(postString('email', 150));
    $password = $_POST['password'] ?? '';

    if (!validEmail($email) || !is_string($password) || $password === '' || strlen($password) > 72) {
        $error = 'Please enter a valid email address and password.';
    } else {
        $statement = getPDO()->prepare(
            'SELECT user_id, full_name, email, password, role FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if ($user && password_verify($password, (string)$user['password'])) {
            if (password_needs_rehash((string)$user['password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $update = getPDO()->prepare('UPDATE users SET password = :password WHERE user_id = :user_id');
                $update->execute(['password' => $newHash, 'user_id' => (int)$user['user_id']]);
            }
            loginUser($user);
            redirect(dashboardPathForRole((string)$user['role']));
        }
        // Keep the response generic to avoid revealing whether an email is registered.
        $error = 'The email address or password is incorrect.';
    }
}

$pageTitle = 'Login';
require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-8 col-lg-5">
<div class="card auth-card"><div class="card-body p-4 p-lg-5">
<h1 class="h2 mb-2">Welcome back</h1><p class="text-secondary mb-4">Sign in to your AUTOCARE account.</p>
<?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="<?= e(BASE_URL) ?>/login.php">
<?= csrfField() ?>
<div class="mb-3"><label for="email" class="form-label">Email address</label><input class="form-control" id="email" name="email" type="email" maxlength="150" autocomplete="username" required value="<?= e($email) ?>"></div>
<div class="mb-4"><label for="password" class="form-label">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
<button class="btn btn-autocare w-100" type="submit">Log in</button>
</form>
<p class="text-center mt-4 mb-0">New customer? <a href="<?= e(BASE_URL) ?>/register.php">Create an account</a></p>
</div></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
