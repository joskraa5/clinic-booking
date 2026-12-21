<?php $title='Dashboard'; require 'includes/header.php'; need();
$one=function($sql,$p=[]) use($db){ $s=$db->prepare($sql); $s->execute($p); return $s->fetchColumn(); };
[$w,$p]=scope(); $stats=[];
if($r==='admin'){
  $stats=['Patients'=>$one("SELECT COUNT(*) FROM patients"),'Doctors'=>$one("SELECT COUNT(*) FROM doctors"),
   'Specialties'=>$one("SELECT COUNT(*) FROM specialties"),'Appointments'=>$one("SELECT COUNT(*) FROM appointments")];
} else {
  $stats=['Today'=>$one("SELECT COUNT(*) FROM appointments a WHERE $w AND appt_date=CURDATE()",$p),
   'Pending'=>$one("SELECT COUNT(*) FROM appointments a WHERE $w AND status='Pending'",$p),
   'Upcoming confirmed'=>$one("SELECT COUNT(*) FROM appointments a WHERE $w AND status='Confirmed' AND appt_date>=CURDATE()",$p),
   'Completed'=>$one("SELECT COUNT(*) FROM appointments a WHERE $w AND status='Completed'",$p)];
}
$list=appts("$w AND a.appt_date>=CURDATE() AND a.status IN ('Pending','Confirmed')",$p,8); ?>
<h2 class="mb-1">Welcome, <?= e($u['name']) ?></h2><p class="text-muted"><?= ucfirst($r) ?> dashboard</p>
<div class="row g-3 mb-4"><?php foreach($stats as $k=>$v): ?><div class="col-6 col-lg-3"><div class="card stat p-3"><small class="text-muted"><?= e($k) ?></small><h2><?= $v ?></h2></div></div><?php endforeach; ?></div>
<?php if($r==='admin'): $bs=$db->query("SELECT status,COUNT(*) c FROM appointments GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR); $tot=max(1,array_sum($bs)); ?>
<div class="card p-3 mb-4"><h5>Appointments by status</h5><?php foreach(['Pending','Confirmed','Completed','Cancelled'] as $s): $c=$bs[$s]??0; ?>
<div class="d-flex align-items-center mb-2"><span class="me-2" style="width:100px"><?= badge($s) ?></span>
<div class="progress flex-grow-1"><div class="progress-bar" style="width:<?= round($c/$tot*100) ?>%"></div></div><span class="ms-2"><?= $c ?></span></div><?php endforeach; ?></div><?php endif; ?>
<div class="card p-3"><div class="d-flex justify-content-between"><h5>Upcoming appointments</h5><a href="appointments.php">View all</a></div>
<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr></thead><tbody>
<?php foreach($list as $a): ?><tr><td><?= $a['appt_date'] ?></td><td><?= substr($a['appt_time'],0,5) ?></td><td><?= e($a['pname']) ?></td><td><?= e($a['dname']) ?></td><td><?= badge($a['status']) ?></td></tr>
<?php endforeach; if(!$list) echo '<tr><td colspan="5" class="text-muted">Nothing scheduled.</td></tr>'; ?></tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
