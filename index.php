<?php $title='Home'; require 'includes/header.php';
$specs=$db->query("SELECT * FROM specialties")->fetchAll();
$docs=$db->query("SELECT d.id,u.name,s.name sname,d.fee FROM doctors d JOIN users u ON u.id=d.user_id JOIN specialties s ON s.id=d.specialty_id LIMIT 4")->fetchAll(); ?>
<section class="hero mb-5"><h1 class="fw-bold">Book your doctor in under a minute</h1>
<p class="lead col-lg-6 px-0">Browse specialists, pick a time and manage every appointment from one place.</p>
<a href="doctors.php" class="btn btn-light btn-lg me-2">Find a doctor</a>
<a href="<?= user()?'book.php':'register.php' ?>" class="btn btn-outline-light btn-lg">Book appointment</a></section>
<h3 class="mb-3">Medical specialties</h3>
<div class="row g-3 mb-5"><?php foreach($specs as $s): ?>
<div class="col-6 col-md-4"><a class="text-decoration-none text-dark" href="doctors.php?specialty=<?= $s['id'] ?>"><div class="card p-3 h-100">
<div class="spec-icon mb-2"><i class="bi <?= e($s['icon']) ?>"></i></div><h6 class="mb-1"><?= e($s['name']) ?></h6>
<small class="text-muted"><?= e($s['description']) ?></small></div></a></div><?php endforeach; ?></div>
<h3 class="mb-3">Our doctors</h3><div class="row g-3">
<?php foreach($docs as $d): ?><div class="col-12 col-md-6 col-lg-3"><div class="card p-3 text-center h-100">
<div class="avatar mx-auto mb-2"><?= e(substr($d['name'],4,1)) ?></div><h6><?= e($d['name']) ?></h6>
<small class="text-muted"><?= e($d['sname']) ?></small>
<a class="btn btn-primary btn-sm mt-3" href="book.php?doctor=<?= $d['id'] ?>">Book now</a></div></div><?php endforeach; ?></div>
<?php require 'includes/footer.php'; ?>
