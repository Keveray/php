<?php
require_once 'MySiteDB.php';
$note_id = filter_input(INPUT_GET, 'note', FILTER_VALIDATE_INT);
if (!$note_id || $note_id < 1) {
    http_response_code(400);
    exit('Не указана заметка');
}
$note = mysqli_fetch_array(mysqli_query($link, "SELECT title FROM notes WHERE id = $note_id"));
if (!$note) {
    http_response_code(404);
    exit('Заметка не найдена');
}
$deleted = false;
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleted = mysqli_query($link, "DELETE FROM notes WHERE id = $note_id");
    $message = $deleted ? 'Заметка удалена.' : 'Не удалось удалить заметку.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Удаление заметки</title></head>
<body>
<h1>Удаление заметки</h1>
<p><?= $message ?></p>
<?php if (!$deleted) { ?>
<p><?= htmlspecialchars($note['title'], ENT_QUOTES, 'UTF-8') ?></p>
<form method="post"><input type="submit" name="submit" value="Удалить"></form>
<p><a href="comments.php?note=<?= $note_id ?>">Вернуться к комментариям</a></p>
<?php } ?>
<p><a href="default.php">На главную страницу сайта</a></p>
</body>
</html>
