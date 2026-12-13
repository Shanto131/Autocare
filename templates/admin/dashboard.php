<?php
/**
 * Admin dashboard.
 *
 * @var array $statCards          Boxes at the top (label, value, page)
 * @var array $statusCounts       status, total
 * @var array $recentAppointments Newest appointments
 */
?>
<div class="mb-4">
    <p class="section-eyebrow mb-1">ADMINISTRATION</p>
    <h1 class="section-title">Admin dashboard</h1>
</div>

<!-- Totals -->
<div class="row g-3 mb-4">
    <?php foreach ($statCards as $card): ?>
        <div class="col-sm-6 col-xl-3">
            <a class="card h-100 text-decoration-none" href="<?= e(url('/admin/' . $card['page'])) ?>">
                <div class="card-body">
                    <div class="text-secondary mb-2"><?= e($card['label']) ?></div>
                    <div class="h2 fw-bold mb-0"><?= e($card['value']) ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Appointments per status -->
    <div class="col-lg-4">
        <section class="card h-100">
            <div class="card-body">
                <h2 class="h5">Appointments by status</h2>

                <?php if ($statusCounts): ?>
                    <?php foreach ($statusCounts as $row): ?>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span><?= statusBadge($row['status']) ?></span>
                            <strong><?= e($row['total']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-secondary">No appointments yet.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Newest appointments -->
    <div class="col-lg-8">
        <section class="card">
            <div class="card-body">
                <h2 class="h5">Recent appointments</h2>

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Service</th>
                                <th>Mechanic</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentAppointments as $appointment): ?>
                                <tr>
                                    <td><?= e($appointment['customer_name']) ?></td>
                                    <td><?= e(vehicleLabel($appointment)) ?></td>
                                    <td><?= e($appointment['service_name']) ?></td>
                                    <td><?= e($appointment['mechanic_name'] ?? 'Unassigned') ?></td>
                                    <td><?= statusBadge($appointment['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
