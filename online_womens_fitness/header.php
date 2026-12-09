<?php
$pageTitle = $pageTitle ?? 'FitHer';
$cur = basename($_SERVER['PHP_SELF'] ?? '');
$nav = function (string $href, string $label, string $extra = '') use ($cur): string {
    $on = ($cur === $href);
    return '<a href="' . e($href) . '" class="' . trim($extra . ($on ? ' active' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . e($label) . '</a>';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | FitHer</title>
  <script>try{var t=localStorage.getItem('fitherTheme');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
  <link rel="stylesheet" href="assets/style.css?v=<?= (int)@filemtime(__DIR__.'/assets/style.css') ?>">
  <script src="assets/app.js?v=<?= (int)@filemtime(__DIR__.'/assets/app.js') ?>" defer></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">FitHer<span>.</span></a>
  <div class="theme-picker" role="group" aria-label="Colour theme">
    <?php foreach (['teal'=>'#0f9d94','indigo'=>'#4f46e5','violet'=>'#7c3aed','orange'=>'#e8590c','rose'=>'#d94f83'] as $tn=>$tc): ?>
      <button type="button" data-theme-set="<?= $tn ?>" style="--c:<?= $tc ?>" aria-label="<?= ucfirst($tn) ?> theme" title="<?= ucfirst($tn) ?>"></button>
    <?php endforeach; ?>
  </div>
  <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="mainNav">☰</button>
  <nav id="mainNav">
    <?= $nav('index.php', 'Home') ?>
    <?= $nav('programs.php', 'Programs') ?>
    <?php if (logged_in()):
      $un = (string)($_SESSION['username'] ?? '');
      $ini = function_exists('mb_substr') ? mb_strtoupper(mb_substr($un, 0, 1)) : strtoupper(substr($un, 0, 1)); ?>
      <?= $nav(dashboard_url(), 'Dashboard') ?>
      <span class="user-chip"><b><?= e($ini) ?></b><?= e($un) ?> <em><?= e(role_label(current_role())) ?></em></span>
      <?= $nav('logout.php', 'Logout') ?>
    <?php else: ?>
      <?= $nav('login.php', 'Login') ?>
      <?= $nav('register.php', 'Join now', 'nav-cta') ?>
    <?php endif; ?>
  </nav>
</header>
<?php
$workspace = logged_in();
$role = current_role();
$sidebarLinks = [];
if ($role === 'admin') {
  $sidebarLinks = [
    ['admin_dashboard.php','Overview','▦'],
    ['admin_dashboard.php#panel-accounts','Manage accounts','♙'],
    ['admin_dashboard.php#panel-performance','Reports & performance','▤'],
    ['report_export.php','Export reports','↓'],
    ['programs.php','View programs','◇'],
  ];
} elseif ($role === 'trainer') {
  $sidebarLinks = [
    ['trainer_dashboard.php','My workspace','▦'],
    ['program_create.php','Create program','＋'],
    ['programs.php','Browse programs','◇'],
  ];
} elseif ($role === 'member') {
  $sidebarLinks = [
    ['dashboard.php','My dashboard','▦'],
    ['programs.php','Browse programs','◇'],
  ];
}
?>
<main class="container<?= $workspace ? ' workspace-container' : '' ?>">
<?php if ($workspace): ?>
  <div class="workspace-layout">
    <aside class="workspace-sidebar" id="workspaceSidebar" aria-label="Workspace navigation">
      <div class="sidebar-profile">
        <span class="sidebar-avatar"><?= e($ini ?? strtoupper(substr((string)($_SESSION['username'] ?? 'U'),0,1))) ?></span>
        <div><strong><?= e($_SESSION['username'] ?? 'User') ?></strong><small><?= e(role_label($role)) ?> workspace</small></div>
      </div>
      <p class="sidebar-label">WORKSPACE</p>
      <nav class="sidebar-nav">
        <?php foreach ($sidebarLinks as [$href,$label,$icon]):
          $target = explode('#', $href)[0];
          $active = ($cur === $target && ($href === $target || (isset($_SERVER['REQUEST_URI']) && str_contains($_SERVER['REQUEST_URI'], substr($href, strpos($href,'#') ?: strlen($href))))));
        ?>
          <a href="<?= e($href) ?>" class="<?= ($cur === $target && ($href === $target || (str_contains($_SERVER['REQUEST_URI'] ?? '', '#'.(explode('#',$href)[1] ?? '___'))))) ? 'active' : '' ?>"><span class="side-icon"><?= e($icon) ?></span><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="sidebar-bottom">
        <a href="index.php"><span class="side-icon">⌂</span>Visit website</a>
        <a href="logout.php"><span class="side-icon">↪</span>Sign out</a>
      </div>
    </aside>
    <section class="workspace-content">
<?php endif; ?>
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert <?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['welcome'])): $w = $_SESSION['welcome']; unset($_SESSION['welcome']); ?>
  <div class="modal" id="welcomeModal" role="dialog" aria-modal="true" aria-labelledby="welcomeTitle">
    <div class="modal-panel">
      <button class="modal-close" type="button" aria-label="Close" data-close-modal>×</button>
      <div class="modal-icon">✓</div>
      <span class="tag"><?= e(role_label($w['role'] ?? 'member')) ?></span>
      <h2 id="welcomeTitle"><?= e($w['title']) ?></h2>
      <p><?= e($w['message']) ?></p>
      <a class="btn" href="<?= e($w['href'] ?? dashboard_url()) ?>" data-continue><?= e($w['cta'] ?? 'Continue to dashboard') ?> →</a>
    </div>
  </div>
<?php endif; ?>
