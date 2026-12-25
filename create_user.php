<?php
header('Content-Type: text/html; charset=utf-8');
mysqli_report(MYSQLI_REPORT_OFF);
$link = mysqli_connect('localhost', 'root', '');
if (!$link) {
    die('Нет соединения с сервером');
}
$query = "CREATE USER 'admin'@'localhost' IDENTIFIED BY 'admin'";
if (!mysqli_query($link, $query)) {
    die('Пользователь не создан: ' . htmlspecialchars(mysqli_error($link), ENT_QUOTES, 'UTF-8'));
}
$query = "GRANT ALL PRIVILEGES ON *.* TO 'admin'@'localhost' WITH GRANT OPTION";
if (mysqli_query($link, $query)) {
    echo 'Пользователь admin создан. Права предоставлены.';
} else {
    echo 'Ошибка предоставления прав';
}
