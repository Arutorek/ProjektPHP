<?php
require 'common.php';

$user   = require_role('admin', 'teacher');
$id     = $_GET['id'] ?? 0;
$errors = [];

$students = query("SELECT id, name FROM users WHERE role = 'student' AND active = 1 ORDER BY name")->fetchAll();

if ($id) {
    $g = query("SELECT g.*, u.name AS student FROM grades g JOIN users u ON u.id = g.student_id WHERE g.id = $id")->fetch();
} else {
    $g = ['student_id' => '', 'subject' => '', 'value' => ''];
}

if (!$g) {
    http_response_code(404);
    exit('Brak oceny.');
}

if (is_post()) {
    check_csrf();

    $value   = post('value');
    $subject = $id ? $g['subject'] : post('subject');
    $student = $id ? $g['student_id'] : post('student_id');

    if (!in_array($value, ['1', '2', '3', '4', '5', '6'], true)) {
        $errors[] = 'Ocena musi być liczbą od 1 do 6.';
    }

    if (
        !$id
        && (
            $subject === ''
            || mb_strlen($subject) > 80
            || !query("SELECT id FROM users WHERE id = '$student' AND role = 'student' AND active = 1")->fetch()
        )
    ) {
        $errors[] = 'Wybierz ucznia i podaj poprawny przedmiot.';
    }

    if (!$errors) {
        try {
            $db->beginTransaction();

            if ($id) {
                // Blokada wiersza gwarantuje prawidłową historię przy równoczesnej edycji.
                $old = query("SELECT value FROM grades WHERE id = $id FOR UPDATE")->fetch();
                if (!$old) {
                    throw new RuntimeException('Ocena nie istnieje.');
                }

                if ((int)$old['value'] !== (int)$value) {
                    query("UPDATE grades SET value = $value WHERE id = $id");
                    query(
                        "INSERT INTO grade_history (grade_id, editor_name, old_value, new_value)
                         VALUES ($id, '{$user['name']}', {$old['value']}, $value)"
                    );
                }
            } else {
                query(
                    "INSERT INTO grades (student_id, teacher_id, subject, value)
                     VALUES ($student, {$user['id']}, '$subject', $value)"
                );
                $gradeId = $db->lastInsertId();
                query(
                    "INSERT INTO grade_history (grade_id, editor_name, old_value, new_value)
                     VALUES ($gradeId, '{$user['name']}', NULL, $value)"
                );
            }

            $db->commit();
            redirect('teacher.php');
        } catch (Throwable $ex) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $errors[] = 'Nie udało się zapisać oceny.';
        }
    }

    $g['value']      = $value;
    $g['subject']    = $subject;
    $g['student_id'] = $student;
}

layout_start($id ? 'Edycja oceny' : 'Wystawianie oceny');
errors($errors);
?>
<form method="post" class="panel narrow">
    <?= csrf() ?>

    <?php if ($id): ?>
        <p>Uczeń: <?= e($g['student']) ?></p>
        <p>Przedmiot: <?= e($g['subject']) ?></p>
    <?php else: ?>
        <label>
            Uczeń
            <select name="student_id" required>
                <option value="">Wybierz ucznia</option>
                <?php foreach ($students as $s): ?>
                    <option value="<?= e($s['id']) ?>" <?= $g['student_id'] == $s['id'] ? 'selected' : '' ?>>
                        <?= e($s['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Przedmiot
            <input name="subject" value="<?= e($g['subject']) ?>" required maxlength="80">
        </label>
    <?php endif; ?>

    <label>
        Ocena
        <select name="value" required>
            <option value="">Wybierz ocenę</option>
            <?php for ($i = 1; $i <= 6; $i++): ?>
                <option value="<?= $i ?>" <?= $g['value'] == $i ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </label>

    <button>Zapisz</button>
    <a href="teacher.php">Anuluj</a>
</form>
<?php layout_end(); ?>
