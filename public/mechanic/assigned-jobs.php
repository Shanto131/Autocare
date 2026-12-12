<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('mechanic');
$mechanicId = (int) currentUser()['user_id'];
$pdo=getPDO();
$stmt=$pdo->prepare("SELECT a.appointment_id,a.appointment_date,a.status,a.notes,v.brand,v.model,v.registration_number,s.service_name,s.price,u.full_name AS customer_name FROM appointments a INNER JOIN vehicles v ON v.vehicle_id=a.vehicle_id INNER JOIN users u ON u.user_id=v.owner_id INNER JOIN services s ON s.service_id=a.service_id WHERE a.mechanic_id=:mechanic ORDER BY FIELD(a.status,'In Progress','Approved','Pending','Completed','Cancelled'),a.appointment_date ASC");
$stmt->execute(['mechanic'=>$mechanicId]);$jobs=$stmt->fetchAll();
$pageTitle='Assigned jobs';require __DIR__.'/../../includes/header.php';?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><h1 class="section-title mb-0">Assigned jobs</h1><a class="btn btn-outline-secondary" href="<?= e(BASE_URL) ?>/mechanic/dashboard.php">Dashboard</a></div>
<?php if($jobs): ?><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Job</th><th>Customer</th><th>Vehicle</th><th>Service</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach($jobs as $job): ?><tr><td>#<?= e((string)$job['appointment_id']) ?></td><td><?= e($job['customer_name']) ?></td><td><?= e($job['brand'].' '.$job['model'].' · '.$job['registration_number']) ?></td><td><?= e($job['service_name']) ?><div class="small text-secondary"><?= e(formatCurrency($job['price'])) ?></div></td><td><?= e(formatDate($job['appointment_date'])) ?></td><td><span class="badge <?= e(statusBadgeClass($job['status'])) ?>"><?= e($job['status']) ?></span></td><td><?php if($job['status']!=='Cancelled'): ?><a class="btn btn-sm btn-outline-success" href="<?= e(BASE_URL) ?>/mechanic/update-job.php?id=<?= e((string)$job['appointment_id']) ?>">View / update</a><?php else: ?><span class="text-secondary small">Closed</span><?php endif; ?></td></tr><?php if(!empty($job['notes'])): ?><tr class="table-light"><td colspan="7"><small><strong>Customer notes:</strong> <?= e($job['notes']) ?></small></td></tr><?php endif; ?><?php endforeach; ?>
</tbody></table></div><?php else: ?><div class="alert alert-info">No jobs have been assigned to you.</div><?php endif; ?>
<?php require __DIR__.'/../../includes/footer.php'; ?>
