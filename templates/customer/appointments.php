<?php
/**
 * Customer – My appointments.
 *
 * @var string[] $errors
 * @var array    $appointments
 */
?>
<h1 class="section-title mb-4">My appointments</h1>

<?php if ($errors): ?>
    <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
<?php endif; ?>

<?php if ($appointments): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Mechanic</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appointment): ?>
                    <tr>
                        <td><?= e(vehicleLabel($appointment)) ?></td>
                        <td>
                            <?= e($appointment['service_name']) ?>
                            <div class="small text-secondary"><?= e(formatCurrency($appointment['price'])) ?></div>
                        </td>
                        <td><?= e(formatDate($appointment['appointment_date'])) ?></td>
                        <td><?= e($appointment['mechanic_name'] ?? 'Not assigned') ?></td>
                        <td><?= statusBadge($appointment['status']) ?></td>
                        <td>
                            <?php if ($appointment['status'] === 'Pending'): ?>
                                <form method="post" data-confirm="Cancel this pending appointment?">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="appointment_id" value="<?= e($appointment['appointment_id']) ?>">
                                    <button class="btn btn-outline-danger btn-sm">Cancel</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php if ($appointment['notes']): ?>
                        <tr class="table-light">
                            <td colspan="6"><small><strong>Notes:</strong> <?= e($appointment['notes']) ?></small></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        No appointments yet. <a href="<?= e(url('/customer/book-service.php')) ?>">Book a service</a>.
    </div>
<?php endif; ?>
