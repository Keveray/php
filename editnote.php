<?php
require_once 'MySiteDB.php';
$note_id = filter_input(INPUT_GET, 'note', FILTER_VALIDATE_INT);
if (!$note_id || $note_id < 1) {
    http_response_code(400);
    exit('Не указана заметка');
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $article = trim($_POST['article'] ?? '');
    $form_note = filter_input(INPUT_POST, 'note', FILTER_VALIDATE_INT);
    if ($form_note !== $note_id || $title === '' || $article === '') {
        $message = 'Заполните все поля корректно.';
    } elseif (preg_match_all('/./us', $title) > 20 || preg_match_all('/./us', $article) > 255) {
        $message = 'Заголовок: не более 20 символов. Текст: не более 255 символов.';
    } else {
        $title_sql = mysqli_real_escape_string($link, $title);
        $article_sql = mysqli_real_escape_string($link, $article);
        $query = "UPDATE notes SET title = '$title_sql', article = '$article_sql' WHERE id = $note_id";
        $message = mysqli_query($link, $query) ? 'Заметка изменена.' : 'Ошибка изменения заметки.';
    }
}
$result = mysqli_query($link, "SELECT * FROM notes WHERE id = $note_id");
$edit_note = mysqli_fetch_array($result);
if (!$edit_note) {
    http_response_code(404);
    exit('Заметка не найдена');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Редактирование заметки</title></head>
<body>
<h1>Редактирование заметки</h1>
<p>Измените заголовок и текст выбранной заметки.</p>
<p><?= $message ?></p>
<form name="editnote" method="post">
<p><label>Заголовок: <input type="text" name="title" size="20" maxlength="20" required value="<?= htmlspecialchars($edit_note['title'], ENT_QUOTES, 'UTF-8') ?>"></label></p>
<p><label>Текст: <textarea name="article" cols="55" rows="10" maxlength="255" required><?= htmlspecialchars($edit_note['article'], ENT_QUOTES, 'UTF-8') ?></textarea></label></p>
<input type="hidden" name="note" value="<?= $note_id ?>">
<input type="submit" name="submit" value="Изменить">
</form>
<p><a href="comments.php?note=<?= $note_id ?>">Вернуться к комментариям</a></p>
</body>
</html>
