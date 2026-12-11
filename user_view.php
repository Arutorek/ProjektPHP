<?php
require 'common.php'; require_role('admin');
$u = query('SELECT id,name,email,role,active FROM users WHERE id=?',[(int)($_GET['id'] ?? 0)])->fetch();
if (!$u) { http_response_code(404); exit('Nie znaleziono użytkownika.'); }
layout_start('Dane użytkownika'); ?>
<div class="panel"><p>ID: <?= e($u['id']) ?></p><p>Imię i nazwisko: <?= e($u['name']) ?></p><p>E-mail: <?= e($u['email']) ?></p><p>Rola: <?= e($u['role']) ?></p><p>Aktywne: <?= $u['active']?'Tak':'Nie' ?></p></div><a href="admin.php">Powrót</a>
<?php layout_end(); ?>
