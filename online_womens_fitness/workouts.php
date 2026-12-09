<?php
require 'config.php'; require_role('trainer');
$id=(int)($_GET['id']??0);
$s=$pdo->prepare('SELECT * FROM programs WHERE program_id=? AND trainer_id=?');$s->execute([$id,$_SESSION['user_id']]);$program=$s->fetch();
if(!$program){http_response_code(404);exit('Program not found.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $week=(int)($_POST['week_no']??0);$desc=trim($_POST['description']??'');
 if($week<1||$week>(int)$program['duration_weeks']||$desc===''){flash('Enter a valid week and workout description.','error');}
 else{$s=$pdo->prepare('INSERT INTO workouts(program_id,week_no,description) VALUES(?,?,?)');$s->execute([$id,$week,$desc]);flash('Workout added.');}
 header('Location: workouts.php?id='.$id);exit;
}
$s=$pdo->prepare('SELECT * FROM workouts WHERE program_id=? ORDER BY week_no,workout_id');$s->execute([$id]);$workouts=$s->fetchAll();
$pageTitle='Manage workouts';require 'header.php';
?>
<h1>Workouts: <?= e($program['title']) ?></h1>
<div class="form-wrap"><form method="post" class="form-card"><h3>Add weekly workout</h3>
<label>Week number<input type="number" name="week_no" min="1" max="<?= (int)$program['duration_weeks'] ?>" required></label>
<label>Workout description<textarea name="description" rows="3" required></textarea></label><button class="btn">Add workout</button></form></div>
<h2>Published workouts</h2><div class="cards"><?php foreach($workouts as $w): ?><article class="card"><span class="tag">Week <?= (int)$w['week_no'] ?></span><p><?= e($w['description']) ?></p></article><?php endforeach; ?></div>
<?php if(!$workouts): ?><p class="empty">No workouts added yet.</p><?php endif; ?>
<?php require 'footer.php'; ?>
