<?php
/**
 * Customer – My profile.
 *
 * @var string   $name
 * @var string   $email
 * @var string   $memberSince Date the account was created
 * @var string[] $errors
 */
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="section-title mb-4">My profile</h1>

        <div class="card">
            <div class="card-body p-4">
                <?php partial('partials/form-errors', ['errors' => $errors]); ?>

                <form method="post" action="<?= e(url('/customer/profile.php')) ?>">
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label" for="full_name">Full name</label>
                        <input class="form-control" id="full_name" name="full_name" maxlength="100" required
                               value="<?= e($name) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" maxlength="150" required
                               value="<?= e($email) ?>">
                    </div>

                    <p class="small text-secondary">Customer since <?= e(formatDate($memberSince, 'd M Y')) ?>.</p>

                    <button class="btn btn-autocare">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
