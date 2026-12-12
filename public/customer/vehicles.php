<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('customer');
$customerId = (int) currentUser()['user_id'];

$pdo=getPDO();$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrfToken();$id=validPositiveId($_POST['vehicle_id']??null);if(!$id){$errors[]='Invalid vehicle.';}else{$q=$pdo->prepare('SELECT vehicle_id FROM vehicles WHERE vehicle_id=? AND owner_id=?');$q->execute([$id,$customerId]);if(!$q->fetch()){http_response_code(404);exit('Vehicle not found.');}
$q=$pdo->prepare('SELECT COUNT(*) FROM appointments WHERE vehicle_id=?');$q->execute([$id]);if((int)$q->fetchColumn()>0){$errors[]='This vehicle cannot be deleted because it has appointment or service history records.';}else{$q=$pdo->prepare('DELETE FROM vehicles WHERE vehicle_id=? AND owner_id=?');$q->execute([$id,$customerId]);setFlash('success','Vehicle deleted.');redirect(BASE_URL.'/customer/vehicles.php');}}}
$q=$pdo->prepare('SELECT vehicle_id,brand,model,registration_number,production_year FROM vehicles WHERE owner_id=? ORDER BY brand,model');$q->execute([$customerId]);$vehicles=$q->fetchAll();
$pageTitle='My vehicles';require __DIR__.'/../../includes/header.php';?>
<div class="d-flex justify-content-between flex-wrap gap-2 mb-4"><h1 class="section-title">My vehicles</h1><a class="btn btn-autocare" href="<?= e(BASE_URL) ?>/customer/add-vehicle.php">Add vehicle</a></div>
<?php if($errors): ?><div class="alert alert-danger"><?= e(implode(' ',$errors)) ?></div><?php endif; ?>
<?php if($vehicles): ?><div class="row g-3"><?php foreach($vehicles as $v): ?><div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body"><h2 class="h5"><?= e($v['brand'].' '.$v['model']) ?></h2><p><?= e($v['registration_number']) ?> · <?= e((string)$v['production_year']) ?></p><div class="d-flex gap-2"><a class="btn btn-outline-success btn-sm" href="<?= e(BASE_URL) ?>/customer/edit-vehicle.php?id=<?= e((string)$v['vehicle_id']) ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this vehicle?');"><?= csrfField() ?><input type="hidden" name="vehicle_id" value="<?= e((string)$v['vehicle_id']) ?>"><button class="btn btn-outline-danger btn-sm">Delete</button></form></div></div></div></div><?php endforeach; ?></div><?php else: ?><div class="alert alert-info">No vehicles added yet.</div><?php endif; ?>
<?php require __DIR__.'/../../includes/footer.php'; ?>
