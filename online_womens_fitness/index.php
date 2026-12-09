<?php require 'config.php'; $pageTitle='Home'; require 'header.php'; ?>
<section class="hero">
  <div>
    <p class="eyebrow">STRONGER EVERY DAY</p>
    <h1>Your fitness journey.<br><span>Your pace. Your power.</span></h1>
    <p class="lead">Join guided fitness programs designed to help women build strength, confidence and healthy habits from anywhere.</p>
    <div class="actions"><a class="btn" href="programs.php">Explore programs</a>
    <a class="btn btn-light" href="register.php">Create an account</a></div>
  </div>
  <div class="hero-art"><div class="circle" title="Click to change colour">FIT<br>HER</div><p>Move well. Feel well. Live well.</p></div>
</section>
<section class="section">
  <p class="eyebrow">HOW IT WORKS</p><h2>Everything you need to stay on track</h2>
  <div class="cards three">
    <article class="card"><div class="emoji">🏋️‍♀️</div><h3>Choose a program</h3><p>Explore programs created by fitness trainers and select one that suits your goals.</p></article>
    <article class="card"><div class="emoji">📅</div><h3>Follow weekly workouts</h3><p>View your workout plan and complete activities week by week.</p></article>
    <article class="card"><div class="emoji">📈</div><h3>Track your progress</h3><p>Monitor completed workouts and your progress percentage in your dashboard.</p></article>
  </div>
</section>
<?php if (!logged_in()): ?>
<div class="modal" id="loginPrompt" role="dialog" aria-modal="true" aria-labelledby="promptTitle">
  <div class="modal-panel">
    <button class="modal-close" type="button" aria-label="Close" data-close-modal>×</button>
    <div class="modal-icon lock">🔒</div>
    <h2 id="promptTitle">Please log in to continue</h2>
    <p>Choose how you want to sign in to FitHer.</p>
    <div class="prompt-roles">
      <a class="prompt-role" href="login.php?role=admin"><i>🛡️</i>Admin</a>
      <a class="prompt-role" href="login.php?role=trainer"><i>🏋️</i>Trainer</a>
      <a class="prompt-role" href="login.php?role=member"><i>💗</i>Member</a>
    </div>
    <p class="muted">No account yet? <a href="register.php">Create one</a> · <a href="#" data-close-modal>Not now</a></p>
  </div>
</div>
<?php endif; ?>
<?php require 'footer.php'; ?>
