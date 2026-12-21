<?php require 'includes/init.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $st=$db->prepare("SELECT * FROM users WHERE email=?"); $st->execute([trim($_POST['email'])]); $u=$st->fetch();
  if($u && password_verify($_POST['password'],$u['password'])){
    session_regenerate_id(true);
    $p=$db->prepare("SELECT id FROM patients WHERE user_id=?"); $p->execute([$u['id']]);
    $d=$db->prepare("SELECT id FROM doctors WHERE user_id=?"); $d->execute([$u['id']]);
    $_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role'],'pid'=>$p->fetchColumn(),'did'=>$d->fetchColumn()];
    header('Location: dashboard.php'); exit;
  }
  flash('Wrong email or password.','danger');
}
$title='Log in'; require 'includes/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4"><h3 class="mb-3">Log in</h3>
<form method="post"><?= csrf() ?><label class="form-label">Email</label><input type="email" name="email" class="form-control mb-3" required>
<label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" required>
<button class="btn btn-primary w-100">Log in</button></form>
<p class="small mt-3 mb-0">No account? <a href="register.php">Register as a patient</a></p>
<hr><p class="small text-muted mb-0">Demo (password <code>password123</code>): admin@clinic.com, amira@clinic.com (doctor), reception@clinic.com, mona@mail.com (patient)</p>
</div></div></div><?php require 'includes/footer.php'; ?>
