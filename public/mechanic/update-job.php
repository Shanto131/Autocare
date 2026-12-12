<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('mechanic');
$mechanicId = (int) currentUser()['user_id'];
$appointmentId=validPositiveId($_GET['id']??$_POST['appointment_id']??null);
if(!$appointmentId){http_response_code(400);exit('Invalid appointment ID.');}
$pdo=getPDO();
$loadJob=function()use($pdo,$appointmentId,$mechanicId){
 $q=$pdo->prepare('SELECT a.appointment_id,a.vehicle_id,a.service_id,a.mechanic_id,a.appointment_date,a.notes,a.status,v.brand,v.model,v.registration_number,v.production_year,u.full_name AS customer_name,u.email AS customer_email,s.service_name,s.price AS service_price,s.description AS service_description,sr.repair_description,sr.labour_cost,sr.final_cost,sr.completed_at FROM appointments a INNER JOIN vehicles v ON v.vehicle_id=a.vehicle_id INNER JOIN users u ON u.user_id=v.owner_id INNER JOIN services s ON s.service_id=a.service_id LEFT JOIN service_records sr ON sr.appointment_id=a.appointment_id WHERE a.appointment_id=:appointment AND a.mechanic_id=:mechanic LIMIT 1');
 $q->execute(['appointment'=>$appointmentId,'mechanic'=>$mechanicId]);return $q->fetch();
};
$job=$loadJob();if(!$job){http_response_code(404);exit('Job not found or it is not assigned to your account.');}
$errors=[];$repairDescription=(string)($job['repair_description']??'');$labourCost=(string)($job['labour_cost']??'0.00');$selectedStatus=$job['status'];
$allowedNext=['Pending'=>'Approved','Approved'=>'In Progress','In Progress'=>'Completed'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verifyCsrfToken();$requestedStatus=postString('status',20);$repairDescription=postString('repair_description',10000);$labourCost=postString('labour_cost',20);$selectedStatus=$requestedStatus;
 if(!isset($allowedNext[$job['status']])||$requestedStatus!==$allowedNext[$job['status']])$errors[]='Invalid status transition. Jobs must move from Pending to Approved, then In Progress, then Completed.';
 if($requestedStatus==='Completed'&&$repairDescription==='')$errors[]='Enter a repair description before completing the job.';
 if($repairDescription!==''&&mb_strlen($repairDescription,'UTF-8')>10000)$errors[]='Repair description is too long.';
 if($labourCost===''||!preg_match('/^\d{1,8}(\.\d{1,2})?$/',$labourCost)||(float)$labourCost<0)$errors[]='Labour cost must be a non-negative amount with up to 2 decimal places.';
 if(!$errors){
  try{
   $pdo->beginTransaction();
   $lock=$pdo->prepare('SELECT appointment_id,status,mechanic_id FROM appointments WHERE appointment_id=:appointment AND mechanic_id=:mechanic FOR UPDATE');
   $lock->execute(['appointment'=>$appointmentId,'mechanic'=>$mechanicId]);$locked=$lock->fetch();
   if(!$locked){throw new RuntimeException('This job is no longer assigned to your account.');}
   if($locked['status']!==$job['status']){throw new RuntimeException('The job status changed. Reload the page and try again.');}
   if($requestedStatus==='Completed'){
    $servicePrice=(float)$job['service_price'];$labour=(float)$labourCost;$final=round($servicePrice+$labour,2);
    if($final>99999999.99)throw new RuntimeException('The calculated final cost exceeds the supported amount.');
    $exists=$pdo->prepare('SELECT record_id FROM service_records WHERE appointment_id=:appointment FOR UPDATE');$exists->execute(['appointment'=>$appointmentId]);$record=$exists->fetch();
    if($record){$save=$pdo->prepare('UPDATE service_records SET repair_description=:description,labour_cost=:labour,final_cost=:final,completed_at=NOW() WHERE appointment_id=:appointment');}
    else{$save=$pdo->prepare('INSERT INTO service_records(appointment_id,repair_description,labour_cost,final_cost,completed_at) VALUES(:appointment,:description,:labour,:final,NOW())');}
    $save->execute(['appointment'=>$appointmentId,'description'=>$repairDescription,'labour'=>number_format($labour,2,'.',''),'final'=>number_format($final,2,'.','')]);
   }
   $update=$pdo->prepare('UPDATE appointments SET status=:status WHERE appointment_id=:appointment AND mechanic_id=:mechanic');
   $update->execute(['status'=>$requestedStatus,'appointment'=>$appointmentId,'mechanic'=>$mechanicId]);
   if($update->rowCount()!==1)throw new RuntimeException('The job could not be updated.');
   $pdo->commit();setFlash('success',$requestedStatus==='Completed'?'Job completed and service record saved.':'Job status updated to '.$requestedStatus.'.');redirect(BASE_URL.'/mechanic/update-job.php?id='.$appointmentId);
  }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();error_log('AUTOCARE mechanic update job: '.$ex->getMessage());$errors[]=$ex instanceof RuntimeException?$ex->getMessage():'The job could not be saved. Please try again.';$job=$loadJob();if(!$job){http_response_code(404);exit('Job not found or it is not assigned to your account.');}}
 }
}
$nextStatus=$allowedNext[$job['status']]??null;$pageTitle='Update job';require __DIR__.'/../../includes/header.php';?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><div><p class="section-eyebrow mb-1">JOB #<?= e((string)$job['appointment_id']) ?></p><h1 class="section-title mb-0">Job details and repair</h1></div><a class="btn btn-outline-secondary" href="<?= e(BASE_URL) ?>/mechanic/assigned-jobs.php">Back to assigned jobs</a></div>
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="row g-4"><div class="col-lg-5"><section class="card h-100"><div class="card-body p-4"><h2 class="h5 mb-3">Customer and vehicle</h2><dl class="row mb-0"><dt class="col-5">Customer</dt><dd class="col-7"><?= e($job['customer_name']) ?></dd><dt class="col-5">Email</dt><dd class="col-7"><a href="mailto:<?= e($job['customer_email']) ?>"><?= e($job['customer_email']) ?></a></dd><dt class="col-5">Vehicle</dt><dd class="col-7"><?= e($job['brand'].' '.$job['model']) ?></dd><dt class="col-5">Registration</dt><dd class="col-7"><?= e($job['registration_number']) ?></dd><dt class="col-5">Year</dt><dd class="col-7"><?= e((string)$job['production_year']) ?></dd><dt class="col-5">Appointment</dt><dd class="col-7"><?= e(formatDate($job['appointment_date'])) ?></dd><dt class="col-5">Service</dt><dd class="col-7"><?= e($job['service_name']) ?></dd><dt class="col-5">Service price</dt><dd class="col-7 fw-semibold"><?= e(formatCurrency($job['service_price'])) ?></dd><dt class="col-5">Current status</dt><dd class="col-7"><span class="badge <?= e(statusBadgeClass($job['status'])) ?>"><?= e($job['status']) ?></span></dd></dl><?php if($job['notes']): ?><hr><h3 class="h6">Customer notes</h3><p class="mb-0"><?= nl2br(e($job['notes'])) ?></p><?php endif; ?></div></section></div>
<div class="col-lg-7"><section class="card"><div class="card-body p-4"><h2 class="h5 mb-3">Update repair</h2>
<?php if($job['status']==='Cancelled'): ?><div class="alert alert-secondary mb-0">This appointment has been cancelled and cannot be updated.</div>
<?php elseif($job['status']==='Completed'): ?><div class="alert alert-success">This job is completed. Its service record is shown below.</div><p><strong>Repair description:</strong><br><?= nl2br(e($job['repair_description'])) ?></p><p><strong>Labour cost:</strong> <?= e(formatCurrency($job['labour_cost'])) ?></p><p><strong>Final cost:</strong> <?= e(formatCurrency($job['final_cost'])) ?></p><p class="small text-secondary">Completed: <?= e(formatDate($job['completed_at'])) ?></p>
<?php elseif($nextStatus!==null): ?><p class="text-secondary">Next permitted status: <strong><?= e($nextStatus) ?></strong>. Complete the repair details before moving the job to Completed.</p><form method="post"><?= csrfField() ?><input type="hidden" name="appointment_id" value="<?= e((string)$appointmentId) ?>"><input type="hidden" name="status" value="<?= e($nextStatus) ?>">
<div class="mb-3"><label class="form-label" for="repair_description">Repair description</label><textarea class="form-control" id="repair_description" name="repair_description" rows="5" maxlength="10000" placeholder="Describe inspection, work performed and parts used..."><?= e($repairDescription) ?></textarea><div class="form-text">Required when completing the job.</div></div>
<div class="mb-3"><label class="form-label" for="labour_cost">Labour cost (€)</label><input class="form-control" id="labour_cost" name="labour_cost" type="number" min="0" max="99999999.99" step="0.01" required value="<?= e($labourCost) ?>"></div>
<div class="alert alert-light border"><div class="d-flex justify-content-between"><span>Service price</span><strong><?= e(formatCurrency($job['service_price'])) ?></strong></div><div class="d-flex justify-content-between"><span>Labour cost</span><strong id="labour-preview"><?= e(formatCurrency($labourCost)) ?></strong></div><hr><div class="d-flex justify-content-between"><strong>Final cost when completed</strong><strong><?= e(formatCurrency((float)$job['service_price']+(is_numeric($labourCost)?(float)$labourCost:0))) ?></strong></div><small class="text-secondary">The server recalculates and stores this amount when the job is completed.</small></div>
<button class="btn btn-autocare" type="submit">Move to <?= e($nextStatus) ?></button></form>
<?php else: ?><div class="alert alert-secondary">This job cannot be updated from its current status.</div><?php endif; ?>
</div></section></div></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
