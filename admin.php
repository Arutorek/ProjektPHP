<?php
require 'common.php';

$user  = require_role('admin');
$users = query('SELECT id, name, email, role, active FROM users ORDER BY id')->fetchAll();

layout_start('Panel administratora');
?>
<div class="actions">
    <a class="button" href="user_edit.php">Dodaj użytkownika</a>
    <a class="button" href="teacher.php">Zarządzaj ocenami</a>
    <a href="history.php">Historia ocen</a>
</div>

<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Imię i nazwisko</th>
                <th>E-mail</th>
                <th>Rola</th>
                <th>Aktywne</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['id']) ?></td>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['role']) ?></td>
                    <td><?= $u['active'] ? 'Tak' : 'Nie' ?></td>
                    <td>
                        <a href="user_view.php?id=<?= e($u['id']) ?>">Podgląd</a>
                        · <a href="user_edit.php?id=<?= e($u['id']) ?>">Edytuj</a>
                        <?php if ($u['id'] != $user['id']): ?>
                            · <a href="user_delete.php?id=<?= e($u['id']) ?>">Usuń</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php layout_end(); ?>
