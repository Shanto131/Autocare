<?php
/**
 * Mechanic – Job details and repair update.
 *
 * @var array       $job               Job, customer, vehicle, service and service record
 * @var string|null $nextStatus        The status the job can move to, or null
 * @var string      $repairDescription
 * @var string      $labourCost
 * @var string[]    $errors
 */

$labourForPreview = is_numeric($labourCost) ? (float) $labourCost : 0.0;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <p class="section-eyebrow mb-1">JOB #<?= e($job['appointment_id']) ?></p>
        <h1 class="section-title mb-0">Job details and repair</h1>
    </div>
    <a class="btn btn-outline-secondary" href="<?= e(url('/mechanic/assigned-jobs.php')) ?>">Back to assigned jobs</a>
</div>

<?php partial('partials/form-errors', ['errors' => $errors]); ?>

<div class="row g-4">
    <!-- Customer and vehicle -->
    <div class="col-lg-5">
        <section class="card h-100">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Customer and vehicle</h2>

                <dl class="row mb-0">
                    <dt class="col-5">Customer</dt>
                    <dd class="col-7"><?= e($job['customer_name']) ?></dd>

                    <dt class="col-5">Email</dt>
                    <dd class="col-7"><a href="mailto:<?= e($job['customer_email']) ?>"><?= e($job['customer_email']) ?></a></dd>

                    <dt class="col-5">Vehicle</dt>
                    <dd class="col-7"><?= e($job['brand'] . ' ' . $job['model']) ?></dd>

                    <dt class="col-5">Registration</dt>
                    <dd class="col-7"><?= e($job['registration_number']) ?></dd>

                    <dt class="col-5">Year</dt>
                    <dd class="col-7"><?= e($job['production_year']) ?></dd>

                    <dt class="col-5">Appointment</dt>
                    <dd class="col-7"><?= e(formatDate($job['appointment_date'])) ?></dd>

                    <dt class="col-5">Service</dt>
                    <dd class="col-7"><?= e($job['service_name']) ?></dd>

                    <dt class="col-5">Service price</dt>
                    <dd class="col-7 fw-semibold"><?= e(formatCurrency($job['service_price'])) ?></dd>

                    <dt class="col-5">Current status</dt>
                    <dd class="col-7"><?= statusBadge($job['status']) ?></dd>
                </dl>

                <?php if ($job['notes']): ?>
                    <hr>
                    <h3 class="h6">Customer notes</h3>
                    <p class="mb-0"><?= nl2br(e($job['notes'])) ?></p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Update the repair -->
    <div class="col-lg-7">
        <section class="card">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Update repair</h2>

                <?php if ($job['status'] === 'Cancelled'): ?>
                    <div class="alert alert-secondary mb-0">This appointment has been cancelled and cannot be updated.</div>

                <?php elseif ($job['status'] === 'Completed'): ?>
                    <div class="alert alert-success">This job is completed. Its service record is shown below.</div>
                    <p><strong>Repair description:</strong><br><?= nl2br(e($job['repair_description'])) ?></p>
                    <p><strong>Labour cost:</strong> <?= e(formatCurrency($job['labour_cost'])) ?></p>
                    <p><strong>Final cost:</strong> <?= e(formatCurrency($job['final_cost'])) ?></p>
                    <p class="small text-secondary">Completed: <?= e(formatDate($job['completed_at'])) ?></p>

                <?php elseif ($nextStatus !== null): ?>
                    <p class="text-secondary">
                        Next permitted status: <strong><?= e($nextStatus) ?></strong>.
                        Complete the repair details before moving the job to Completed.
                    </p>

                    <form method="post" action="<?= e(url('/mechanic/update-job.php?id=' . $job['appointment_id'])) ?>">
                        <?= csrfField() ?>
                        <input type="hidden" name="appointment_id" value="<?= e($job['appointment_id']) ?>">
                        <input type="hidden" name="status" value="<?= e($nextStatus) ?>">

                        <div class="mb-3">
                            <label class="form-label" for="repair_description">Repair description</label>
                            <textarea class="form-control" id="repair_description" name="repair_description" rows="5" maxlength="10000"
                                      placeholder="Describe inspection, work performed and parts used..."><?= e($repairDescription) ?></textarea>
                            <div class="form-text">Required when completing the job.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="labour_cost">Labour cost (€)</label>
                            <input class="form-control" id="labour_cost" name="labour_cost" type="number" min="0"
                                   max="99999999.99" step="0.01" required value="<?= e($labourCost) ?>">
                        </div>

                        <!-- Cost preview: updated live by assets/js/pages/update-job.js -->
                        <div class="alert alert-light border" id="cost-preview" data-service-price="<?= e($job['service_price']) ?>">
                            <div class="d-flex justify-content-between">
                                <span>Service price</span>
                                <strong><?= e(formatCurrency($job['service_price'])) ?></strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Labour cost</span>
                                <strong id="labour-preview"><?= e(formatCurrency($labourForPreview)) ?></strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Final cost when completed</strong>
                                <strong id="final-cost-preview"><?= e(formatCurrency((float) $job['service_price'] + $labourForPreview)) ?></strong>
                            </div>
                            <small class="text-secondary">The server recalculates and stores this amount when the job is completed.</small>
                        </div>

                        <button class="btn btn-autocare" type="submit">Move to <?= e($nextStatus) ?></button>
                    </form>

                <?php else: ?>
                    <div class="alert alert-secondary">This job cannot be updated from its current status.</div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>
