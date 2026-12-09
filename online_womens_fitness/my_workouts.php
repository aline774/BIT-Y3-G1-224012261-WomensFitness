<?php
require 'config.php'; require_role('member');
$id=(int)($_GET['program_id']??0);
$s=$pdo->prepare('SELECT p.* FROM programs p JOIN enrolments e ON e.program_id=p.program_id WHERE p.program_id=? AND e.user_id=?');
$s->execute([$id,$_SESSION['user_id']]);$program=$s->fetch();
if(!$program){http_response_code(403);exit('You are not enrolled in this program.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $wid=(int)($_POST['workout_id']??0);
 $valid=$pdo->prepare('SELECT w.workout_id FROM workouts w WHERE w.workout_id=? AND w.program_id=?');$valid->execute([$wid,$id]);
 if($valid->fetch()){
  $s=$pdo->prepare('INSERT IGNORE INTO workout_logs(workout_id,user_id) VALUES(?,?)');$s->execute([$wid,$_SESSION['user_id']]);
  $s=$pdo->prepare('SELECT COUNT(*) total FROM workouts WHERE program_id=?');$s->execute([$id]);$total=(int)$s->fetch()['total'];
  $s=$pdo->prepare('SELECT COUNT(*) done FROM workout_logs l JOIN workouts w ON w.workout_id=l.workout_id WHERE w.program_id=? AND l.user_id=?');$s->execute([$id,$_SESSION['user_id']]);$done=(int)$s->fetch()['done'];
  $pct=$total? (int)round($done/$total*100):0;
  $s=$pdo->prepare('UPDATE enrolments SET progress_pct=? WHERE program_id=? AND user_id=?');$s->execute([$pct,$id,$_SESSION['user_id']]);
  flash('Workout marked as completed.');
 }
 header('Location: my_workouts.php?program_id='.$id);exit;
}
$s=$pdo->prepare('SELECT w.*, (l.log_id IS NOT NULL) AS is_done FROM workouts w LEFT JOIN workout_logs l ON l.workout_id=w.workout_id AND l.user_id=? WHERE w.program_id=? ORDER BY w.week_no,w.workout_id');
$s->execute([$_SESSION['user_id'],$id]);$workouts=$s->fetchAll();
$pageTitle='My workouts';require 'header.php';
?>
<p class="eyebrow">MY FITNESS PLAN</p><h1><?= e($program['title']) ?></h1>
<div class="cards"><?php foreach($workouts as $w): ?><article class="card"><span class="tag">Week <?= (int)$w['week_no'] ?></span><p><?= e($w['description']) ?></p>
<?php if($w['is_done']): ?><span class="done">✓ Completed</span><?php else: ?><form method="post"><input type="hidden" name="workout_id" value="<?= (int)$w['workout_id'] ?>"><button class="btn">Mark completed</button></form><?php endif; ?></article><?php endforeach; ?></div>
<?php if(!$workouts): ?><div class="empty">Your trainer has not added workouts yet.</div><?php endif; ?>
<?php require 'footer.php'; ?>
