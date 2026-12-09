<?php
require 'config.php'; require_role('admin'); if(false){http_response_code(403);exit('Administrator access only.');}
header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="fither-system-report-'.date('Y-m-d').'.csv"');
$out=fopen('php://output','w'); fputcsv($out,['Program','Trainer','Members enrolled','Workouts','Workout completions','Average member progress (%)']);
$sql='SELECT p.title,u.username,COUNT(DISTINCT e.user_id) members,COUNT(DISTINCT w.workout_id) workouts,COUNT(DISTINCT l.log_id) completions,COALESCE(ROUND(AVG(e.progress_pct),1),0) avg_progress FROM programs p JOIN users u ON u.user_id=p.trainer_id LEFT JOIN enrolments e ON e.program_id=p.program_id LEFT JOIN workouts w ON w.program_id=p.program_id LEFT JOIN workout_logs l ON l.workout_id=w.workout_id GROUP BY p.program_id,p.title,u.username ORDER BY p.title';
foreach($pdo->query($sql) as $r){fputcsv($out,[$r['title'],$r['username'],$r['members'],$r['workouts'],$r['completions'],$r['avg_progress']]);} fclose($out); exit;
