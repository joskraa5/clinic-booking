<?php $title='Doctors'; require 'includes/header.php';
$sp=(int)($_GET['specialty'] ?? 0);
$st=$db->prepare("SELECT d.id,u.name,d.bio,d.fee,s.name sname FROM doctors d JOIN users u ON u.id=d.user_id JOIN specialties s ON s.id=d.specialty_id WHERE (?=0 OR s.id=?) ORDER BY u.name");
$st->execute([$sp,$sp]); $docs=$st->fetchAll(); $specs=$db->query("SELECT * FROM specialties")->fetchAll(); ?>
<h2 class="mb-3">Find a doctor</h2>
<div class="mb-4 d-flex flex-wrap gap-2"><a class="btn btn-sm <?= $sp?'btn-outline-primary':'btn-primary' ?>" href="doctors.php">All</a>
<?php foreach($specs as $s): ?><a class="btn btn-sm <?= $sp==$s['id']?'btn-primary':'btn-outline-primary' ?>" href="?specialty=<?= $s['id'] ?>"><?= e($s['name']) ?></a><?php endforeach; ?></div>
<div class="row g-3"><?php foreach($docs as $d): ?><div class="col-md-6"><div class="card p-3 h-100"><div class="d-flex gap-3">
<div class="avatar flex-shrink-0"><?= e(substr($d['name'],4,1)) ?></div><div><h5 class="mb-0"><?= e($d['name']) ?></h5>
<span class="badge bg-light text-primary border"><?= e($d['sname']) ?></span><p class="small text-muted mt-2 mb-2"><?= e($d['bio']) ?></p>
<strong>$<?= number_format($d['fee'],2) ?></strong> <small class="text-muted">per visit</small></div></div>
<a class="btn btn-primary btn-sm mt-3 align-self-start" href="book.php?doctor=<?= $d['id'] ?>">Book appointment</a></div></div><?php endforeach;
if(!$docs) echo '<p class="text-muted">No doctors found for this specialty.</p>'; ?></div>
<?php require 'includes/footer.php'; ?>
