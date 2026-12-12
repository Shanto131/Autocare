<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('admin');
$adminId=(int)currentUser()['user_id'];
$pdo=getPDO();

$stats=[];
$stats['customers']=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$stats['mechanics']=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='mechanic'")->fetchColumn();
$stats['appointments']=(int)$pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$q=$pdo->query("SELECT COALESCE(SUM(sr.final_cost),0) FROM service_records sr INNER JOIN appointments a ON a.appointment_id=sr.appointment_id WHERE a.status='Completed' AND sr.completed_at >= DATE_FORMAT(CURRENT_DATE,'%Y-%m-01') AND sr.completed_at < DATE_ADD(DATE_FORMAT(CURRENT_DATE,'%Y-%m-01'),INTERVAL 1 MONTH)");
$stats['revenue']=(float)$q->fetchColumn();
$q=$pdo->query("SELECT status,COUNT(*) AS total FROM appointments GROUP BY status");$statusCounts=$q->fetchAll();
$q=$pdo->query("SELECT a.appointment_id,a.appointment_date,a.status,v.brand,v.model,v.registration_number,u.full_name customer_name,s.service_name,m.full_name mechanic_name FROM appointments a JOIN vehicles v ON v.vehicle_id=a.vehicle_id JOIN users u ON u.user_id=v.owner_id JOIN services s ON s.service_id=a.service_id LEFT JOIN users m ON m.user_id=a.mechanic_id ORDER BY a.created_at DESC LIMIT 8");$recent=$q->fetchAll();
$pageTitle='Admin dashboard';require __DIR__.'/../../includes/header.php';?>
<div class="mb-4"><p class="section-eyebrow mb-1">ADMINISTRATION</p><h1 class="section-title">Admin dashboard</h1></div>
<div class="row g-3 mb-4"><?php foreach([['Customers',$stats['customers'],'users.php'],['Mechanics',$stats['mechanics'],'users.php'],['Appointments',$stats['appointments'],'appointments.php'],['This month revenue',formatCurrency($stats['revenue']),'reports.php']] as [$label,$value,$url]): ?><div class="col-sm-6 col-xl-3"><a class="card h-100 text-decoration-none" href="<?= e(BASE_URL.'/admin/'.$url) ?>"><div class="card-body"><div class="text-secondary mb-2"><?= e($label) ?></div><div class="h2 fw-bold mb-0"><?= e((string)$value) ?></div></div></a></div><?php endforeach; ?></div>
<div class="row g-4"><div class="col-lg-4"><section class="card h-100"><div class="card-body"><h2 class="h5">Appointments by status</h2><?php if($statusCounts): foreach($statusCounts as $s): ?><div class="d-flex justify-content-between py-2 border-bottom"><span><span class="badge <?= e(statusBadgeClass($s['status'])) ?>"><?= e($s['status']) ?></span></span><strong><?= e((string)$s['total']) ?></strong></div><?php endforeach; else: ?><p class="text-secondary">No appointments yet.</p><?php endif; ?></div></section></div>
<div class="col-lg-8"><section class="card"><div class="card-body"><h2 class="h5">Recent appointments</h2><div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Customer</th><th>Vehicle</th><th>Service</th><th>Mechanic</th><th>Status</th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td><?= e($r['customer_name']) ?></td><td><?= e($r['brand'].' '.$r['model'].' · '.$r['registration_number']) ?></td><td><?= e($r['service_name']) ?></td><td><?= e($r['mechanic_name']??'Unassigned') ?></td><td><span class="badge <?= e(statusBadgeClass($r['status'])) ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div></section></div></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
