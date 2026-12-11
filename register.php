<?php
require 'common.php';

$errors  = [];
$name    = '';
$email   = '';
$success = false;

if (is_post()) {
    check_csrf();

    $name     = post('name');
    $email    = post('email');
    $password = post('password');

    $errors = validate_user($name, $email, $password);
    if (query("SELECT id FROM users WHERE email = '$email'")->fetch()) {
        $errors[] = 'Ten e-mail jest już używany.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            query("INSERT INTO users (name, email, password, role, active) VALUES ('$name', '$email', '$hash', 'student', 1)");
            $success = true;
        } catch (PDOException $ex) {
            $errors[] = 'Nie udało się zarejestrować konta.';
        }
    }
}

layout_start('Rejestracja ucznia');
errors($errors);
?>
<?php if ($success): ?>
    <p class="success">
        Konto utworzone. Możesz się <a href="index.php">zalogować</a>.
    </p>
<?php else: ?>
    <form method="post" class="panel narrow">
        <?= csrf() ?>
        <label>
            Imię i nazwisko
            <input name="name" value="<?= e($name) ?>" required maxlength="100">
        </label>
        <label>
            E-mail
            <input name="email" type="email" value="<?= e($email) ?>" required maxlength="190">
        </label>
        <label>
            Hasło
            <input name="password" type="password" required minlength="8" maxlength="72">
        </label>
        <button>Zarejestruj</button>
    </form>
<?php endif; ?>
<?php layout_end(); ?>
