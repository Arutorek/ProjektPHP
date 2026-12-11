<?php
require 'common.php';
$token = $_GET['token'] ?? '';
$ok = false;
if (is_string($token) && preg_match('/^[a-f0-9]{64}$/D',$token)) {
    $ok = query('UPDATE users SET active=1, activation_token=NULL WHERE activation_token=? AND active=0',[$token])->rowCount() === 1;
}
layout_start('Aktywacja konta');
echo '<p>'.($ok?'Konto aktywowane. Możesz się zalogować.':'Link jest nieprawidłowy lub został już użyty.').'</p><a href="index.php">Logowanie</a>';
layout_end();
