<?php
/**
 * Admin – Appointments.
 *
 * @var string[] $errors
 * @var array    $filters      Current search values
 * @var string[] $statuses     All appointment statuses
 * @var array    $appointments Search results
 * @var array    $mechanics    user_id, full_name
 */

$textFilters = [
    'customer' => 'Customer name',
    'registration' => 'Registration number',
    'brand' => 'Vehicle brand',
    'service' => 'Service',
    'mechanic' => 'Mechanic',
];
?>
<div class="mb-4">
    <h1 class="section-title">Appointment management</h1>
    <p class="text-secondary">Search, filter, approve, cancel and assign mechanics.</p>
</div>

<?php partial('partials/form-errors', ['errors' => $errors]); ?>

<!-- Search and filters -->
<section class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5">Search and filters</h2>

        <form method="get" action="<?= e(url('/admin/appointments.php')) ?>" class="row g-3">
            <?php foreach ($textFilters as $key => $label): ?>
                <div class="col-sm-6 col-lg-4">
                    <label class="form-label" for="<?= e($key) ?>"><?= e($label) ?></label>
                    <input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($filters[$key]) ?>">
                </div>
            <?php endforeach; ?>

            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $status): ?>
                        <option <?= $filters['status'] === $status ? 'selected' : '' ?> value="<?= e($status) ?>"><?= e($status) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="date_from">Date from</label>
                <input class="form-control" id="date_from" name="date_from" type="date" value="<?= e($filters['date_from']) ?>">
            </div>

            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="date_to">Date to</label>
                <input class="form-control" id="date_to" name="date_to" type="date" value="<?= e($filters['date_to']) ?>">
            </div>

            <div class="col-12">
                <button class="btn btn-autocare">Apply filters</button>
                <a class="btn btn-outline-secondary" href="<?= e(url('/admin/appointments.php')) ?>">Clear</a>
            </div>
        </form>
    </div>
</section>

<!-- Results -->
<section class="card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between">
            <h2 class="h5">Appointments</h2>
            <span class="text-secondary small"><?= count($appointments) ?> result(s), maximum 500 shown</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Customer / vehicle</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Assign mechanic</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <?php $isClosed = in_array($appointment['status'], ['Completed', 'Cancelled'], true); ?>
                        <tr>
                            <td>
                                <strong><?= e($appointment['customer_name']) ?></strong>
                                <div class="small text-secondary"><?= e(vehicleLabel($appointment)) ?></div>
                            </td>
                            <td>
                                <?= e($appointment['service_name']) ?>
                                <div class="small text-secondary"><?= e(formatCurrency($appointment['service_price'])) ?></div>
                            </td>
                            <td><?= e(formatDate($appointment['appointment_date'])) ?></td>
                            <td><?= statusBadge($appointment['status']) ?></td>

                            <!-- Assign a mechanic (only while the appointment is open) -->
                            <td>
                                <?php if (!$isClosed): ?>
                                    <form method="post" class="d-flex gap-1">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="assign">
                                        <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                        <select class="form-select form-select-sm" name="mechanic_id" aria-label="Assign mechanic">
                                            <option value="">Choose</option>
                                            <?php foreach ($mechanics as $mechanic): ?>
                                                <option value="<?= e($mechanic['user_id']) ?>"
                                                    <?= (int) $appointment['mechanic_id'] === (int) $mechanic['user_id'] ? 'selected' : '' ?>>
                                                    <?= e($mechanic['full_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-outline-success btn-sm">Save</button>
                                    </form>
                                <?php else: ?>
                                    <?= e($appointment['mechanic_name'] ?? '—') ?>
                                <?php endif; ?>
                            </td>

                            <!-- Approve / cancel (only for pending or approved appointments) -->
                            <td>
                                <?php if (in_array($appointment['status'], ['Pending', 'Approved'], true)): ?>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php if ($appointment['status'] === 'Pending'): ?>
                                            <form method="post">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="action" value="status">
                                                <input type="hidden" name="status" value="Approved">
                                                <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                                <button class="btn btn-primary btn-sm">Approve</button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="post" data-confirm="Cancel this appointment?">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="status" value="Cancelled">
                                            <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                            <button class="btn btn-outline-danger btn-sm">Cancel</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (!$appointments): ?>
            <p class="text-secondary mb-0">No appointments match these filters.</p>
        <?php endif; ?>
    </div>
</section>
