<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect(dashboardPathForRole(currentUser()['role']));
}

$errors = [];
$fullName = '';
$email = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verifyCsrfToken();
    $fullName = postString('full_name', 100);
    $email = strtolower(postString('email', 150));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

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

    if (!$errors) {
        $pdo = getPDO();
        $check = $pdo->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);
        if ($check->fetch()) {
            $errors[] = 'An account with this email address already exists.';
        } else {
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare(
                    "INSERT INTO users (full_name, email, password, role)
                     VALUES (:full_name, :email, :password, 'customer')"
                );
                $insert->execute([
                    'full_name' => $fullName,
                    'email' => $email,
                    'password' => $hash
                ]);
                setFlash('success', 'Your customer account has been created. You can now log in.');
                redirect(BASE_URL . '/login.php');
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    $errors[] = 'An account with this email address already exists.';
                } else {
                    error_log('AUTOCARE registration error: ' . $exception->getMessage());
                    $errors[] = 'Registration could not be completed. Please try again.';
                }
            }
        }
    }
}

$pageTitle = 'Customer registration';
require __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-8 col-lg-6">
<div class="card auth-card"><div class="card-body p-4 p-lg-5">
<h1 class="h2 mb-2">Create your account</h1><p class="text-secondary mb-4">Register as an AUTOCARE customer.</p>
<?php if ($errors): ?><div class="alert alert-danger" role="alert"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="<?= e(BASE_URL) ?>/register.php" novalidate>
<?= csrfField() ?>
<div class="mb-3"><label for="full_name" class="form-label">Full name</label><input class="form-control" id="full_name" name="full_name" type="text" maxlength="100" autocomplete="name" required value="<?= e($fullName) ?>"></div>
<div class="mb-3"><label for="email" class="form-label">Email address</label><input class="form-control" id="email" name="email" type="email" maxlength="150" autocomplete="email" required value="<?= e($email) ?>"></div>
<div class="mb-3"><label for="password" class="form-label">Password</label><input class="form-control" id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required><div class="form-text">Use 10–72 characters (maximum 72 bytes).</div></div>
<div class="mb-4"><label for="confirm_password" class="form-label">Confirm password</label><input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
<button class="btn btn-autocare w-100" type="submit">Create account</button>
</form>
<p class="text-center mt-4 mb-0">Already registered? <a href="<?= e(BASE_URL) ?>/login.php">Log in</a></p>
</div></div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
