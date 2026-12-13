<?php
/**
 * Mechanic – Assigned jobs.
 *
 * @var array $jobs All jobs assigned to the mechanic
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="section-title mb-0">Assigned jobs</h1>
    <a class="btn btn-outline-secondary" href="<?= e(url('/mechanic/dashboard.php')) ?>">Dashboard</a>
</div>

<?php if ($jobs): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Job</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jobs as $job): ?>
                    <tr>
                        <td>#<?= e($job['appointment_id']) ?></td>
                        <td><?= e($job['customer_name']) ?></td>
                        <td><?= e(vehicleLabel($job)) ?></td>
                        <td>
                            <?= e($job['service_name']) ?>
                            <div class="small text-secondary"><?= e(formatCurrency($job['price'])) ?></div>
                        </td>
                        <td><?= e(formatDate($job['appointment_date'])) ?></td>
                        <td><?= statusBadge($job['status']) ?></td>
                        <td>
                            <?php if ($job['status'] !== 'Cancelled'): ?>
                                <a class="btn btn-sm btn-outline-success"
                                   href="<?= e(url('/mechanic/update-job.php?id=' . $job['appointment_id'])) ?>">View / update</a>
                            <?php else: ?>
                                <span class="text-secondary small">Closed</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php if (!empty($job['notes'])): ?>
                        <tr class="table-light">
                            <td colspan="7"><small><strong>Customer notes:</strong> <?= e($job['notes']) ?></small></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">No jobs have been assigned to you.</div>
<?php endif; ?>
