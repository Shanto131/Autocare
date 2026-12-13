<?php
/**
 * Registration page.
 *
 * @var string[] $errors   Validation errors
 * @var string   $fullName Name typed by the user
 * @var string   $email    Email address typed by the user
 */
?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card auth-card">
            <div class="card-body p-4 p-lg-5">
                <h1 class="h2 mb-2">Create your account</h1>
                <p class="text-secondary mb-4">Register as an AUTOCARE customer.</p>

                <?php partial('partials/form-errors', ['errors' => $errors]); ?>

                <form method="post" action="<?= e(url('/register.php')) ?>" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full name</label>
                        <input class="form-control" id="full_name" name="full_name" type="text" maxlength="100"
                               autocomplete="name" required value="<?= e($fullName) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input class="form-control" id="email" name="email" type="email" maxlength="150"
                               autocomplete="email" required value="<?= e($email) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input class="form-control" id="password" name="password" type="password" minlength="10"
                               maxlength="72" autocomplete="new-password" required>
                        <div class="form-text">Use 10–72 characters (maximum 72 bytes).</div>
                    </div>

                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirm password</label>
                        <input class="form-control" id="confirm_password" name="confirm_password" type="password"
                               minlength="10" maxlength="72" autocomplete="new-password" required>
                    </div>

                    <button class="btn btn-autocare w-100" type="submit">Create account</button>
                </form>

                <p class="text-center mt-4 mb-0">
                    Already registered? <a href="<?= e(url('/login.php')) ?>">Log in</a>
                </p>
            </div>
        </div>
    </div>
</div>
