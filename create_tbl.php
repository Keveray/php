<?php
header('Content-Type: text/html; charset=utf-8');
require_once 'MySiteDB.php';
echo 'База успешно выбрана<br>';
$query = 'CREATE TABLE notes (
    id SMALLINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    created DATE,
    title VARCHAR(20),
    article VARCHAR(255)
) ENGINE=InnoDB';
echo mysqli_query($link, $query) ? 'Таблица успешно создана' : 'Таблица не создана';
