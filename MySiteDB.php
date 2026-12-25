<?php
mysqli_report(MYSQLI_REPORT_OFF);
$localhost = 'localhost';
$db = 'MySiteDB';
$user = 'admin';
$password = 'admin';
$link = mysqli_connect($localhost, $user, $password);
if (!$link) {
    die('Нет соединения с сервером');
}
mysqli_set_charset($link, 'utf8mb4');
if (!mysqli_select_db($link, $db)) {
    die('База не выбрана');
}
