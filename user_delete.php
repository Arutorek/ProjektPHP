<?php
require 'common.php';

$admin = require_role('admin');
$id    = (int)($_GET['id'] ?? 0);

$u = query("SELECT id, name FROM users WHERE id = $id")->fetch();
if (!$u) {
    http_response_code(404);
    exit('Brak użytkownika.');
}

if ($id == $admin['id']) {
    http_response_code(403);
    exit('Nie możesz usunąć własnego konta.');
}

if (is_post()) {
    check_csrf();
    query("DELETE FROM users WHERE id = $id");
    redirect('admin.php');
}

layout_start('Usuwanie użytkownika');
?>
<form method="post" class="panel">
    <?= csrf() ?>
    <p>
        Czy usunąć konto: <?= e($u['name']) ?>?
        Usunięcie ucznia usuwa również jego oceny i historię.
    </p>
    <button class="danger">Usuń konto</button>
    <a href="admin.php">Anuluj</a>
</form>
<?php layout_end(); ?>
