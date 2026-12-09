<?php
require 'config.php'; require_role('member');
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: programs.php');exit;}
$id=(int)($_POST['program_id']??0);
$check=$pdo->prepare('SELECT program_id FROM programs WHERE program_id=?');$check->execute([$id]);
if(!$check->fetch()){flash('Program not found.','error');}
else{
 try{$s=$pdo->prepare('INSERT INTO enrolments(program_id,user_id) VALUES(?,?)');$s->execute([$id,$_SESSION['user_id']]);flash('You have enrolled successfully.');}
 catch(PDOException $e){flash('You are already enrolled in this program.','error');}
}
header('Location: dashboard.php');exit;
