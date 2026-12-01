<?php
$login = "petrov";

$letters = mb_strtoupper(mb_substr($login, 0, 3));
$number = rand(100, 999);

$symbols = ["!", "#", "$", "%"];
$symbol = $symbols[rand(0, count($symbols) - 1)];

$pass = $letters . $number . $symbol;

echo "Пароль: $pass<br>";
echo "Длина пароля: " . mb_strlen($pass) . "<br>";

if (mb_strlen($pass) < 8) {
    $pass .= str_repeat("!", 8 - mb_strlen($pass));
}

echo "Итоговый пароль: $pass<br>";

$masked = mb_substr($pass, 0, 2) . str_repeat("*", mb_strlen($pass) - 2);

echo "Замаскированный пароль: $masked";
?>