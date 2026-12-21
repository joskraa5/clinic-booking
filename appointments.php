<?php require 'includes/init.php'; need(); $u=user(); $r=$u['role'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  [$w,$p]=scope(); $new=$_POST['status'];
  $a=appts("$w AND a.id=?",array_merge($p,[(int)$_POST['id']]),1)[0] ?? null;
  $ok = $a && in_array($new,['Pending','Confirmed','Completed','Cancelled']) && (
     $r==='admin' || $r==='receptionist' ||
     ($r==='patient' && $new==='Cancelled' && in_array($a['status'],['Pending','Confirmed'])) ||
     ($r==='doctor' && in_array($new,['Confirmed','Completed','Cancelled'])));
  if($ok){ $db->prepare("UPDATE appointments SET status=?, notes=IF(?='',notes,?) WHERE id=?")
      ->execute([$new,trim($_POST['notes']??''),trim($_POST['notes']??''),$a['id']]); flash("Appointment marked $new."); }
  else flash('You cannot do that.','danger');
  header('Location: appointments.php'); exit;
}
$title='Appointments'; require 'includes/header.php';
[$w,$p]=scope(); $f=$_GET['status'] ?? ''; if($f){ $w.=' AND a.status=?'; $p[]=$f; }
$list=appts($w,$p); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3"><h2><?= $r==='doctor'?'My schedule':'Appointments' ?></h2>
<?php if($r!=='doctor'): ?><a href="book.php" class="btn btn-primary">New appointment</a><?php endif; ?></div>
<div class="mb-3 d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-primary" href="appointments.php">All</a>
<?php foreach(['Pending','Confirmed','Completed','Cancelled'] as $s): ?><a class="btn btn-sm btn-outline-primary" href="?status=<?= $s ?>"><?= $s ?></a><?php endforeach; ?></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($list as $a): ?><tr><td><?= $a['appt_date'] ?></td><td><?= substr($a['appt_time'],0,5) ?></td>
<td><?php if($r!=='patient'): ?><a href="patients.php?id=<?= $a['patient_id'] ?>"><?= e($a['pname']) ?></a><?php else: echo e($a['pname']); endif; ?></td>
<td><?= e($a['dname']) ?><br><small class="text-muted"><?= e($a['sname']) ?></small></td>
<td><?= e($a['reason']) ?><?php if($a['notes']): ?><br><small class="text-muted">Notes: <?= e($a['notes']) ?></small><?php endif; ?></td><td><?= badge($a['status']) ?></td>
<td><?php if($a['status']!=='Cancelled' && $a['status']!=='Completed' || $r==='admin' || $r==='receptionist'): ?>
<form method="post" class="d-flex flex-wrap gap-1"><?= csrf() ?><input type="hidden" name="id" value="<?= $a['id'] ?>">
<?php if($r==='doctor'): ?><input name="notes" class="form-control form-control-sm" placeholder="Visit notes" style="min-width:130px"><?php endif; ?>
<select name="status" class="form-select form-select-sm" style="width:auto">
<?php $opts = $r==='patient' ? ['Cancelled'] : ($r==='doctor' ? ['Confirmed','Completed','Cancelled'] : ['Pending','Confirmed','Completed','Cancelled']);
foreach($opts as $o) echo "<option ".($o===$a['status']?'selected':'').">$o</option>"; ?></select>
<button class="btn btn-sm btn-primary"><?= $r==='patient'?'Cancel appointment':'Update' ?></button></form><?php endif; ?></td></tr>
<?php endforeach; if(!$list) echo '<tr><td colspan="7" class="text-muted p-4">No appointments found.</td></tr>'; ?></tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
