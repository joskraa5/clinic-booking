<?php require 'includes/init.php'; need('admin','doctor','receptionist'); $u=user(); $r=$u['role'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if($_POST['do']==='add' && $r!=='doctor'){
    $db->prepare("INSERT INTO patients (full_name,phone,dob,gender,medical_history) VALUES (?,?,?,?,?)")
       ->execute([trim($_POST['name']),trim($_POST['phone']),$_POST['dob']?:null,$_POST['gender'],trim($_POST['history'])]);
    flash('Patient added.');
  } elseif($_POST['do']==='history' && $r==='doctor'){
    $db->prepare("UPDATE patients SET medical_history=? WHERE id=?")->execute([trim($_POST['history']),(int)$_POST['id']]);
    flash('Medical record updated.');
  } elseif($_POST['do']==='delete' && in_array($r,['admin','receptionist'])){
    $db->prepare("DELETE FROM patients WHERE id=?")->execute([(int)$_POST['id']]); flash('Patient removed.');
  }
  header('Location: patients.php'.(isset($_POST['back'])?'?id='.(int)$_POST['id']:'')); exit;
}
$title='Patients'; require 'includes/header.php'; $id=(int)($_GET['id'] ?? 0);
if($id): $st=$db->prepare("SELECT * FROM patients WHERE id=?"); $st->execute([$id]); $p=$st->fetch();
  if(!$p) exit('Patient not found'); ?>
<a href="patients.php" class="small">&larr; All patients</a>
<div class="card p-4 my-3"><h3><?= e($p['full_name']) ?></h3>
<p class="text-muted mb-2"><?= e($p['gender']) ?> &bull; Born <?= e($p['dob'] ?: 'n/a') ?> &bull; <?= e($p['phone']) ?></p>
<h6>Medical history</h6>
<?php if($r==='doctor'): ?><form method="post"><?= csrf() ?><input type="hidden" name="do" value="history"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="back" value="1">
<textarea name="history" rows="4" class="form-control mb-2"><?= e($p['medical_history']) ?></textarea><button class="btn btn-primary btn-sm">Save record</button></form>
<?php else: ?><p><?= nl2br(e($p['medical_history'] ?: 'No history recorded.')) ?></p><?php endif; ?></div>
<h5>Visit history</h5><div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Doctor</th><th>Reason</th><th>Status</th><th>Notes</th></tr></thead><tbody>
<?php foreach(appts('a.patient_id=?',[$id]) as $a): ?><tr><td><?= $a['appt_date'] ?></td><td><?= e($a['dname']) ?></td><td><?= e($a['reason']) ?></td><td><?= badge($a['status']) ?></td><td><?= e($a['notes']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php else:
$q='%'.trim($_GET['q'] ?? '').'%'; $st=$db->prepare("SELECT * FROM patients WHERE full_name LIKE ? OR phone LIKE ? ORDER BY full_name"); $st->execute([$q,$q]); $rows=$st->fetchAll(); ?>
<div class="d-flex flex-wrap justify-content-between mb-3 gap-2"><h2>Patients</h2>
<form class="d-flex gap-2"><input name="q" class="form-control" placeholder="Search name or phone" value="<?= e($_GET['q'] ?? '') ?>"><button class="btn btn-outline-primary">Search</button></form></div>
<div class="row g-3"><div class="<?= $r==='doctor'?'col-12':'col-lg-8' ?>"><div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Name</th><th>Phone</th><th>Gender</th><th></th></tr></thead><tbody>
<?php foreach($rows as $p): ?><tr><td><?= e($p['full_name']) ?></td><td><?= e($p['phone']) ?></td><td><?= e($p['gender']) ?></td><td class="text-end">
<a class="btn btn-sm btn-outline-primary" href="?id=<?= $p['id'] ?>">Record</a>
<?php if($r!=='doctor'): ?><form method="post" class="d-inline" onsubmit="return confirm('Delete this patient and their appointments?')"><?= csrf() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div></div></div>
<?php if($r!=='doctor'): ?><div class="col-lg-4"><div class="card p-3"><h5>Add walk-in patient</h5><form method="post"><?= csrf() ?><input type="hidden" name="do" value="add">
<input name="name" class="form-control mb-2" placeholder="Full name" required><input name="phone" class="form-control mb-2" placeholder="Phone">
<input type="date" name="dob" class="form-control mb-2"><select name="gender" class="form-select mb-2"><option>Female</option><option>Male</option><option>Other</option></select>
<textarea name="history" class="form-control mb-2" placeholder="Medical history"></textarea><button class="btn btn-primary w-100">Add patient</button></form></div></div><?php endif; ?></div>
<?php endif; require 'includes/footer.php'; ?>
