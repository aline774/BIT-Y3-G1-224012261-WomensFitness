<?php
require 'config.php'; require_login('member');
if (is_admin()) { header('Location: admin_dashboard.php'); exit; }
if (current_role() === 'trainer') { header('Location: trainer_dashboard.php'); exit; }
$pageTitle = 'Member Dashboard'; require 'header.php';
$s = $pdo->prepare('SELECT e.*,p.title,p.duration_weeks,
  (SELECT COUNT(*) FROM workouts w WHERE w.program_id=e.program_id) AS total_workouts,
  (SELECT COUNT(*) FROM workout_logs l JOIN workouts w ON w.workout_id=l.workout_id WHERE w.program_id=e.program_id AND l.user_id=e.user_id) AS done_workouts
  FROM enrolments e JOIN programs p ON p.program_id=e.program_id WHERE e.user_id=? ORDER BY e.enrolled_at DESC');
$s->execute([$_SESSION['user_id']]); $enrolments = $s->fetchAll();
$status = fn($pct) => $pct >= 100 ? 'completed' : ($pct > 0 ? 'in-progress' : 'not-started');
$cnt = ['all' => count($enrolments), 'in-progress' => 0, 'completed' => 0, 'not-started' => 0];
$done = 0; $sum = 0;
foreach ($enrolments as $en) { $cnt[$status((int)$en['progress_pct'])]++; $done += (int)$en['done_workouts']; $sum += (int)$en['progress_pct']; }
$avg = $enrolments ? (int)round($sum / count($enrolments)) : 0;
?>
<p class="eyebrow">YOUR FITNESS SPACE</p>
<h1><span data-greeting>Hello</span>, <?= e($_SESSION['username']) ?> 👋</h1>
<div class="page-heading"><p>Keep moving. Every completed workout is progress.</p><a class="btn" href="programs.php">Explore programs</a></div>

<div class="stats-grid">
  <article class="stat-card"><span>Programs enrolled</span><strong data-count="<?= count($enrolments) ?>"><?= count($enrolments) ?></strong></article>
  <article class="stat-card"><span>Workouts completed</span><strong data-count="<?= $done ?>"><?= $done ?></strong></article>
  <article class="stat-card"><span>Average progress</span><strong data-count="<?= $avg ?>" data-suffix="%"><?= $avg ?>%</strong></article>
  <article class="stat-card"><span>Programs finished</span><strong data-count="<?= $cnt['completed'] ?>"><?= $cnt['completed'] ?></strong></article>
</div>

<?php if ($enrolments): ?>
<div data-list>
  <div class="admin-tools">
    <input type="search" class="search" data-list-search placeholder="Search my programs…" aria-label="Search my programs">
    <div class="chips" role="group" aria-label="Filter by status">
      <?php foreach (['all' => 'All', 'in-progress' => 'In progress', 'not-started' => 'Not started', 'completed' => 'Completed'] as $k => $label): ?>
        <button type="button" class="chip<?= $k === 'all' ? ' active' : '' ?>" data-filter-key="status" data-filter-value="<?= $k ?>"><?= $label ?> <small><?= $cnt[$k] ?></small></button>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="cards">
  <?php foreach ($enrolments as $en): $pct = (int)$en['progress_pct']; $stt = $status($pct); ?>
    <article class="card" data-item data-status="<?= $stt ?>">
      <span class="tag"><?= (int)$en['duration_weeks'] ?> weeks</span>
      <h3><?= e($en['title']) ?></h3>
      <div class="progress"><div data-bar style="width:<?= $pct ?>%"></div></div>
      <p><?= $pct ?>% complete · <?= (int)$en['done_workouts'] ?> of <?= (int)$en['total_workouts'] ?> workouts</p>
      <a class="btn" href="my_workouts.php?program_id=<?= (int)$en['program_id'] ?>"><?= $stt === 'completed' ? 'Review workouts' : ($stt === 'not-started' ? 'Start now' : 'Continue') ?></a>
    </article>
  <?php endforeach; ?>
  </div>
  <p class="empty" data-list-empty hidden>No programs match your search or filter.</p>
</div>
<?php else: ?>
<div class="empty"><p>You have not enrolled in a program yet.</p><a href="programs.php" class="btn">Browse programs</a></div>
<?php endif; ?>
<?php require 'footer.php'; ?>
