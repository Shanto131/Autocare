<?php
/**
 * Customer – Service history.
 *
 * @var array $records   Completed service records
 * @var float $totalCost Sum of all final costs
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="section-title">Service history</h1>
        <p class="text-secondary">Completed service records for your vehicles.</p>
    </div>
    <div>
        <span class="small text-secondary">Total recorded final cost</span>
        <div class="h3 fw-bold"><?= e(formatCurrency($totalCost)) ?></div>
    </div>
</div>

<?php if ($records): ?>
    <div class="row g-3">
        <?php foreach ($records as $record): ?>
            <div class="col-lg-6">
                <article class="card h-100">
                    <div class="card-body p-4">
                        <h2 class="h5"><?= e($record['service_name']) ?></h2>
                        <p class="text-secondary"><?= e(vehicleLabel($record)) ?></p>
                        <p class="small">Completed: <?= e(formatDate($record['completed_at'])) ?></p>
                        <p><?= nl2br(e($record['repair_description'])) ?></p>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Labour cost</span>
                            <strong><?= e(formatCurrency($record['labour_cost'])) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Final cost</span>
                            <strong class="text-success"><?= e(formatCurrency($record['final_cost'])) ?></strong>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info">No completed service records found for your vehicles.</div>
<?php endif; ?>
