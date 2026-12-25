<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Выбор городов</title></head>
<body>
<form name="radio" method="get">
<p>Выберите Ваш любимый город:</p>
<p><label><input type="radio" name="MyRadio" value="Rome">Рим</label></p>
<p><label><input type="radio" name="MyRadio" value="Paris">Париж</label></p>
<p><label><input type="radio" name="MyRadio" value="Moscow">Москва</label></p>
<input type="submit" name="radio_submit" value="Отправить">
</form>
<?php
$cities = ['Rome' => 'Рим', 'Paris' => 'Париж', 'Moscow' => 'Москва'];
if (isset($_GET['radio_submit'])) {
    $var = $_GET['MyRadio'] ?? '';
    switch ($var) {
        case 'Rome': echo '<p>Вы выбрали: Рим</p>'; break;
        case 'Paris': echo '<p>Вы выбрали: Париж</p>'; break;
        case 'Moscow': echo '<p>Вы выбрали: Москва</p>'; break;
        default: echo '<p>Вы не выбрали ни один вариант</p>';
    }
}
?>
<form name="checkbox" method="get">
<p>Выберите Ваши любимые города:</p>
<p><label><input type="checkbox" name="MyCheckBox[]" value="Rome">Рим</label></p>
<p><label><input type="checkbox" name="MyCheckBox[]" value="Paris">Париж</label></p>
<p><label><input type="checkbox" name="MyCheckBox[]" value="Moscow">Москва</label></p>
<input type="submit" name="checkbox_submit" value="Отправить">
</form>
<?php
if (isset($_GET['checkbox_submit'])) {
    $arr = $_GET['MyCheckBox'] ?? [];
    $arr = is_array($arr) ? array_intersect(array_keys($cities), $arr) : [];
    if (empty($arr)) {
        echo '<p>Вы не выбрали ни один вариант</p>';
    } else {
        echo '<p>Вы выбрали:<br>';
        foreach ($arr as $city) {
            echo $cities[$city], '<br>';
        }
        echo '</p>';
    }
}
?>
<p><a href="default.php">На главную страницу сайта</a></p>
</body>
</html>
