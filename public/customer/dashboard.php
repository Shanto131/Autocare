<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('customer');
$customerId = (int) currentUser()['user_id'];

$pdo=getPDO();
$q=$pdo->prepare('SELECT COUNT(*) FROM vehicles WHERE owner_id=?');$q->execute([$customerId]);$vehicleCount=(int)$q->fetchColumn();
$q=$pdo->prepare("SELECT COUNT(*) FROM appointments a JOIN vehicles v ON v.vehicle_id=a.vehicle_id WHERE v.owner_id=? AND a.status IN ('Pending','Approved','In Progress')");$q->execute([$customerId]);$activeCount=(int)$q->fetchColumn();
$q=$pdo->prepare("SELECT COUNT(*) FROM appointments a JOIN vehicles v ON v.vehicle_id=a.vehicle_id WHERE v.owner_id=? AND a.status='Completed'");$q->execute([$customerId]);$completedCount=(int)$q->fetchColumn();
$q=$pdo->prepare('SELECT a.appointment_date,a.status,v.brand,v.model,s.service_name FROM appointments a JOIN vehicles v ON v.vehicle_id=a.vehicle_id JOIN services s ON s.service_id=a.service_id WHERE v.owner_id=? ORDER BY a.appointment_date DESC LIMIT 5');$q->execute([$customerId]);$recent=$q->fetchAll();
$pageTitle='Customer dashboard';require __DIR__.'/../../includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><div><p class="section-eyebrow mb-1">CUSTOMER AREA</p><h1 class="section-title">Welcome, <?= e(currentUser()['full_name']) ?></h1></div><a class="btn btn-autocare" href="<?= e(BASE_URL) ?>/customer/book-service.php">Book a service</a></div>
<div class="row g-3 mb-4"><?php foreach([['Your vehicles',$vehicleCount,'vehicles.php'],['Active appointments',$activeCount,'appointments.php'],['Completed appointments',$completedCount,'history.php']] as [$label,$value,$url]): ?><div class="col-md-4"><a class="card h-100 text-decoration-none" href="<?= e(BASE_URL.'/customer/'.$url) ?>"><div class="card-body"><p class="text-secondary mb-1"><?= e($label) ?></p><div class="display-6 fw-bold"><?= e((string)$value) ?></div></div></a></div><?php endforeach; ?></div>
<h2 class="h4">Quick links</h2><div class="d-flex flex-wrap gap-2 mb-4"><?php foreach(['vehicles.php'=>'My vehicles','book-service.php'=>'Book service','appointments.php'=>'Appointments','history.php'=>'Service history','profile.php'=>'My profile'] as $url=>$label): ?><a class="btn btn-outline-success" href="<?= e(BASE_URL.'/customer/'.$url) ?>"><?= e($label) ?></a><?php endforeach; ?></div>
<h2 class="h4">Recent appointments</h2><?php if($recent): ?><div class="table-responsive"><table class="table"><thead><tr><th>Vehicle</th><th>Service</th><th>Date</th><th>Status</th></tr></thead><tbody><?php foreach($recent as $r): ?><tr><td><?= e($r['brand'].' '.$r['model']) ?></td><td><?= e($r['service_name']) ?></td><td><?= e(formatDate($r['appointment_date'])) ?></td><td><span class="badge <?= e(statusBadgeClass($r['status'])) ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="alert alert-info">No appointments yet.</div><?php endif; ?>
<?php require __DIR__.'/../../includes/footer.php'; ?>
