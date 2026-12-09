<?php
require 'config.php'; require_role('trainer');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $title=trim($_POST['title']??''); $desc=trim($_POST['description']??'');
 $weeks=(int)($_POST['duration_weeks']??0); $price=(float)($_POST['price']??0);
 if($title===''||$weeks<1||$weeks>52||$price<0){flash('Please enter valid program details.','error');}
 else{
  $s=$pdo->prepare('INSERT INTO programs(trainer_id,title,duration_weeks,price,description) VALUES(?,?,?,?,?)');
  $s->execute([$_SESSION['user_id'],$title,$weeks,$price,$desc]);
  flash('Program created successfully.'); header('Location: dashboard.php'); exit;
 }
}
$pageTitle='Create program'; require 'header.php';
?>
<div class="form-wrap"><h1>Create a fitness program</h1><form method="post" class="form-card">
<label>Program title<input name="title" required maxlength="150"></label>
<label>Description<textarea name="description" rows="4"></textarea></label>
<div class="two-fields"><label>Duration (weeks)<input type="number" name="duration_weeks" min="1" max="52" required></label>
<label>Price (RWF)<input type="number" name="price" min="0" step="0.01" value="0" required></label></div>
<button class="btn">Publish program</button></form></div>
<?php require 'footer.php'; ?>
