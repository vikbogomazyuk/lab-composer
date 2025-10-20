<?php
// Це єдиний require, який потрібен
require 'vendor/autoload.php';

// Використовуємо класи з простором імен Hp250g7\LabComposer
use Hp250g7\LabComposer\Hello;
use Hp250g7\LabComposer\TimeApp;
use Hp250g7\LabComposer\MathApp;

echo "<h1>Лабораторна робота: Комбінована сторінка з Composer</h1>";

// 1. Hello
echo "<h2>1. Клас Hello</h2>";
$greeter = new Hello();
echo $greeter->greet("Кирило");
echo $greeter->greet("Оксана");

// 2. TimeApp
echo "<hr>";
echo "<h2>2. Клас TimeApp (Carbon)</h2>";
$timeApp = new TimeApp();
echo $timeApp->getCurrentTime(); // Якщо Carbon не завантажено, виведе помилку

// 3. MathApp
echo "<hr>";
echo "<h2>3. Клас MathApp</h2>";
$mathApp = new MathApp();

$n1 = 25; $n2 = 15;
echo "Сума $n1 + $n2: **" . $mathApp->sum($n1, $n2) . "** <br>";

$fact = 5;
echo "Факторіал $fact! : **" . $mathApp->factorial($fact) . "** <br>";
?>