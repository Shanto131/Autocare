<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('customer');
$customerId = (int) currentUser()['user_id'];

$pdo=getPDO();$errors=[];$vehicleId='';$serviceId='';$date='';$notes='';
$q=$pdo->prepare('SELECT vehicle_id,brand,model,registration_number FROM vehicles WHERE owner_id=? ORDER BY brand,model');$q->execute([$customerId]);$vehicles=$q->fetchAll();
$services=$pdo->query('SELECT service_id,service_name,price FROM services ORDER BY service_name')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrfToken();$vehicleId=postString('vehicle_id',20);$serviceId=postString('service_id',20);$date=postString('appointment_date',16);$notes=postString('notes',2000);$vid=validPositiveId($vehicleId);$sid=validPositiveId($serviceId);
if(!$vid)$errors[]='Select a valid vehicle.';if(!$sid)$errors[]='Select a service.';if(!validDateTime($date))$errors[]='Select a valid date and time.';elseif(strtotime($date)<=time())$errors[]='Appointment must be in the future.';
if($vid){$q=$pdo->prepare('SELECT vehicle_id FROM vehicles WHERE vehicle_id=? AND owner_id=?');$q->execute([$vid,$customerId]);if(!$q->fetch())$errors[]='Selected vehicle is not owned by your account.';}
if($sid){$q=$pdo->prepare('SELECT service_id FROM services WHERE service_id=?');$q->execute([$sid]);if(!$q->fetch())$errors[]='Selected service is unavailable.';}
if(!$errors){$q=$pdo->prepare("INSERT INTO appointments(vehicle_id,service_id,appointment_date,notes,status) VALUES(?,?,?,?,'Pending')");$q->execute([$vid,$sid,str_replace('T',' ',$date).':00',$notes?:null]);setFlash('success','Appointment request submitted.');redirect(BASE_URL.'/customer/appointments.php');}}
$pageTitle='Book a service';require __DIR__.'/../../includes/header.php';?>
<div class="row justify-content-center"><div class="col-lg-8"><h1 class="section-title mb-4">Book a service</h1>
<?php if(!$vehicles): ?><div class="alert alert-warning">Add a vehicle before booking. <a href="<?= e(BASE_URL) ?>/customer/add-vehicle.php">Add vehicle</a></div><?php elseif(!$services): ?><div class="alert alert-info">No services are available.</div><?php else: ?>
<div class="card"><div class="card-body p-4"><?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><?= csrfField() ?><div class="mb-3"><label class="form-label" for="vehicle_id">Your vehicle</label><select class="form-select" id="vehicle_id" name="vehicle_id" required><option value="">Select vehicle</option><?php foreach($vehicles as $v): ?><option value="<?= e((string)$v['vehicle_id']) ?>" <?= $vehicleId===(string)$v['vehicle_id']?'selected':'' ?>><?= e($v['brand'].' '.$v['model'].' — '.$v['registration_number']) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label" for="service_id">Service</label><select class="form-select" id="service_id" name="service_id" required><option value="">Select service</option><?php foreach($services as $s): ?><option value="<?= e((string)$s['service_id']) ?>" <?= $serviceId===(string)$s['service_id']?'selected':'' ?>><?= e($s['service_name'].' — '.formatCurrency($s['price'])) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label" for="appointment_date">Preferred date and time</label><input class="form-control" id="appointment_date" name="appointment_date" type="datetime-local" required value="<?= e($date) ?>"></div>
<div class="mb-4"><label class="form-label" for="notes">Description / notes</label><textarea class="form-control" id="notes" name="notes" maxlength="2000" rows="4"><?= e($notes) ?></textarea></div><button class="btn btn-autocare">Submit appointment</button></form></div></div><?php endif; ?></div></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
