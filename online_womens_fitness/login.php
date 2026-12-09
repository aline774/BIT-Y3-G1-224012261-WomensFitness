<?php
require 'config.php';
$roles = ['admin', 'trainer', 'member'];
$role = $_POST['role'] ?? $_GET['role'] ?? 'member';
if (!in_array($role, $roles, true)) $role = 'member';
$next = safe_next($_POST['next'] ?? $_GET['next'] ?? '');
if (logged_in()) { header('Location: ' . dashboard_url()); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        $actual = ($email === ADMIN_EMAIL) ? 'admin' : $u['role'];
        if ($actual !== $role) {
            // Correct password, wrong tab: point them to the right one.
            flash('This account is registered as ' . strtolower(role_label($actual)) . '. We selected “' . role_label($actual) . '” for you — press Login again.', 'error');
            $role = $actual;
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$u['user_id'];
            $_SESSION['username'] = $u['username'];
            $_SESSION['role'] = $actual;
            $msgs = [
                'admin'   => 'Your control centre is ready — review accounts, programs and reports.',
                'trainer' => 'Your trainer workspace is ready — manage programs and follow member progress.',
                'member'  => 'Your fitness space is ready — pick up where you left off.',
            ];
            $_SESSION['welcome'] = [
                'title' => 'Welcome back, ' . $u['username'] . '!',
                'message' => $msgs[$actual],
                'role' => $actual,
                'href' => $next ?: dashboard_url($actual),
                'cta' => $next ? 'Continue' : 'Continue to dashboard',
            ];
            header('Location: ' . ($next ?: dashboard_url($actual)));
            exit;
        }
    } else {
        flash('Incorrect email or password. Please try again.', 'error');
    }
}
$pageTitle = 'Login'; require 'header.php';
$opts = ['admin' => ['🛡️', 'Admin'], 'trainer' => ['🏋️', 'Trainer'], 'member' => ['💗', 'Member']];
?>
<div class="form-wrap"><h1>Welcome back</h1><p>Choose how you’re signing in, then enter your details.</p>
<form method="post" class="form-card">
<input type="hidden" name="next" value="<?= e($next) ?>">
<div class="role-tabs" role="radiogroup" aria-label="Sign in as">
<?php foreach ($opts as $k => [$icon, $label]): ?>
  <label><input type="radio" name="role" value="<?= $k ?>" <?= $role === $k ? 'checked' : '' ?>><span><i><?= $icon ?></i><?= $label ?></span></label>
<?php endforeach; ?>
</div>
<label>Email address<input type="email" name="email" required autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Password<span class="pw"><input type="password" name="password" required autocomplete="current-password"><button type="button" data-toggle-password>Show</button></span></label>
<button class="btn" type="submit">Login</button>
<p class="muted">New to FitHer? <a href="register.php">Create a member or trainer account</a>. Administrator accounts are created by the system owner.</p>
</form></div>
<?php require 'footer.php'; ?>
