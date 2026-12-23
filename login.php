<?php
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $path = __DIR__ . '/user.txt';

    if (!is_string($login) || !is_string($password) || $login === '' || $password === '') {
        $message = 'Заповніть обидва поля';
    } elseif (!is_readable($path)) {
        $message = 'Не вдалося прочитати файл користувача.';
    } else {
        $user = file($path, FILE_IGNORE_NEW_LINES);

        if ($user === false || count($user) !== 2) {
            $message = 'Помилка у файлі користувача.';
        } elseif ($login === $user[0] && password_verify($password, $user[1])) {
            $message = 'Ви залогінені';
        } else {
            $message = 'Неправильний логін або пароль';
        }
    }
}
