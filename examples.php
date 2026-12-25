<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"><title>Простейшие программы</title></head>
<body>
<?php
$a = 10;
$b = 20;
echo $a, ' ', $b, '<br>';
$c = $a + $b;
echo $c, '<br>';
$c *= 3;
echo $c, '<br>';
$c /= $b - $a;
echo $c, '<br>';
$p = 'Программа';
$b = 'работает';
$result = $p . ' ' . $b;
echo $result, '<br>';
$result .= ' хорошо';
echo $result;
?>
</body>
</html>
