<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
requireRole('customer');
$customerId = (int) currentUser()['user_id'];

$pdo=getPDO();$q=$pdo->prepare('SELECT full_name,email,created_at FROM users WHERE user_id=? AND role="customer"');$q->execute([$customerId]);$profile=$q->fetch();if(!$profile){http_response_code(404);exit('Profile not found.');}
$name=$profile['full_name'];$email=$profile['email'];$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verifyCsrfToken();$name=postString('full_name',100);$email=strtolower(postString('email',150));
if(mb_strlen($name,'UTF-8')<2)$errors[]='Name must contain at least 2 characters.';if(!validEmail($email))$errors[]='Enter a valid email address.';
if(!$errors){$q=$pdo->prepare('SELECT user_id FROM users WHERE email=? AND user_id<>?');$q->execute([$email,$customerId]);if($q->fetch())$errors[]='Email address is already in use.';}
if(!$errors){$q=$pdo->prepare('UPDATE users SET full_name=?,email=? WHERE user_id=? AND role="customer"');$q->execute([$name,$email,$customerId]);$_SESSION['user']['full_name']=$name;$_SESSION['user']['email']=$email;setFlash('success','Profile updated.');redirect(BASE_URL.'/customer/profile.php');}}
$pageTitle='My profile';require __DIR__.'/../../includes/header.php';?>
<div class="row justify-content-center"><div class="col-lg-7"><h1 class="section-title mb-4">My profile</h1><div class="card"><div class="card-body p-4">
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><?= csrfField() ?><div class="mb-3"><label class="form-label" for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" maxlength="100" required value="<?= e($name) ?>"></div><div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" maxlength="150" required value="<?= e($email) ?>"></div><p class="small text-secondary">Customer since <?= e(formatDate($profile['created_at'],'d M Y')) ?>.</p><button class="btn btn-autocare">Save changes</button></form></div></div></div></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
