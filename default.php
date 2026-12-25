<?php require_once 'MySiteDB.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>MyTravelNotes</title></head>
<body>
<nav>
<a href="newnote.php">Новая заметка</a> |
<a href="email.php">Отправить сообщение</a> |
<a href="inform.php">Статистика</a> |
<a href="forms.php">Выбор городов</a>
</nav>
<h1>Мои заметки о путешествиях</h1>
<p>Рад приветствовать вас на страницах моего сайта, посвященного путешествиям.</p>
<?php
$select_note = mysqli_query($link, 'SELECT * FROM notes');
while ($note = mysqli_fetch_array($select_note)) {
?>
<article>
<p>Номер заметки: <?= $note['id'] ?></p>
<h2><a href="comments.php?note=<?= $note['id'] ?>"><?= htmlspecialchars($note['title'], ENT_QUOTES, 'UTF-8') ?></a></h2>
<p><?= htmlspecialchars($note['created'], ENT_QUOTES, 'UTF-8') ?></p>
<p><?= nl2br(htmlspecialchars($note['article'], ENT_QUOTES, 'UTF-8')) ?></p>
</article>
<?php } ?>
</body>
</html>
