<?php
require 'common.php';
$errors = []; $name = $email = ''; $success = false;
if (is_post()) {
    check_csrf();
    $name = post('name'); $email = post('email'); $password = post('password');
    $errors = validate_user($name,$email,$password);
    if (query('SELECT id FROM users WHERE email=?',[$email])->fetch()) $errors[] = 'Ten e-mail jest już używany.';
    if (!$errors) {
        $token = bin2hex(random_bytes(32));
        try {
            $db->beginTransaction();
            query('INSERT INTO users (name,email,password,role,active,activation_token) VALUES (?,?,?,\'student\',0,?)',[$name,$email,password_hash($password,PASSWORD_DEFAULT),$token]);
            if (!send_activation($email,$token)) throw new RuntimeException('Błąd wysyłki.');
            $db->commit(); $success = true;
        } catch (Throwable $ex) {
            if ($db->inTransaction()) $db->rollBack();
            $errors[] = 'Nie udało się zarejestrować konta lub wysłać wiadomości.';
        }
    }
}
layout_start('Rejestracja ucznia'); errors($errors);
if ($success): ?>
<p class="success">Konto utworzone. Aktywuj je za pomocą linku z wiadomości. <?= DEMO_MAIL ? 'W trybie demonstracyjnym wiadomość zapisano w lokalnej skrzynce (patrz README).' : '' ?></p>
<?php else: ?>
<form method="post" class="panel narrow"><?= csrf() ?>
<label>Imię i nazwisko<input name="name" value="<?= e($name) ?>" required maxlength="100"></label>
<label>E-mail<input name="email" type="email" value="<?= e($email) ?>" required maxlength="190"></label>
<label>Hasło<input name="password" type="password" required minlength="8" maxlength="72"></label>
<button>Zarejestruj</button></form>
<?php endif; layout_end(); ?>
