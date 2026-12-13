<?php
/**
 * Login page.
 *
 * @var string $error Error message ('' when there is none)
 * @var string $email Email address typed by the user
 */
?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="card auth-card">
            <div class="card-body p-4 p-lg-5">
                <h1 class="h2 mb-2">Welcome back</h1>
                <p class="text-secondary mb-4">Sign in to your AUTOCARE account.</p>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= e(url('/login.php')) ?>">
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input class="form-control" id="email" name="email" type="email" maxlength="150"
                               autocomplete="username" required value="<?= e($email) ?>">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input class="form-control" id="password" name="password" type="password"
                               autocomplete="current-password" required>
                    </div>

                    <button class="btn btn-autocare w-100" type="submit">Log in</button>
                </form>

                <p class="text-center mt-4 mb-0">
                    New customer? <a href="<?= e(url('/register.php')) ?>">Create an account</a>
                </p>
            </div>
        </div>
    </div>
</div>
