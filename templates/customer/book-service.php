<?php
/**
 * Customer – Book a service.
 *
 * @var array    $vehicles The customer's vehicles
 * @var array    $services All services
 * @var array    $form     vehicle_id, service_id, appointment_date, notes
 * @var string[] $errors
 */
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="section-title mb-4">Book a service</h1>

        <?php if (!$vehicles): ?>
            <div class="alert alert-warning">
                Add a vehicle before booking. <a href="<?= e(url('/customer/add-vehicle.php')) ?>">Add vehicle</a>
            </div>
        <?php elseif (!$services): ?>
            <div class="alert alert-info">No services are available.</div>
        <?php else: ?>
            <div class="card">
                <div class="card-body p-4">
                    <?php partial('partials/form-errors', ['errors' => $errors]); ?>

                    <form method="post" action="<?= e(url('/customer/book-service.php')) ?>">
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label class="form-label" for="vehicle_id">Your vehicle</label>
                            <select class="form-select" id="vehicle_id" name="vehicle_id" required>
                                <option value="">Select vehicle</option>
                                <?php foreach ($vehicles as $vehicle): ?>
                                    <option value="<?= e($vehicle['vehicle_id']) ?>"
                                        <?= $form['vehicle_id'] === (string) $vehicle['vehicle_id'] ? 'selected' : '' ?>>
                                        <?= e($vehicle['brand'] . ' ' . $vehicle['model'] . ' — ' . $vehicle['registration_number']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="service_id">Service</label>
                            <select class="form-select" id="service_id" name="service_id" required>
                                <option value="">Select service</option>
                                <?php foreach ($services as $service): ?>
                                    <option value="<?= e($service['service_id']) ?>"
                                        <?= $form['service_id'] === (string) $service['service_id'] ? 'selected' : '' ?>>
                                        <?= e($service['service_name'] . ' — ' . formatCurrency($service['price'])) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="appointment_date">Preferred date and time</label>
                            <input class="form-control" id="appointment_date" name="appointment_date" type="datetime-local"
                                   required value="<?= e($form['appointment_date']) ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="notes">Description / notes</label>
                            <textarea class="form-control" id="notes" name="notes" maxlength="2000" rows="4"><?= e($form['notes']) ?></textarea>
                        </div>

                        <button class="btn btn-autocare">Submit appointment</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
