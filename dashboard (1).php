<?php
/**
 * Mechanic dashboard.
 *
 * @var array $counts status => number of jobs
 * @var array $jobs   Next assigned jobs
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <p class="section-eyebrow mb-1">MECHANIC WORKSPACE</p>
        <h1 class="section-title mb-0">Welcome, <?= e(currentUser()['full_name']) ?></h1>
    </div>
    <a class="btn btn-autocare" href="<?= e(url('/mechanic/assigned-jobs.php')) ?>">View assigned jobs</a>
</div>

<!-- Number of jobs per status -->
<div class="row g-3 mb-4">
    <?php foreach ($counts as $status => $count): ?>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <p class="text-secondary mb-1"><?= e($status) ?></p>
                    <p class="display-6 fw-bold mb-0"><?= e($count) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Your assigned jobs</h2>
    <a href="<?= e(url('/mechanic/assigned-jobs.php')) ?>">See all jobs</a>
</div>

<?php if ($jobs): ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Job</th>
                    <th>Vehicle</th>
                    <th>Service</th>
                    <th>Appointment</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jobs as $job): ?>
                    <tr>
                        <td>#<?= e($job['appointment_id']) ?></td>
                        <td><?= e(vehicleLabel($job)) ?></td>
                        <td><?= e($job['service_name']) ?></td>
                        <td><?= e(formatDate($job['appointment_date'])) ?></td>
                        <td><?= statusBadge($job['status']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-success"
                               href="<?= e(url('/mechanic/update-job.php?id=' . $job['appointment_id'])) ?>">Open</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">No jobs are currently assigned to you.</div>
<?php endif; ?>
