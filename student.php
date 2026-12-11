<?php
require 'common.php'; $user=require_role('student');
$rows=query('SELECT g.*,s.name AS student,t.name AS teacher FROM grades g JOIN users s ON s.id=g.student_id LEFT JOIN users t ON t.id=g.teacher_id WHERE g.student_id=? ORDER BY g.id DESC',[$user['id']])->fetchAll();
layout_start('Panel ucznia'); ?>
<p>Witaj, <?= e($user['name']) ?>. Twój e-mail: <?= e($user['email']) ?>.</p>
<div class="actions"><a class="button" href="history.php">Historia moich ocen</a><strong>Średnia: <?= $rows?number_format(array_sum(array_column($rows,'value'))/count($rows),2,',',' '):'—' ?></strong></div>
<?php grade_table($rows); layout_end(); ?>
