<?php
require 'config.php';
$role = $_POST['role'] ?? $_GET['role'] ?? 'member';
if (!in_array($role, ['member', 'trainer'], true)) $role = 'member';
if (logged_in()) { header('Location: ' . dashboard_url()); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['username'] ?? '');
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';
  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    flash('Enter a name, valid email and password of at least 8 characters.', 'error');
  } else {
    try {
      $stmt = $pdo->prepare('INSERT INTO users(username,email,password_hash,role) VALUES(?,?,?,?)');
      $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
      session_regenerate_id(true);
      $_SESSION['user_id'] = (int)$pdo->lastInsertId();
      $_SESSION['username'] = $name; $_SESSION['role'] = $role;
      $_SESSION['welcome'] = [
        'title' => 'Welcome to FitHer, ' . $name . '!',
        'message' => 'Your ' . strtolower(role_label($role)) . ' account has been created. Let’s make every workout count.',
        'role' => $role, 'href' => dashboard_url($role), 'cta' => 'Continue to dashboard',
      ];
      header('Location: ' . dashboard_url($role)); exit;
    } catch (PDOException $ex) { flash('That email address is already registered. Try logging in instead.', 'error'); }
  }
}
$pageTitle = 'Create account'; require 'header.php';
?>
<div class="form-wrap"><h1>Create your account</h1><p>Start your fitness journey with FitHer.</p>
<form method="post" class="form-card">
<div class="role-tabs two" role="radiogroup" aria-label="Account type">
  <label><input type="radio" name="role" value="member" <?= $role === 'member' ? 'checked' : '' ?>><span><i>💗</i>Member</span></label>
  <label><input type="radio" name="role" value="trainer" <?= $role === 'trainer' ? 'checked' : '' ?>><span><i>🏋️</i>Trainer</span></label>
</div>
<label>Full name<input name="username" required maxlength="80" value="<?= e($_POST['username'] ?? '') ?>"></label>
<label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Password<span class="pw"><input type="password" name="password" minlength="8" required autocomplete="new-password"><button type="button" data-toggle-password>Show</button></span></label>
<p class="muted">At least 8 characters. Administrator accounts are created separately by the system owner.</p>
<button class="btn" type="submit">Create account</button>
<p class="muted">Already registered? <a href="login.php?role=<?= e($role) ?>">Login here</a>.</p>
</form></div>
<?php require 'footer.php'; ?>
