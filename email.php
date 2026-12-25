<?php
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if ($subject === '' || $body === '') {
        $message = 'Заполните тему и текст сообщения.';
    } elseif (strpbrk($subject, "\r\n") !== false) {
        $message = 'Тема сообщения должна занимать одну строку.';
    } else {
        $subject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers = "From: blog@localhost\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8";
        $message = mail('admin@localhost', $subject, $body, $headers)
            ? 'Сообщение отправлено.' : 'Не удалось отправить сообщение.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Отправка почты</title></head>
<body>
<h1>Отправка почты</h1>
<p>Введите тему и текст сообщения для администратора сайта.</p>
<p><?= $message ?></p>
<form name="email" method="post">
<p><label>Тема сообщения: <input type="text" name="subject" required></label></p>
<p><label>Текст сообщения: <textarea name="body" cols="55" rows="10" required></textarea></label></p>
<input type="submit" name="submit" value="Отправить">
</form>
<p><a href="default.php">Возврат на главную страницу сайта</a></p>
</body>
</html>
