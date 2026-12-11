<?php
require 'common.php';

require_role('admin', 'teacher');

$rows = query(
    'SELECT g.*, s.name AS student, t.name AS teacher
     FROM grades g
     JOIN users s ON s.id = g.student_id
     LEFT JOIN users t ON t.id = g.teacher_id
     ORDER BY g.id DESC'
)->fetchAll();

layout_start('Panel ocen');
?>
<div class="actions">
    <a class="button" href="grade_edit.php">Wystaw ocenę</a>
    <a href="history.php">Historia zmian ocen</a>
</div>

<?php
grade_table($rows, true);
layout_end();
