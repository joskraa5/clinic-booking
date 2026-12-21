<?php require 'includes/init.php'; need('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
  if($_POST['do']==='add'){
    if(strlen($_POST['password'])<8){ flash('Password must be 8+ characters.','danger'); }
    else try { $db->beginTransaction();
      $db->prepare("INSERT INTO users (name,email,password,role,phone) VALUES (?,?,?,'doctor',?)")->execute([trim($_POST['name']),trim($_POST['email']),password_hash($_POST['password'],PASSWORD_DEFAULT),trim($_POST['phone'])]);
      $db->prepare("INSERT INTO doctors (user_id,specialty_id,bio,fee) VALUES (?,?,?,?)")->execute([$db->lastInsertId(),(int)$_POST['specialty'],trim($_POST['bio']),(float)$_POST['fee']]);
      $db->commit(); flash('Doctor added.');
    } catch(PDOException $x){ $db->rollBack(); flash('Email already in use.','danger'); }
  } elseif($_POST['do']==='delete'){
    $db->prepare("DELETE FROM users WHERE id=(SELECT user_id FROM doctors WHERE id=?)")->execute([(int)$_POST['id']]); flash('Doctor removed.');
  }
  header('Location: admin.php'); exit;
}
$title='Manage doctors'; require 'includes/header.php';
$docs=$db->query("SELECT d.id,u.name,u.email,s.name sname,d.fee FROM doctors d JOIN users u ON u.id=d.user_id JOIN specialties s ON s.id=d.specialty_id")->fetchAll();
$specs=$db->query("SELECT * FROM specialties")->fetchAll(); ?>
<h2 class="mb-3">Manage doctors</h2><div class="row g-3"><div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Name</th><th>Email</th><th>Specialty</th><th>Fee</th><th></th></tr></thead><tbody>
<?php foreach($docs as $d): ?><tr><td><?= e($d['name']) ?></td><td><?= e($d['email']) ?></td><td><?= e($d['sname']) ?></td><td>$<?= $d['fee'] ?></td><td>
<form method="post" onsubmit="return confirm('Remove this doctor and their appointments?')"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $d['id'] ?>"><button class="btn btn-sm btn-outline-danger">Remove</button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<div class="col-lg-4"><div class="card p-3"><h5>Add doctor</h5><form method="post"><?= csrf() ?><input type="hidden" name="do" value="add">
<input name="name" class="form-control mb-2" placeholder="Dr. Full name" required><input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input name="phone" class="form-control mb-2" placeholder="Phone"><input type="password" name="password" class="form-control mb-2" placeholder="Temporary password" required>
<select name="specialty" class="form-select mb-2"><?php foreach($specs as $s) echo '<option value="'.$s['id'].'">'.e($s['name']).'</option>'; ?></select>
<input type="number" step="0.01" name="fee" class="form-control mb-2" placeholder="Fee" required><textarea name="bio" class="form-control mb-2" placeholder="Short bio"></textarea>
<button class="btn btn-primary w-100">Add doctor</button></form></div></div></div><?php require 'includes/footer.php'; ?>
