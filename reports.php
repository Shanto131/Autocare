<?php
/**
 * Admin – Reports.
 *
 * @var string   $reportType 'revenue' or 'history'
 * @var string   $from       First day (Y-m-d)
 * @var string   $to         Last day (Y-m-d)
 * @var string[] $errors
 * @var array    $summary    count, revenue, average (revenue report)
 * @var array    $byService  Revenue per service (revenue report)
 * @var array    $records    Completed repairs (history report)
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <div>
        <h1 class="section-title">Reports</h1>
        <p class="text-secondary mb-0">Print-friendly service history and revenue reports.</p>
    </div>
    <button class="btn btn-autocare" type="button" id="print-report-button">Print report</button>
</div>

<!-- Choose the report and the period -->
<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="get" action="<?= e(url('/admin/reports.php')) ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="report">Report type</label>
                <select class="form-select" id="report" name="report">
                    <option value="revenue" <?= $reportType === 'revenue' ? 'selected' : '' ?>>Monthly revenue</option>
                    <option value="history" <?= $reportType === 'history' ? 'selected' : '' ?>>Vehicle service history</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="from">From</label>
                <input class="form-control" type="date" id="from" name="from" value="<?= e($from) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="to">To</label>
                <input class="form-control" type="date" id="to" name="to" value="<?= e($to) ?>" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-success w-100">Generate</button>
            </div>
        </form>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger no-print"><?= e(implode(' ', $errors)) ?></div>
<?php else: ?>
    <!-- The report itself (this part is printed) -->
    <section class="report-paper" id="print-report">
        <div class="text-center mb-4">
            <h1 class="h3 fw-bold">AUTOCARE – Vehicle Service</h1>
            <h2 class="h4"><?= $reportType === 'revenue' ? 'Monthly Revenue Report' : 'Vehicle Service History Report' ?></h2>
            <p class="text-secondary">Period: <?= e(formatDate($from, 'd M Y')) ?> – <?= e(formatDate($to, 'd M Y')) ?></p>
            <p class="small">Generated: <?= e(date('d M Y H:i')) ?></p>
        </div>

        <?php if ($reportType === 'revenue'): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <div class="small text-secondary">Completed jobs</div>
                        <div class="h3"><?= e($summary['count']) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <div class="small text-secondary">Total revenue</div>
                        <div class="h3"><?= e(formatCurrency($summary['revenue'])) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <div class="small text-secondary">Average repair cost</div>
                        <div class="h3"><?= e(formatCurrency($summary['average'])) ?></div>
                    </div>
                </div>
            </div>

            <h3 class="h5">Revenue grouped by service type</h3>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Service type</th>
                            <th>Completed jobs</th>
                            <th>Total revenue</th>
                            <th>Average repair cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($byService as $row): ?>
                            <tr>
                                <td><?= e($row['service_name']) ?></td>
                                <td><?= e($row['completed_count']) ?></td>
                                <td><?= e(formatCurrency($row['revenue'])) ?></td>
                                <td><?= e(formatCurrency($row['average_cost'])) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (!$byService): ?>
                            <tr>
                                <td colspan="4" class="text-center">No completed jobs in this period.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Completed</th>
                            <th>Customer</th>
                            <th>Vehicle / Registration</th>
                            <th>Service</th>
                            <th>Mechanic</th>
                            <th>Repair description</th>
                            <th>Labour</th>
                            <th>Final cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <td><?= e(formatDate($record['completed_at'])) ?></td>
                                <td>
                                    <?= e($record['customer_name']) ?>
                                    <div class="small"><?= e($record['customer_email']) ?></div>
                                </td>
                                <td>
                                    <?= e($record['brand'] . ' ' . $record['model']) ?>
                                    <div class="small"><?= e($record['registration_number']) ?></div>
                                </td>
                                <td><?= e($record['service_name']) ?></td>
                                <td><?= e($record['mechanic_name'] ?? '—') ?></td>
                                <td><?= e($record['repair_description']) ?></td>
                                <td><?= e(formatCurrency($record['labour_cost'])) ?></td>
                                <td><?= e(formatCurrency($record['final_cost'])) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (!$records): ?>
                            <tr>
                                <td colspan="8" class="text-center">No completed service records in this period.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="mt-5 pt-3 border-top small text-secondary">AUTOCARE – Your Vehicle, Our Responsibility</div>
    </section>
<?php endif; ?>
