<?php require 'includes/init.php'; need('patient','receptionist','admin'); $u=user();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $pid = $u['role']==='patient' ? $u['pid'] : (int)$_POST['patient_id'];
  $date=$_POST['date']; $time=$_POST['time'];
  if($date < date('Y-m-d')) flash('Choose today or a future date.','danger');
  else try {
    $db->prepare("INSERT INTO appointments (patient_id,doctor_id,appt_date,appt_time,reason) VALUES (?,?,?,?,?)")
       ->execute([$pid,(int)$_POST['doctor_id'],$date,$time,trim($_POST['reason'])]);
    flash('Appointment booked. It is pending confirmation.'); header('Location: appointments.php'); exit;
  } catch(PDOException $x){ flash('That time slot is already taken. Pick another.','danger'); }
}
$title='Book appointment'; require 'includes/header.php';
$docs=$db->query("SELECT d.id,u.name,s.name sname FROM doctors d JOIN users u ON u.id=d.user_id JOIN specialties s ON s.id=d.specialty_id ORDER BY u.name")->fetchAll();
$pats=$db->query("SELECT id,full_name FROM patients ORDER BY full_name")->fetchAll();
$sel=(int)($_GET['doctor'] ?? 0); ?>
<div class="row justify-content-center"><div class="col-lg-6"><div class="card p-4"><h3 class="mb-3">Book an appointment</h3>
<form method="post" class="row g-3"><?= csrf() ?>
<?php if($u['role']!=='patient'): ?><div class="col-12"><label class="form-label">Patient</label><select name="patient_id" class="form-select" required>
<?php foreach($pats as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['full_name']) ?></option><?php endforeach; ?></select></div><?php endif; ?>
<div class="col-12"><label class="form-label">Doctor</label><select name="doctor_id" class="form-select" required>
<?php foreach($docs as $d): ?><option value="<?= $d['id'] ?>" <?= $sel==$d['id']?'selected':'' ?>><?= e($d['name']) ?> &ndash; <?= e($d['sname']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Date</label><input type="date" name="date" min="<?= date('Y-m-d') ?>" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Time</label><select name="time" class="form-select">
<?php for($t=9*60;$t<=16*60+30;$t+=30){ $h=sprintf('%02d:%02d',intdiv($t,60),$t%60); echo "<option>$h</option>"; } ?></select></div>
<div class="col-12"><label class="form-label">Reason for visit</label><input name="reason" maxlength="255" class="form-control" required></div>
<div class="col-12"><button class="btn btn-primary w-100">Confirm booking</button></div></form></div></div></div>
<?php require 'includes/footer.php'; ?>
