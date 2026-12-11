<?php
require_once __DIR__ . '/config.php';
session_start();
try {
    $db = new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Nie można połączyć się z bazą. Sprawdź config.php i import database.sql.');
}
function query($sql, $params = []) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function post($key) {
    if (!is_string($_POST[$key] ?? null)) return '';
    return $key === 'password' ? $_POST[$key] : trim($_POST[$key]);
}
function redirect($url) { header('Location: '.$url); exit; }
function current_user() {
    if (!isset($_SESSION['user_id'])) return null;
    return query('SELECT id,name,email,role FROM users WHERE id=? AND active=1', [$_SESSION['user_id']])->fetch() ?: null;
}
function require_role(...$roles) {
    $user = current_user();
    if (!$user) redirect('index.php');
    if (!in_array($user['role'], $roles, true)) { http_response_code(403); exit('Brak uprawnień.'); }
    return $user;
}
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}
function check_csrf() {
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], post('csrf'))) { http_response_code(403); exit('Nieprawidłowy token formularza.'); }
}
function is_post() { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function validate_user($name, $email, $password, $passwordRequired = true) {
    $errors = [];
    if (!preg_match('/^[\p{L}][\p{L} .\x{0027}-]{1,99}$/u', $name)) $errors[] = 'Podaj poprawne imię i nazwisko (2–100 znaków).';
    if (strlen($email)>190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Podaj poprawny e-mail.';
    if (($passwordRequired || $password !== '') && (!preg_match('/^(?=.*[A-Za-z])(?=.*[0-9]).{8,72}$/D', $password) || strlen($password)>72)) $errors[] = 'Hasło: 8–72 znaków, przynajmniej jedna litera i cyfra.';
    return $errors;
}
function send_activation($email, $token) {
    $link = rtrim(APP_URL, '/').'/activate.php?token='.$token;
    $message = "Aktywuj konto w dzienniku:\n$link\n";
    if (DEMO_MAIL) {
        $dir = MAIL_DIR ?: sys_get_temp_dir().DIRECTORY_SEPARATOR.'dziennik-mail';
        if (!is_dir($dir) && !mkdir($dir, 0700, true)) return false;
        return file_put_contents($dir.DIRECTORY_SEPARATOR.$token.'.eml', "To: $email\nSubject: Aktywacja konta\n\n$message", LOCK_EX) !== false;
    }
    return mail($email, 'Aktywacja konta', $message, 'From: '.MAIL_FROM);
}
function layout_start($title) {
    $user = current_user();
    echo    '<!doctype html>
            <html lang="pl">
                <head>
                    <meta charset="utf-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <title>'.e($title).' | E-dziennik</title>
                    <link rel="stylesheet" href="style.css">
                </head>
                <body>
                    <header>
                        <nav>
                            <a class="brand" href="index.php">E-dziennik</a>';
                            if ($user) echo '<span>'.e($user['name']).' · '.e($user['role']).
                                '</span>
                                <a href="index.php">Panel</a>
                                <form method="post" action="logout.php">'
                                .csrf().
                                '<button>Wyloguj</button></form>';
                            else 
                                echo 
                                '<a href="index.php">Logowanie</a>
                                <a href="register.php">Rejestracja</a>';
                                echo 
                                '</nav>
                                    </header>
                                        <main>
                                            <h1>'.e($title).'</h1>';
}
function layout_end() { echo        '</main>
                                <footer>Projekt PHP · Dziennik elektroniczny</footer>
                            </body>
                        </html>'; }
function errors($errors) { foreach ($errors as $error) echo '<p class="error">'.e($error).'</p>'; }
function grade_table($rows, $edit=false) {
    echo '<div class="scroll">
            <table>
                <thead>
                    <tr>
                        <th>Uczeń</th>
                        <th>Przedmiot</th>
                        <th>Ocena</th>
                        <th>Wystawił(a)</th>
                        <th>Data</th>'
                        .($edit?'<th>Akcja</th>':'').
                    '</tr> 
                </thead>
                <tbody>';
    foreach ($rows as $g) echo '<tr><td>'.e($g['student']).'</td><td>'.e($g['subject']).'</td><td>'.e($g['value']).'</td><td>'.e($g['teacher'] ?? 'Usunięte konto').'</td><td>'.e($g['created_at']).'</td>'.($edit?'<td><a href="grade_edit.php?id='.(int)$g['id'].'">Edytuj</a></td>':'').'</tr>';
    echo '</tbody></table></div>';
    if (!$rows) echo '<p>Brak ocen.</p>';
}
