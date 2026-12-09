<?php
require 'config.php'; require_role('trainer');
$pageTitle = 'Trainer Dashboard'; require 'header.php';
$s = $pdo->prepare('SELECT p.*, (SELECT COUNT(*) FROM enrolments e WHERE e.program_id=p.program_id) members, (SELECT COUNT(*) FROM workouts w WHERE w.program_id=p.program_id) workout_count FROM programs p WHERE trainer_id=? ORDER BY created_at DESC');
$s->execute([$_SESSION['user_id']]); $programs = $s->fetchAll();
$m = $pdo->prepare('SELECT u.username,p.title,e.progress_pct,e.enrolled_at FROM enrolments e JOIN users u ON u.user_id=e.user_id JOIN programs p ON p.program_id=e.program_id WHERE p.trainer_id=? ORDER BY e.enrolled_at DESC');
$m->execute([$_SESSION['user_id']]); $members = $m->fetchAll();
$totalMembers = array_sum(array_column($programs, 'members'));
$avg = $members ? (int)round(array_sum(array_column($members, 'progress_pct')) / count($members)) : 0;
$status = fn($pct) => $pct >= 100 ? 'completed' : ($pct > 0 ? 'in-progress' : 'not-started');
$cnt = ['all' => count($members), 'in-progress' => 0, 'completed' => 0, 'not-started' => 0];
foreach ($members as $r) $cnt[$status((int)$r['progress_pct'])]++;
?>
<p class="eyebrow">TRAINER WORKSPACE</p><h1><span data-greeting>Welcome</span>, <?= e($_SESSION['username']) ?> 👋</h1>
<div class="page-heading"><p>Build programs, plan workouts and follow your members’ progress.</p><a class="btn" href="program_create.php">+ Create program</a></div>
<div class="stats-grid">
  <article class="stat-card"><span>My programs</span><strong data-count="<?= count($programs) ?>"><?= count($programs) ?></strong></article>
  <article class="stat-card"><span>Total enrolments</span><strong data-count="<?= $totalMembers ?>"><?= $totalMembers ?></strong></article>
  <article class="stat-card"><span>Workouts published</span><strong data-count="<?= array_sum(array_column($programs, 'workout_count')) ?>"><?= array_sum(array_column($programs, 'workout_count')) ?></strong></article>
  <article class="stat-card"><span>Avg. member progress</span><strong data-count="<?= $avg ?>" data-suffix="%"><?= $avg ?>%</strong></article>
</div>

<h2>My fitness programs</h2>
<?php if ($programs): ?>
<div data-list>
  <div class="admin-tools"><input type="search" class="search" data-list-search placeholder="Search my programs…" aria-label="Search my programs"></div>
  <div class="cards">
  <?php foreach ($programs as $p): ?>
    <article class="card" data-item><span class="tag"><?= (int)$p['duration_weeks'] ?> weeks</span><h3><?= e($p['title']) ?></h3><p><?= e($p['description']) ?></p>
    <div class="card-meta"><span><?= (int)$p['members'] ?> members</span><strong><?= (int)$p['workout_count'] ?> workouts</strong></div>
    <a class="btn" href="workouts.php?id=<?= (int)$p['program_id'] ?>">Manage workouts</a></article>
  <?php endforeach; ?>
  </div>
  <p class="empty" data-list-empty hidden>No programs match your search.</p>
</div>
<?php else: ?><div class="empty">You have not created a program yet. Start by creating your first program.</div><?php endif; ?>

<h2>Member progress</h2>
<?php if ($members): ?>
<div data-list data-page-size="10" data-export="member-progress">
  <div class="admin-tools">
    <input type="search" class="search" data-list-search placeholder="Search member or program…" aria-label="Search members">
    <div class="chips" role="group" aria-label="Filter by status">
      <?php foreach (['all' => 'All', 'in-progress' => 'In progress', 'not-started' => 'Not started', 'completed' => 'Completed'] as $k => $label): ?>
        <button type="button" class="chip<?= $k === 'all' ? ' active' : '' ?>" data-filter-key="status" data-filter-value="<?= $k ?>"><?= $label ?> <small><?= $cnt[$k] ?></small></button>
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-light" data-list-export>Export CSV ↓</button>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th data-sort="text">Member</th><th data-sort="text">Program</th><th data-sort="num">Progress</th><th data-sort="num">Enrolled</th></tr></thead>
    <tbody>
    <?php foreach ($members as $r): $pct = (int)$r['progress_pct']; ?>
      <tr data-item data-status="<?= $status($pct) ?>"><td><?= e($r['username']) ?></td><td><?= e($r['title']) ?></td>
      <td><div class="progress"><div data-bar style="width:<?= $pct ?>%"></div></div><?= $pct ?>%</td>
      <td data-v="<?= (int)strtotime($r['enrolled_at']) ?>"><?= e(date('d M Y', strtotime($r['enrolled_at']))) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <p class="empty" data-list-empty hidden>No members match your search or filter.</p>
  <p class="muted"><span data-list-count></span> <button type="button" class="link-btn" data-list-more>Show more</button></p>
</div>
<?php else: ?><p class="empty">Member enrolments will appear here.</p><?php endif; ?>
<?php require 'footer.php'; ?>
