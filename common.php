<?php
require_once __DIR__ . '/config.php';

session_start();

try {
    $db = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Nie można połączyć się z bazą. Sprawdź config.php i import database.sql.');
}

// ---------------------------------------------------------------------------
// Baza danych i żądania
// ---------------------------------------------------------------------------

function query($sql)
{
    global $db;
    return $db->query($sql);
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function post($key)
{
    if (!is_string($_POST[$key] ?? null)) {
        return '';
    }
    return $key === 'password' ? $_POST[$key] : trim($_POST[$key]);
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function is_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// ---------------------------------------------------------------------------
// Użytkownicy i uprawnienia
// ---------------------------------------------------------------------------

function current_user()
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $id = $_SESSION['user_id'];
    return query("SELECT id, name, email, role FROM users WHERE id = $id AND active = 1")->fetch() ?: null;
}

function require_role(...$roles)
{
    $user = current_user();
    if (!$user) {
        redirect('index.php');
    }
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        exit('Brak uprawnień.');
    }
    return $user;
}

// ---------------------------------------------------------------------------
// CSRF
// ---------------------------------------------------------------------------

function csrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function check_csrf()
{
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], post('csrf'))) {
        http_response_code(403);
        exit('Nieprawidłowy token formularza.');
    }
}

// ---------------------------------------------------------------------------
// Walidacja
// ---------------------------------------------------------------------------

function validate_user($name, $email, $password, $passwordRequired = true)
{
    $errors = [];

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Podaj imię i nazwisko (2–100 znaków).';
    }

    if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Podaj poprawny e-mail.';
    }

    if (($passwordRequired || $password !== '') && (strlen($password) < 8 || strlen($password) > 72)) {
        $errors[] = 'Hasło musi mieć 8–72 znaków.';
    }

    return $errors;
}

// ---------------------------------------------------------------------------
// Szablon HTML
// ---------------------------------------------------------------------------

function layout_start($title)
{
    $user = current_user();
    ?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | E-dziennik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a class="brand" href="index.php">E-dziennik</a>
        <?php if ($user): ?>
            <span><?= e($user['name']) ?> · <?= e($user['role']) ?></span>
            <a href="index.php">Panel</a>
            <form method="post" action="logout.php">
                <?= csrf() ?>
                <button>Wyloguj</button>
            </form>
        <?php else: ?>
            <a href="index.php">Logowanie</a>
            <a href="register.php">Rejestracja</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <h1><?= e($title) ?></h1>
    <?php
}

function layout_end()
{
    ?>
</main>
<footer>Projekt PHP · Dziennik elektroniczny</footer>
</body>
</html>
    <?php
}

function errors($errors)
{
    foreach ($errors as $error) {
        echo '<p class="error">' . e($error) . '</p>';
    }
}

function grade_table($rows, $edit = false)
{
    ?>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Uczeń</th>
                    <th>Przedmiot</th>
                    <th>Ocena</th>
                    <th>Wystawił(a)</th>
                    <th>Data</th>
                    <?php if ($edit): ?>
                        <th>Akcja</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $g): ?>
                    <tr>
                        <td><?= e($g['student']) ?></td>
                        <td><?= e($g['subject']) ?></td>
                        <td><?= e($g['value']) ?></td>
                        <td><?= e($g['teacher'] ?? 'Usunięte konto') ?></td>
                        <td><?= e($g['created_at']) ?></td>
                        <?php if ($edit): ?>
                            <td><a href="grade_edit.php?id=<?= (int)$g['id'] ?>">Edytuj</a></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
    if (!$rows) {
        echo '<p>Brak ocen.</p>';
    }
}
