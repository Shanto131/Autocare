<?php
/**
 * Customer dashboard.
 *
 * @var array $counters           Boxes at the top (label, value, page)
 * @var array $quickLinks         page => label
 * @var array $recentAppointments Latest appointments
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <p class="section-eyebrow mb-1">CUSTOMER AREA</p>
        <h1 class="section-title">Welcome, <?= e(currentUser()['full_name']) ?></h1>
    </div>
    <a class="btn btn-autocare" href="<?= e(url('/customer/book-service.php')) ?>">Book a service</a>
</div>

<!-- Counters -->
<div class="row g-3 mb-4">
    <?php foreach ($counters as $counter): ?>
        <div class="col-md-4">
            <a class="card h-100 text-decoration-none" href="<?= e(url('/customer/' . $counter['page'])) ?>">
                <div class="card-body">
                    <p class="text-secondary mb-1"><?= e($counter['label']) ?></p>
                    <div class="display-6 fw-bold"><?= e($counter['value']) ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Quick links -->
<h2 class="h4">Quick links</h2>
<div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach ($quickLinks as $page => $label): ?>
        <a class="btn btn-outline-success" href="<?= e(url('/customer/' . $page)) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div>

<!-- Recent appointments -->
<h2 class="h4">Recent appointments</h2>
<?php if ($recentAppointments): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentAppointments as $appointment): ?>
                    <tr>
                        <td><?= e($appointment['brand'] . ' ' . $appointment['model']) ?></td>
                        <td><?= e($appointment['service_name']) ?></td>
                        <td><?= e(formatDate($appointment['appointment_date'])) ?></td>
                        <td><?= statusBadge($appointment['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">No appointments yet.</div>
<?php endif; ?>
