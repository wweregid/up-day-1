<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Анкета абитуриента</title>
</head>
<body>

<form method="post">
    <p>
        ФИО:
        <input type="text" name="name" required>
    </p>

    <p>
        Возраст:
        <input type="number" name="age" required>
    </p>

    <p>
        Любимый язык программирования:
        <select name="language">
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
            <option value="JavaScript">JavaScript</option>
            <option value="C++">C++</option>
        </select>
    </p>

    <p>
        <input type="checkbox" name="agree">
        Согласен на обработку данных
    </p>

    <button type="submit">Отправить анкету</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $age = (int)$_POST['age'];
    $language = $_POST['language'];

    if ($name == '' || $age < 14) {
        echo "<p style='color:red'>Ошибка! Заполните все поля. Возраст должен быть не меньше 14 лет.</p>";
    } elseif (!isset($_POST['agree'])) {
        echo "<p style='color:red'>Без согласия анкета не принимается</p>";
    } else {
        echo "<div style='border:1px solid black; padding:10px;'>";
        echo "<h2>Анкета принята!</h2>";
        echo "Имя: " . htmlspecialchars($name) . "<br>";
        echo "Возраст: $age<br>";
        echo "Любимый язык: " . htmlspecialchars($language) . "<br>";

        if ($language == "PHP") {
            echo "Отличный выбор!";
        }

        echo "</div>";
    }
}
?>

</body>
</html>