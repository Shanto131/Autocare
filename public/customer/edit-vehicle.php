<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('customer');
$customerId = (int) currentUser()['user_id'];

$id=validPositiveId($_GET['id']??$_POST['vehicle_id']??null);if(!$id){http_response_code(400);exit('Invalid vehicle ID.');}
$pdo=getPDO();$q=$pdo->prepare('SELECT * FROM vehicles WHERE vehicle_id=? AND owner_id=?');$q->execute([$id,$customerId]);$row=$q->fetch();if(!$row){http_response_code(404);exit('Vehicle not found.');}
$brand=$row['brand'];$model=$row['model'];$registration=$row['registration_number'];$year=(string)$row['production_year'];$errors=[];

if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrfToken();$brand=postString('brand',60);$model=postString('model',60);$registration=strtoupper(postString('registration_number',30));$year=postString('production_year',4);
if($brand==='')$errors[]='Brand is required.';if($model==='')$errors[]='Model is required.';if(!preg_match('/^[A-Z0-9 -]{2,30}$/',$registration))$errors[]='Enter a valid registration number.';if(!ctype_digit($year)||(int)$year<1886||(int)$year>(int)date('Y')+1)$errors[]='Enter a valid production year.';
if(!$errors){$sql='SELECT vehicle_id FROM vehicles WHERE registration_number=? AND vehicle_id<>?';$q=$pdo->prepare($sql);$params=[$registration,$id];$q->execute($params);if($q->fetch())$errors[]='Registration number already exists.';}
if(!$errors){$q=$pdo->prepare('UPDATE vehicles SET brand=?,model=?,registration_number=?,production_year=? WHERE vehicle_id=? AND owner_id=?');$q->execute([$brand,$model,$registration,(int)$year,$id,$customerId]);if($q->rowCount()===0){$check=$pdo->prepare('SELECT vehicle_id FROM vehicles WHERE vehicle_id=? AND owner_id=?');$check->execute([$id,$customerId]);if(!$check->fetch()) {http_response_code(404);exit('Vehicle not found.');}}setFlash('success','Vehicle updated.');redirect(BASE_URL.'/customer/vehicles.php');}}
$pageTitle='Edit vehicle';require __DIR__.'/../../includes/header.php';?>
<div class="row justify-content-center"><div class="col-lg-7"><h1 class="section-title mb-4"><?= e($pageTitle) ?></h1><div class="card"><div class="card-body p-4"><?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><?= csrfField() ?><input type="hidden" name="vehicle_id" value="<?= e((string)$id) ?>">
<div class="row g-3"><div class="col-md-6"><label class="form-label" for="brand">Brand</label><input class="form-control" id="brand" name="brand" maxlength="60" required value="<?= e($brand) ?>"></div><div class="col-md-6"><label class="form-label" for="model">Model</label><input class="form-control" id="model" name="model" maxlength="60" required value="<?= e($model) ?>"></div><div class="col-md-6"><label class="form-label" for="registration_number">Registration number</label><input class="form-control" id="registration_number" name="registration_number" maxlength="30" required value="<?= e($registration) ?>"></div><div class="col-md-6"><label class="form-label" for="production_year">Production year</label><input class="form-control" id="production_year" name="production_year" type="number" min="1886" max="<?= e((string)((int)date('Y')+1)) ?>" required value="<?= e($year) ?>"></div></div>
<div class="mt-4"><button class="btn btn-autocare">Update vehicle</button> <a class="btn btn-outline-secondary" href="<?= e(BASE_URL) ?>/customer/vehicles.php">Cancel</a></div></form></div></div></div></div><?php require __DIR__.'/../../includes/footer.php'; ?>