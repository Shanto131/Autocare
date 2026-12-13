<?php
/**
 * Customer – form used by both "Add vehicle" and "Edit vehicle".
 *
 * @var string   $pageTitle   "Add vehicle" or "Edit vehicle"
 * @var string   $formAction  Address the form is sent to
 * @var string   $submitLabel Text of the save button
 * @var int|null $vehicleId   ID when editing, null when adding
 * @var array    $vehicle     brand, model, registration_number, production_year
 * @var string[] $errors
 */

$latestYear = (int) date('Y') + 1;
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="section-title mb-4"><?= e($pageTitle) ?></h1>

        <div class="card">
            <div class="card-body p-4">
                <?php partial('partials/form-errors', ['errors' => $errors]); ?>

                <form method="post" action="<?= e($formAction) ?>">
                    <?= csrfField() ?>
                    <?php if ($vehicleId !== null): ?>
                        <input type="hidden" name="vehicle_id" value="<?= e($vehicleId) ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="brand">Brand</label>
                            <input class="form-control" id="brand" name="brand" maxlength="60" required
                                   value="<?= e($vehicle['brand']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="model">Model</label>
                            <input class="form-control" id="model" name="model" maxlength="60" required
                                   value="<?= e($vehicle['model']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="registration_number">Registration number</label>
                            <input class="form-control" id="registration_number" name="registration_number"
                                   maxlength="30" required value="<?= e($vehicle['registration_number']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="production_year">Production year</label>
                            <input class="form-control" id="production_year" name="production_year" type="number"
                                   min="1886" max="<?= e($latestYear) ?>" required
                                   value="<?= e($vehicle['production_year']) ?>">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-autocare"><?= e($submitLabel) ?></button>
                        <a class="btn btn-outline-secondary" href="<?= e(url('/customer/vehicles.php')) ?>">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
