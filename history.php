<?php
require 'common.php';

$user = require_role('admin', 'teacher', 'student');

$sql = 'SELECT h.*, g.subject, s.name AS student
        FROM grade_history h
        JOIN grades g ON g.id = h.grade_id
        JOIN users s ON s.id = g.student_id';

if ($user['role'] === 'student') {
    $sql .= " WHERE g.student_id = {$user['id']}";
}

$rows = query($sql . ' ORDER BY h.id DESC')->fetchAll();

layout_start('Historia zmian ocen');
?>
<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Uczeń</th>
                <th>Przedmiot</th>
                <th>Poprzednia ocena</th>
                <th>Nowa ocena</th>
                <th>Zmienił(a)</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $h): ?>
                <tr>
                    <td><?= e($h['student']) ?></td>
                    <td><?= e($h['subject']) ?></td>
                    <td><?= e($h['old_value'] ?? 'Nowa ocena') ?></td>
                    <td><?= e($h['new_value']) ?></td>
                    <td><?= e($h['editor_name']) ?></td>
                    <td><?= e($h['changed_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (!$rows): ?>
    <p>Brak historii.</p>
<?php endif; ?>

<a href="index.php">Powrót do panelu</a>
<?php layout_end(); ?>
