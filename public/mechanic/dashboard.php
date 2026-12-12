<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('mechanic');
$mechanicId = (int) currentUser()['user_id'];
$pdo=getPDO();
$stmt=$pdo->prepare("SELECT status,COUNT(*) AS total FROM appointments WHERE mechanic_id=:mechanic AND status IN ('Pending','Approved','In Progress','Completed') GROUP BY status");
$stmt->execute(['mechanic'=>$mechanicId]);$counts=['Pending'=>0,'Approved'=>0,'In Progress'=>0,'Completed'=>0];
foreach($stmt->fetchAll() as $row){$counts[$row['status']]=(int)$row['total'];}
$stmt=$pdo->prepare("SELECT a.appointment_id,a.appointment_date,a.status,v.brand,v.model,v.registration_number,s.service_name FROM appointments a INNER JOIN vehicles v ON v.vehicle_id=a.vehicle_id INNER JOIN services s ON s.service_id=a.service_id WHERE a.mechanic_id=:mechanic AND a.status<>'Cancelled' ORDER BY FIELD(a.status,'In Progress','Approved','Pending','Completed'),a.appointment_date ASC LIMIT 8");
$stmt->execute(['mechanic'=>$mechanicId]);$jobs=$stmt->fetchAll();
$pageTitle='Mechanic dashboard';require __DIR__.'/../../includes/header.php';?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><div><p class="section-eyebrow mb-1">MECHANIC WORKSPACE</p><h1 class="section-title mb-0">Welcome, <?= e(currentUser()['full_name']) ?></h1></div><a class="btn btn-autocare" href="<?= e(BASE_URL) ?>/mechanic/assigned-jobs.php">View assigned jobs</a></div>
<div class="row g-3 mb-4">
<?php foreach($counts as $status=>$count): ?><div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><p class="text-secondary mb-1"><?= e($status) ?></p><p class="display-6 fw-bold mb-0"><?= e((string)$count) ?></p></div></div></div><?php endforeach; ?>
</div>
<div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h4 mb-0">Your assigned jobs</h2><a href="<?= e(BASE_URL) ?>/mechanic/assigned-jobs.php">See all jobs</a></div>
<?php if($jobs): ?><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Job</th><th>Vehicle</th><th>Service</th><th>Appointment</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($jobs as $job): ?><tr><td>#<?= e((string)$job['appointment_id']) ?></td><td><?= e($job['brand'].' '.$job['model'].' · '.$job['registration_number']) ?></td><td><?= e($job['service_name']) ?></td><td><?= e(formatDate($job['appointment_date'])) ?></td><td><span class="badge <?= e(statusBadgeClass($job['status'])) ?>"><?= e($job['status']) ?></span></td><td><a class="btn btn-sm btn-outline-success" href="<?= e(BASE_URL) ?>/mechanic/update-job.php?id=<?= e((string)$job['appointment_id']) ?>">Open</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php else: ?><div class="alert alert-info">No jobs are currently assigned to you.</div><?php endif; ?>
<?php require __DIR__.'/../../includes/footer.php'; ?>
