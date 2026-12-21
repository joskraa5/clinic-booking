<?php require 'includes/init.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=trim($_POST['name']); $em=trim($_POST['email']); $ph=trim($_POST['phone']);
  if(!filter_var($em,FILTER_VALIDATE_EMAIL) || strlen($_POST['password'])<8 || $n==='') flash('Enter a name, a valid email and a password of 8+ characters.','danger');
  else {
    $x=$db->prepare("SELECT 1 FROM users WHERE email=?"); $x->execute([$em]);
    if($x->fetch()) flash('That email is already registered.','danger');
    else {
      $db->beginTransaction();
      $db->prepare("INSERT INTO users (name,email,password,role,phone) VALUES (?,?,?,'patient',?)")->execute([$n,$em,password_hash($_POST['password'],PASSWORD_DEFAULT),$ph]);
      $uid=$db->lastInsertId();
      $db->prepare("INSERT INTO patients (user_id,full_name,phone,dob,gender) VALUES (?,?,?,?,?)")->execute([$uid,$n,$ph,$_POST['dob']?:null,$_POST['gender']]);
      $db->commit(); flash('Account created. You can log in now.'); header('Location: login.php'); exit;
    }
  }
}
$title='Register'; require 'includes/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card p-4"><h3 class="mb-3">Create patient account</h3>
<form method="post" class="row g-3"><?= csrf() ?>
<div class="col-12"><label class="form-label">Full name</label><input name="name" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Date of birth</label><input type="date" name="dob" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Gender</label><select name="gender" class="form-select"><option>Female</option><option>Male</option><option>Other</option></select></div>
<div class="col-12"><label class="form-label">Password (min. 8 characters)</label><input type="password" name="password" minlength="8" class="form-control" required></div>
<div class="col-12"><button class="btn btn-primary w-100">Create account</button></div></form></div></div></div>
<?php require 'includes/footer.php'; ?>
