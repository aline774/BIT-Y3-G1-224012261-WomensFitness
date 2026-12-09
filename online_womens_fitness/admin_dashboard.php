<?php
require 'config.php'; require_role('admin');
$pageTitle = 'Admin Dashboard'; require 'header.php';
$adm = $pdo->quote(ADMIN_EMAIL);
$stats = [
 'accounts'    => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
 'trainers'    => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='trainer'")->fetchColumn(),
 'members'     => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='member' AND email <> $adm")->fetchColumn(),
 'programs'    => (int)$pdo->query('SELECT COUNT(*) FROM programs')->fetchColumn(),
 'enrolments'  => (int)$pdo->query('SELECT COUNT(*) FROM enrolments')->fetchColumn(),
 'workouts'    => (int)$pdo->query('SELECT COUNT(*) FROM workouts')->fetchColumn(),
 'completions' => (int)$pdo->query('SELECT COUNT(*) FROM workout_logs')->fetchColumn(),
];
$reports = $pdo->query("
 SELECT p.program_id, p.title, p.duration_weeks, p.price, t.username AS trainer_name,
        COUNT(DISTINCT e.user_id) AS member_count, COUNT(DISTINCT w.workout_id) AS workout_count,
        COUNT(DISTINCT l.log_id) AS completion_count, COALESCE(ROUND(AVG(e.progress_pct),1),0) AS avg_progress
 FROM programs p JOIN users t ON t.user_id=p.trainer_id
 LEFT JOIN enrolments e ON e.program_id=p.program_id
 LEFT JOIN workouts w ON w.program_id=p.program_id
 LEFT JOIN workout_logs l ON l.workout_id=w.workout_id
 GROUP BY p.program_id,p.title,p.duration_weeks,p.price,t.username
 ORDER BY member_count DESC, p.title ASC")->fetchAll();
$us = $pdo->prepare('SELECT u.user_id,u.username,u.email,u.role,u.created_at,
 (SELECT COUNT(*) FROM programs p WHERE p.trainer_id=u.user_id) AS program_count,
 (SELECT COUNT(*) FROM enrolments e WHERE e.user_id=u.user_id) AS enrol_count,
 (SELECT COUNT(*) FROM workout_logs l WHERE l.user_id=u.user_id) AS log_count
 FROM users u WHERE u.email <> ? ORDER BY u.created_at DESC');
$us->execute([ADMIN_EMAIL]); $users = $us->fetchAll();
$cnt = ['all' => count($users), 'trainer' => 0, 'member' => 0];
foreach ($users as $u) { if (isset($cnt[$u['role']])) $cnt[$u['role']]++; }
?>
<section class="admin-hero">
 <div><p class="eyebrow">FITHER / ADMINISTRATION · <?= e(date('l, d F Y')) ?></p><h1><span data-greeting>Hello</span>, <?= e($_SESSION['username']) ?></h1>
 <p class="lead">A live overview of accounts, trainers, programs and member activity. Tap a figure to jump to its details.</p></div>
 <a class="btn" href="report_export.php">Download full report (CSV) ↓</a>
</section>

<div class="stats-grid admin-stats">
 <?php foreach ([
  'accounts' => ['Total accounts', 'accounts', 'all'], 'trainers' => ['Trainers', 'accounts', 'trainer'], 'members' => ['Members', 'accounts', 'member'],
  'programs' => ['Fitness programs', 'performance', ''], 'enrolments' => ['Enrolments', 'performance', ''],
  'workouts' => ['Workouts', 'performance', ''], 'completions' => ['Workout completions', 'performance', ''],
 ] as $key => [$label, $tab, $flt]): ?>
 <button type="button" class="stat-card stat-btn" data-goto="<?= $tab ?>" data-filter="<?= $flt ?>"><span><?= e($label) ?></span><strong data-count="<?= $stats[$key] ?>"><?= $stats[$key] ?></strong></button>
 <?php endforeach; ?>
</div>

<div class="tabs" role="tablist">
 <button type="button" role="tab" data-tab="performance" aria-selected="true">Program performance</button>
 <button type="button" role="tab" data-tab="accounts" aria-selected="false">Accounts <small><?= count($users) ?></small></button>
</div>

<section class="tab-panel" id="panel-performance" role="tabpanel">
 <div data-list data-page-size="10" data-export="program-performance">
  <div class="admin-tools">
   <input type="search" class="search" data-list-search placeholder="Search program or trainer…" aria-label="Search programs">
   <button type="button" class="btn btn-light" data-list-export>Export view ↓</button>
  </div>
  <div class="table-wrap"><table id="reportTable">
   <thead><tr><th data-sort="text">Program</th><th data-sort="text">Trainer</th><th data-sort="num">Members</th><th data-sort="num">Workouts</th><th data-sort="num">Completions</th><th data-sort="num">Avg. progress</th></tr></thead>
   <tbody>
   <?php foreach ($reports as $r): ?>
   <tr data-item><td><strong><?= e($r['title']) ?></strong><small><?= (int)$r['duration_weeks'] ?> weeks</small></td>
   <td><?= e($r['trainer_name']) ?></td><td><?= (int)$r['member_count'] ?></td><td><?= (int)$r['workout_count'] ?></td><td><?= (int)$r['completion_count'] ?></td>
   <td><div class="progress"><div data-bar style="width:<?= max(0, min(100, (float)$r['avg_progress'])) ?>%"></div></div><?= e($r['avg_progress']) ?>%</td></tr>
   <?php endforeach; ?>
   </tbody></table></div>
  <p class="empty" data-list-empty <?= $reports ? 'hidden' : '' ?>><?= $reports ? 'No programs match your search.' : 'No programs have been created yet. Program reports will appear here.' ?></p>
  <p class="muted"><span data-list-count></span> <button type="button" class="link-btn" data-list-more>Show more</button></p>
 </div>
</section>

<section class="tab-panel" id="panel-accounts" role="tabpanel" hidden>
 <div data-list data-page-size="10" data-export="accounts" data-detail="#accountDialog">
  <div class="admin-tools">
   <input type="search" class="search" data-list-search placeholder="Search name or email…" aria-label="Search accounts">
   <div class="chips" role="group" aria-label="Filter account type">
    <?php foreach (['all' => 'All', 'trainer' => 'Trainers', 'member' => 'Members'] as $k => $label): ?>
     <button type="button" class="chip<?= $k === 'all' ? ' active' : '' ?>" data-filter-key="role" data-filter-value="<?= $k ?>"><?= $label ?> <small><?= $cnt[$k] ?></small></button>
    <?php endforeach; ?>
   </div>
   <button type="button" class="btn btn-light" data-list-export>Export view ↓</button>
  </div>
  <p class="muted">Select an account to see its details.</p>
  <div class="table-wrap"><table id="accountTable">
   <thead><tr><th data-sort="text">Name</th><th data-sort="text">Email</th><th data-sort="text">Account type</th><th data-sort="num">Registered</th></tr></thead><tbody>
   <?php foreach ($users as $u): $ts = (int)strtotime($u['created_at']); ?>
   <tr data-item data-role="<?= e($u['role']) ?>" data-name="<?= e($u['username']) ?>" data-email="<?= e($u['email']) ?>" data-role-label="<?= e(ucfirst($u['role'])) ?>" data-registered="<?= e(date('d M Y', $ts)) ?>" data-programs="<?= (int)$u['program_count'] ?>" data-enrolments="<?= (int)$u['enrol_count'] ?>" data-completed="<?= (int)$u['log_count'] ?>">
    <td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><span class="tag"><?= e(ucfirst($u['role'])) ?></span></td><td data-v="<?= $ts ?>"><?= e(date('d M Y', $ts)) ?></td></tr>
   <?php endforeach; ?>
   </tbody></table></div>
  <p class="empty" data-list-empty <?= $users ? 'hidden' : '' ?>><?= $users ? 'No accounts match your search or filter.' : 'No member or trainer accounts have registered yet.' ?></p>
  <p class="muted"><span data-list-count></span> <button type="button" class="link-btn" data-list-more>Show more</button></p>
 </div>
</section>

<div class="modal" id="accountDialog" role="dialog" aria-modal="true" aria-label="Account details" hidden><div class="modal-panel left">
 <button class="modal-close" type="button" aria-label="Close" data-close-modal>×</button>
 <div class="avatar" data-fill="initial"></div>
 <h2 data-fill="name"></h2><p class="muted" data-fill="email"></p><span class="tag" data-fill="roleLabel"></span>
 <dl class="detail-grid">
  <div><dt>Registered</dt><dd data-fill="registered"></dd></div>
  <div data-only="trainer"><dt>Programs created</dt><dd data-fill="programs"></dd></div>
  <div data-only="member"><dt>Enrolments</dt><dd data-fill="enrolments"></dd></div>
  <div data-only="member"><dt>Workouts completed</dt><dd data-fill="completed"></dd></div>
 </dl>
 <div class="actions"><a class="btn" data-fill-mail href="#">Email user</a><button type="button" class="btn btn-light" data-copy>Copy email</button></div>
</div></div>
<?php require 'footer.php'; ?>
