<?php
require 'config.php';
$sql='SELECT p.*,u.username AS trainer_name,(SELECT COUNT(*) FROM enrolments en WHERE en.program_id=p.program_id) AS members FROM programs p JOIN users u ON u.user_id=p.trainer_id ORDER BY p.created_at DESC';
$programs=$pdo->query($sql)->fetchAll();
$pageTitle='Programs'; require 'header.php';
?>
<div class="page-heading"><div><p class="eyebrow">FIND YOUR FIT</p><h1>Fitness programs</h1><p>Choose a program and take the next step.</p></div>
<input id="programSearch" class="search" type="search" placeholder="Search programs..."></div>
<?php if (!$programs): ?><div class="empty"><h3>No programs published yet</h3><p>Trainer accounts can add programs from the dashboard.</p></div><?php else: ?>
<div class="cards" id="programGrid">
<?php foreach($programs as $p): ?>
<article class="card program-card" data-search="<?= e(strtolower($p['title'].' '.$p['description'].' '.$p['trainer_name'])) ?>">
<span class="tag"><?= (int)$p['duration_weeks'] ?> weeks</span><h3><?= e($p['title']) ?></h3>
<p><?= e($p['description']) ?></p><div class="card-meta"><span>By <?= e($p['trainer_name']) ?></span><strong><?= number_format((float)$p['price'],2) ?> RWF</strong></div>
<p class="muted"><?= (int)$p['members'] ?> enrolled</p>
<?php if (logged_in() && $_SESSION['role']==='member'): ?>
<form method="post" action="enrol.php"><input type="hidden" name="program_id" value="<?= (int)$p['program_id'] ?>"><button class="btn" type="submit">Enrol now</button></form>
<?php elseif (!logged_in()): ?><a class="btn" href="login.php">Login to enrol</a><?php endif; ?>
</article>
<?php endforeach; ?></div><p id="noMatches" class="empty" hidden>No matching programs found.</p><?php endif; ?>
<?php require 'footer.php'; ?>
