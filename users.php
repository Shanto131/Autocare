<?php
/**
 * Admin – Users.
 *
 * @var string[] $errors
 * @var array    $mechanic   Values of the "Create mechanic" form
 * @var string   $search     Search text
 * @var string   $roleFilter Selected role ('' = all)
 * @var string[] $roles
 * @var array    $users
 */
?>
<div class="mb-4">
    <h1 class="section-title">User management</h1>
    <p class="text-secondary">View accounts and create mechanic accounts.</p>
</div>

<?php partial('partials/form-errors', ['errors' => $errors]); ?>

<div class="row g-4">
    <!-- Create a mechanic -->
    <div class="col-lg-5">
        <section class="card">
            <div class="card-body p-4">
                <h2 class="h5">Create mechanic account</h2>

                <form method="post" action="<?= e(url('/admin/users.php')) ?>">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="create_mechanic">

                    <div class="mb-3">
                        <label class="form-label" for="full_name">Full name</label>
                        <input class="form-control" id="full_name" name="full_name" maxlength="100" required
                               value="<?= e($mechanic['full_name']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" maxlength="150" required
                               value="<?= e($mechanic['email']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Temporary password</label>
                        <input class="form-control" id="password" name="password" type="password" minlength="10"
                               maxlength="72" autocomplete="new-password" required>
                        <div class="form-text">At least 10 characters. Share it securely with the mechanic.</div>
                    </div>

                    <button class="btn btn-autocare">Create mechanic</button>
                </form>
            </div>
        </section>
    </div>

    <!-- Search and list -->
    <div class="col-lg-7">
        <section class="card">
            <div class="card-body p-4">
                <h2 class="h5">Search and filter users</h2>

                <form method="get" action="<?= e(url('/admin/users.php')) ?>" class="row g-2 mb-3">
                    <div class="col-md-7">
                        <label class="visually-hidden" for="q">Name or email</label>
                        <input class="form-control" id="q" name="q" placeholder="Name or email" value="<?= e($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="visually-hidden" for="role">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="">All roles</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= e($role) ?>" <?= $roleFilter === $role ? 'selected' : '' ?>><?= e(ucfirst($role)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-outline-success">Filter</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $account): ?>
                                <tr>
                                    <td><?= e($account['full_name']) ?></td>
                                    <td><?= e($account['email']) ?></td>
                                    <td><?= e(ucfirst($account['role'])) ?></td>
                                    <td><?= e(formatDate($account['created_at'], 'd M Y')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!$users): ?>
                    <p class="text-secondary mb-0">No matching users.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>
