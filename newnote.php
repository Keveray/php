<?php
require_once 'MySiteDB.php';
$message = '';
$title = '';
$article = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $article = trim($_POST['article'] ?? '');
    $created = $_POST['created'] ?? '';
    $date = DateTime::createFromFormat('!Y-m-d', $created);
    if ($title === '' || $article === '' || !$date || $date->format('Y-m-d') !== $created) {
        $message = 'Заполните все поля корректно.';
    } elseif (preg_match_all('/./us', $title) > 20 || preg_match_all('/./us', $article) > 255) {
        $message = 'Заголовок: не более 20 символов. Текст: не более 255 символов.';
    } else {
        $title_sql = mysqli_real_escape_string($link, $title);
        $article_sql = mysqli_real_escape_string($link, $article);
        $query = "INSERT INTO notes (title, created, article) VALUES ('$title_sql', '$created', '$article_sql')";
        if (mysqli_query($link, $query)) {
            $message = 'Заметка добавлена.';
            $title = $article = '';
        } else {
            $message = 'Не удалось добавить заметку.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Новая заметка</title></head>
<body>
<h1>Новая заметка</h1>
<p>Введите заголовок и текст заметки.</p>
<p><?= $message ?></p>
<form name="newnote" method="post">
<p><label>Заголовок: <input type="text" name="title" size="20" maxlength="20" required value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"></label></p>
<p><label>Текст: <textarea name="article" cols="55" rows="10" maxlength="255" required><?= htmlspecialchars($article, ENT_QUOTES, 'UTF-8') ?></textarea></label></p>
<input type="hidden" name="created" value="<?= date('Y-m-d') ?>">
<input type="submit" name="submit" value="Отправить">
</form>
<p><a href="default.php">Возврат на главную страницу сайта</a></p>
</body>
</html>
