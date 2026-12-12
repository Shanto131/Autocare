<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('customer');
$customerId = (int) currentUser()['user_id'];

$pdo=getPDO();$q=$pdo->prepare("SELECT sr.record_id,sr.repair_description,sr.labour_cost,sr.final_cost,sr.completed_at,a.appointment_date,v.brand,v.model,v.registration_number,s.service_name FROM service_records sr JOIN appointments a ON a.appointment_id=sr.appointment_id JOIN vehicles v ON v.vehicle_id=a.vehicle_id JOIN services s ON s.service_id=a.service_id WHERE v.owner_id=? AND a.status='Completed' ORDER BY sr.completed_at DESC");$q->execute([$customerId]);$rows=$q->fetchAll();$total=array_sum(array_map(fn($r)=>(float)$r['final_cost'],$rows));
$pageTitle='Service history';require __DIR__.'/../../includes/header.php';?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4"><div><h1 class="section-title">Service history</h1><p class="text-secondary">Completed service records for your vehicles.</p></div><div><span class="small text-secondary">Total recorded final cost</span><div class="h3 fw-bold"><?= e(formatCurrency($total)) ?></div></div></div>
<?php if($rows): ?><div class="row g-3"><?php foreach($rows as $r): ?><div class="col-lg-6"><article class="card h-100"><div class="card-body p-4"><h2 class="h5"><?= e($r['service_name']) ?></h2><p class="text-secondary"><?= e($r['brand'].' '.$r['model'].' · '.$r['registration_number']) ?></p><p class="small">Completed: <?= e(formatDate($r['completed_at'])) ?></p><p><?= nl2br(e($r['repair_description'])) ?></p><hr><div class="d-flex justify-content-between"><span>Labour cost</span><strong><?= e(formatCurrency($r['labour_cost'])) ?></strong></div><div class="d-flex justify-content-between mt-2"><span>Final cost</span><strong class="text-success"><?= e(formatCurrency($r['final_cost'])) ?></strong></div></div></article></div><?php endforeach; ?></div><?php else: ?><div class="alert alert-info">No completed service records found for your vehicles.</div><?php endif; ?>
<?php require __DIR__.'/../../includes/footer.php'; ?>
