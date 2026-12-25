<?php
header('Content-Type: text/html; charset=utf-8');
mysqli_report(MYSQLI_REPORT_OFF);
$link = mysqli_connect('localhost', 'root', '');
if (!$link) {
    die('Нет соединения с сервером');
}
echo 'Соединение с сервером установлено<br>';
$query = 'CREATE DATABASE MySiteDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';
if (mysqli_query($link, $query)) {
    echo 'База данных MySiteDB успешно создана';
} else {
    echo 'База не создана: ', htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8');
}
