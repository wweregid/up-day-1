<?php
$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";

$names = [];
$prices = [];

foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item));

    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

function formatPrice($p) {
    return $p . " руб.";
}

$total = array_sum($prices);
$maxPrice = max($prices);
$minPrice = min($prices);
$average = round($total / count($prices));

echo "Общая сумма: " . formatPrice($total) . "<br>";
echo "Самая дорогая покупка: " . formatPrice($maxPrice) . "<br>";
echo "Самая дешёвая покупка: " . formatPrice($minPrice) . "<br>";
echo "Средняя цена: " . formatPrice($average) . "<br>";

sort($names);

echo "Список товаров: " . implode(", ", $names);
?>