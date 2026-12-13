<?php
/**
 * Customer – My vehicles.
 *
 * @var string[] $errors
 * @var array    $vehicles
 */
?>
<div class="d-flex justify-content-between flex-wrap gap-2 mb-4">
    <h1 class="section-title">My vehicles</h1>
    <a class="btn btn-autocare" href="<?= e(url('/customer/add-vehicle.php')) ?>">Add vehicle</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
<?php endif; ?>

<?php if ($vehicles): ?>
    <div class="row g-3">
        <?php foreach ($vehicles as $vehicle): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5"><?= e($vehicle['brand'] . ' ' . $vehicle['model']) ?></h2>
                        <p><?= e($vehicle['registration_number']) ?> · <?= e($vehicle['production_year']) ?></p>

                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-success btn-sm"
                               href="<?= e(url('/customer/edit-vehicle.php?id=' . $vehicle['vehicle_id'])) ?>">Edit</a>

                            <form method="post" data-confirm="Delete this vehicle?">
                                <?= csrfField() ?>
                                <input type="hidden" name="vehicle_id" value="<?= e($vehicle['vehicle_id']) ?>">
                                <button class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info">No vehicles added yet.</div>
<?php endif; ?>
