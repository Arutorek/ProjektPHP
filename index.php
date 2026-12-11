<?php
require 'common.php';

$user = current_user();
if ($user) {
    $panels = [
        'admin'   => 'admin.php',
        'teacher' => 'teacher.php',
        'student' => 'student.php',
    ];
    redirect($panels[$user['role']]);
}

$errors = [];

if (is_post()) {
    check_csrf();

    $email    = post('email');
    $password = post('password');
    $account  = query("SELECT * FROM users WHERE email = '$email'")->fetch();

    if (!$account || !password_verify($password, $account['password'])) {
        $errors[] = 'Nieprawidłowy e-mail lub hasło.';
    } elseif (!$account['active']) {
        $errors[] = 'Konto jest nieaktywne. Skontaktuj się z administratorem.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $account['id'];
        redirect('index.php');
    }
}

layout_start('Logowanie');
errors($errors);
?>
<form method="post" class="panel narrow">
    <?= csrf() ?>
    <label>
        E-mail
        <input type="email" name="email" required>
    </label>
    <label>
        Hasło
        <input type="password" name="password" required>
    </label>
    <button>Zaloguj</button>
    <p>Nie masz konta? <a href="register.php">Zarejestruj się</a>.</p>
</form>
<?php layout_end(); ?>
