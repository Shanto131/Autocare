<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('admin');
$adminId=(int)currentUser()['user_id'];
$pdo=getPDO();

$errors=[];$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrfToken();if(($_POST['action']??'')!=='create_mechanic'){$errors[]='Invalid action.';}else{
$name=postString('full_name',100);$email=strtolower(postString('email',150));$password=$_POST['password']??'';
if(mb_strlen($name,'UTF-8')<2)$errors[]='Name must contain at least 2 characters.';
if(!validEmail($email))$errors[]='Enter a valid email address.';
if(!is_string($password)||strlen($password)<10||strlen($password)>72)$errors[]='Password must be 10–72 characters.';
if(!$errors){$q=$pdo->prepare('SELECT user_id FROM users WHERE email=?');$q->execute([$email]);if($q->fetch())$errors[]='Email address already exists.';}
if(!$errors){try{$q=$pdo->prepare("INSERT INTO users(full_name,email,password,role) VALUES(?,?,?,'mechanic')");$q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);setFlash('success','Mechanic account created.');redirect(BASE_URL.'/admin/users.php');}catch(PDOException $ex){error_log('AUTOCARE admin create mechanic: '.$ex->getMessage());$errors[]='Could not create mechanic account.';}}
}}
$search=trim((string)($_GET['q']??''));$role=(string)($_GET['role']??'');$allowedRoles=['customer','mechanic','admin'];if(!in_array($role,$allowedRoles,true))$role='';
$sql='SELECT user_id,full_name,email,role,created_at FROM users WHERE 1=1';$params=[];
if($search!==''){$sql.=' AND (full_name LIKE ? OR email LIKE ?)';$params[]='%'.$search.'%';$params[]='%'.$search.'%';}
if($role!==''){$sql.=' AND role=?';$params[]=$role;}
$sql.=' ORDER BY created_at DESC LIMIT 300';$q=$pdo->prepare($sql);$q->execute($params);$users=$q->fetchAll();
$pageTitle='Manage users';require __DIR__.'/../../includes/header.php';?>
<div class="mb-4"><h1 class="section-title">User management</h1><p class="text-secondary">View accounts and create mechanic accounts.</p></div>
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="row g-4"><div class="col-lg-5"><section class="card"><div class="card-body p-4"><h2 class="h5">Create mechanic account</h2><form method="post"><?= csrfField() ?><input type="hidden" name="action" value="create_mechanic"><div class="mb-3"><label class="form-label" for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" maxlength="100" required></div><div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" maxlength="150" required></div><div class="mb-3"><label class="form-label" for="password">Temporary password</label><input class="form-control" id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required><div class="form-text">At least 10 characters. Share it securely with the mechanic.</div></div><button class="btn btn-autocare">Create mechanic</button></form></div></section></div>
<div class="col-lg-7"><section class="card"><div class="card-body p-4"><h2 class="h5">Search and filter users</h2><form method="get" class="row g-2 mb-3"><div class="col-md-7"><label class="visually-hidden" for="q">Name or email</label><input class="form-control" id="q" name="q" placeholder="Name or email" value="<?= e($search) ?>"></div><div class="col-md-3"><label class="visually-hidden" for="role">Role</label><select class="form-select" id="role" name="role"><option value="">All roles</option><?php foreach($allowedRoles as $r): ?><option value="<?= e($r) ?>" <?= $role===$r?'selected':'' ?>><?= e(ucfirst($r)) ?></option><?php endforeach; ?></select></div><div class="col-md-2 d-grid"><button class="btn btn-outline-success">Filter</button></div></form><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead><tbody><?php foreach($users as $u): ?><tr><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e(ucfirst($u['role'])) ?></td><td><?= e(formatDate($u['created_at'],'d M Y')) ?></td></tr><?php endforeach; ?></tbody></table></div><?php if(!$users): ?><p class="text-secondary mb-0">No matching users.</p><?php endif; ?></div></section></div></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
