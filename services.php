<?php
/**
 * Admin – Service catalogue.
 *
 * @var string[] $errors
 * @var bool     $isEditing True when an existing service is being edited
 * @var array    $form      service_id, service_name, description, price
 * @var array    $services
 */
?>
<div class="mb-4">
    <h1 class="section-title">Service catalogue</h1>
    <p class="text-secondary">Add and maintain the services available to customers.</p>
</div>

<?php partial('partials/form-errors', ['errors' => $errors]); ?>

<div class="row g-4">
    <!-- Add / edit form -->
    <div class="col-lg-5">
        <section class="card">
            <div class="card-body p-4">
                <h2 class="h5"><?= $isEditing ? 'Edit service' : 'Add service' ?></h2>

                <form method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="service_id" value="<?= e($form['service_id']) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="service_name">Service name</label>
                        <input class="form-control" id="service_name" name="service_name" maxlength="100" required
                               value="<?= e($form['service_name']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" maxlength="5000" required><?= e($form['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="price">Price (€)</label>
                        <input class="form-control" id="price" name="price" type="number" min="0" max="99999999.99"
                               step="0.01" required value="<?= e($form['price']) ?>">
                    </div>

                    <button class="btn btn-autocare"><?= $isEditing ? 'Save changes' : 'Add service' ?></button>
                    <?php if ($isEditing): ?>
                        <a class="btn btn-outline-secondary" href="<?= e(url('/admin/services.php')) ?>">Cancel edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </section>
    </div>

    <!-- List of services -->
    <div class="col-lg-7">
        <section class="card">
            <div class="card-body p-4">
                <h2 class="h5">Current services</h2>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $service): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($service['service_name']) ?></strong>
                                        <div class="small text-secondary"><?= e($service['description']) ?></div>
                                    </td>
                                    <td><?= e(formatCurrency($service['price'])) ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a class="btn btn-outline-success btn-sm"
                                               href="<?= e(url('/admin/services.php?edit=' . $service['service_id'])) ?>">Edit</a>

                                            <form method="post" action="<?= e(url('/admin/services.php')) ?>" data-confirm="Delete this service?">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="service_id" value="<?= e($service['service_id']) ?>">
                                                <button class="btn btn-outline-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
