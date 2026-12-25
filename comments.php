<?php
require_once 'MySiteDB.php';
$note_id = filter_input(INPUT_GET, 'note', FILTER_VALIDATE_INT);
if (!$note_id || $note_id < 1) {
    http_response_code(400);
    exit('Не указана заметка');
}
$query = "SELECT created, title, article FROM notes WHERE id = $note_id";
$note = mysqli_fetch_array(mysqli_query($link, $query));
if (!$note) {
    http_response_code(404);
    exit('Заметка не найдена');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Комментарии</title></head>
<body>
<h1><?= htmlspecialchars($note['title'], ENT_QUOTES, 'UTF-8') ?></h1>
<p><?= htmlspecialchars($note['created'], ENT_QUOTES, 'UTF-8') ?></p>
<p><?= nl2br(htmlspecialchars($note['article'], ENT_QUOTES, 'UTF-8')) ?></p>
<p><a href="editnote.php?note=<?= $note_id ?>">Изменить заметку</a></p>
<p><a href="deletenote.php?note=<?= $note_id ?>">Удалить заметку</a></p>
<h2>Комментарии</h2>
<?php
$query_comments = "SELECT * FROM comments WHERE art_id = $note_id";
$comments = mysqli_query($link, $query_comments);
if (mysqli_num_rows($comments) == 0) {
    echo '<p>Эту запись еще никто не комментировал</p>';
}
while ($comment = mysqli_fetch_array($comments)) {
    echo '<p>', htmlspecialchars($comment['created'], ENT_QUOTES, 'UTF-8'),
        ' | Автор: ', $comment['author_id'], '<br>',
        nl2br(htmlspecialchars($comment['comment'], ENT_QUOTES, 'UTF-8')), '</p>';
}
?>
<a href="default.php">На главную страницу сайта</a>
</body>
</html>
