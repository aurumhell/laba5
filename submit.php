<?php
$db = new PDO('sqlite:' . __DIR__ . '/school.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE TABLE IF NOT EXISTS applications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    fio TEXT NOT NULL,
    phone TEXT NOT NULL,
    email TEXT NOT NULL,
    direction TEXT NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
)");

$fio = trim($_POST['fio'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$direction = trim($_POST['direction'] ?? '');

$errors = [];
$directions = ['Аргентинское танго', 'Латина', 'Фокстрот', 'Венский вальс'];

if (!preg_match('/^[А-Яа-яЁё ]+$/u', $fio)) {
    $errors[] = 'Проверьте ФИО: допустимы только русские буквы и пробелы.';
}
if (!preg_match('/^\+7\([0-9]{3}\)-[0-9]{3}-[0-9]{2}-[0-9]{2}$/', $phone)) {
    $errors[] = 'Телефон должен быть в формате +7(XXX)-XXX-XX-XX.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Проверьте адрес электронной почты.';
}
if (!in_array($direction, $directions, true)) {
    $errors[] = 'Выберите направление из списка.';
}

?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Результат записи</title>
</head>
<body>
<div class="container py-5">
    <?php if (count($errors) > 0): ?>
        <h1 class="h3">Не удалось отправить заявку</h1>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <?php
        $query = $db->prepare('INSERT INTO applications (fio, phone, email, direction) VALUES (?, ?, ?, ?)');
        $query->execute([$fio, $phone, $email, $direction]);
        ?>
        <h1 class="h3">Вы успешно записались!</h1>
        <p>Ваша заявка сохранена. Мы скоро свяжемся с вами.</p>
    <?php endif; ?>
    <a href="index.html" class="btn btn-primary">На главную</a>
    <a href="probnzap.html" class="btn btn-secondary">Вернуться к форме</a>
</div>
</body>
</html>
