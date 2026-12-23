<?php require __DIR__ . '/login.php'; ?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота №4 - Варіант 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Вхід до системи</h1>
        <form method="post">
            <label for="login">Логін</label>
            <input type="text" id="login" name="login" autocomplete="username">

            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" autocomplete="current-password">

            <button type="submit">Увійти</button>
        </form>

        <?php if ($message !== ''): ?>
            <p role="status"><?= $message ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
