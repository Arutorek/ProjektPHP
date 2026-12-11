<?php
require 'common.php';

$admin  = require_role('admin');
$id     = (int)($_GET['id'] ?? 0);
$errors = [];

if ($id) {
    $u = query("SELECT id, name, email, role, active FROM users WHERE id = $id")->fetch();
} else {
    $u = ['name' => '', 'email' => '', 'role' => 'student', 'active' => 1];
}

if (!$u) {
    http_response_code(404);
    exit('Brak użytkownika.');
}

if (is_post()) {
    check_csrf();

    $name     = post('name');
    $email    = post('email');
    $password = post('password');
    $role     = post('role');
    $active   = post('active') === '1' ? 1 : 0;

    $errors = validate_user($name, $email, $password, !$id);

    if (!in_array($role, ['admin', 'teacher', 'student'], true)) {
        $errors[] = 'Nieprawidłowa rola.';
    }

    if ($id == $admin['id'] && ($role !== 'admin' || !$active)) {
        $errors[] = 'Nie możesz odebrać sobie uprawnień ani dezaktywować własnego konta.';
    }

    if (
        $id
        && $role !== $u['role']
        && query("SELECT id FROM grades WHERE student_id = $id OR teacher_id = $id LIMIT 1")->fetch()
    ) {
        $errors[] = 'Nie można zmienić roli konta powiązanego z ocenami.';
    }

    if (query("SELECT id FROM users WHERE email = '$email' AND id <> $id")->fetch()) {
        $errors[] = 'E-mail jest zajęty.';
    }

    if (!$errors) {
        try {
            if ($id) {
                $db->beginTransaction();
                query(
                    "UPDATE users
                     SET name = '$name', email = '$email', role = '$role', active = $active
                     WHERE id = $id"
                );
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    query("UPDATE users SET password = '$hash' WHERE id = $id");
                }
                $db->commit();
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                query(
                    "INSERT INTO users (name, email, password, role, active)
                     VALUES ('$name', '$email', '$hash', '$role', $active)"
                );
            }
            redirect('admin.php');
        } catch (PDOException $ex) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $errors[] = 'Nie udało się zapisać użytkownika.';
        }
    }

    $u = ['name' => $name, 'email' => $email, 'role' => $role, 'active' => $active];
}

$roles = [
    'admin'   => 'Administrator',
    'teacher' => 'Nauczyciel',
    'student' => 'Uczeń',
];

layout_start($id ? 'Edycja użytkownika' : 'Nowy użytkownik');
errors($errors);
?>
<form method="post" class="panel narrow">
    <?= csrf() ?>

    <label>
        Imię i nazwisko
        <input name="name" value="<?= e($u['name']) ?>" required maxlength="100">
    </label>

    <label>
        E-mail
        <input type="email" name="email" value="<?= e($u['email']) ?>" required>
    </label>

    <label>
        Hasło <?= $id ? '(puste = bez zmian)' : '' ?>
        <input type="password" name="password" minlength="8" maxlength="72" <?= $id ? '' : 'required' ?>>
    </label>

    <label>
        Rola
        <select name="role">
            <?php foreach ($roles as $r => $label): ?>
                <option value="<?= e($r) ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Status
        <select name="active">
            <option value="1" <?= $u['active'] ? 'selected' : '' ?>>Aktywne</option>
            <option value="0" <?= !$u['active'] ? 'selected' : '' ?>>Nieaktywne</option>
        </select>
    </label>

    <button>Zapisz</button>
    <a href="admin.php">Anuluj</a>
</form>
<?php layout_end(); ?>
