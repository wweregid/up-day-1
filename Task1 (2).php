<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Таблица умножения</title>
</head>
<body>

<form method="get">
    <select name="n">
        <?php
        for ($i = 2; $i <= 9; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>
    <button type="submit">Показать</button>
</form>

<?php
if (isset($_GET['n'])) {
    $n = (int)$_GET['n'];

    echo "<h2>Таблица умножения на $n</h2>";
    echo "<table border='1'>";

    for ($i = 1; $i <= 10; $i++) {
        $result = $n * $i;

        if ($result % 2 == 0) {
            echo "<tr style='background:#ffe9d2'>";
        } else {
            echo "<tr>";
        }

        echo "<td>$n × $i</td>";
        echo "<td>$result</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Выберите число и нажмите \"Показать\"";
}
?>

</body>
</html>