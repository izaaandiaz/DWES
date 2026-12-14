<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Tarea 04 - Calculadora científica v1</title></head>
<body>
<h1>Calculadora científica</h1>
<?php
$a = 9;
$b = 2;
$angulo = 30; // en grados

echo "<h2>Operadores aritméticos (a = $a, b = $b)</h2>";
echo "<p>Suma: " . ($a + $b) . "</p>";
echo "<p>Resta: " . ($a - $b) . "</p>";
echo "<p>Multiplicación: " . ($a * $b) . "</p>";
echo "<p>División: " . ($b != 0 ? $a / $b : "error: división entre 0") . "</p>";
echo "<p>División entera: " . intdiv($a, $b) . "</p>";
echo "<p>Módulo (resto): " . ($a % $b) . "</p>";
echo "<p>Potencia (a ** b): " . ($a ** $b) . "</p>";
echo "<p>Negación (-a): " . (-$a) . "</p>";

echo "<h2>Funciones científicas</h2>";
echo "<p>Raíz cuadrada de a: " . sqrt($a) . "</p>";
echo "<p>Raíz cúbica de a: " . round($a ** (1 / 3), 4) . "</p>";
echo "<p>Valor absoluto de -a: " . abs(-$a) . "</p>";
echo "<p>Logaritmo neperiano de a: " . round(log($a), 4) . "</p>";
echo "<p>Logaritmo en base 10 de a: " . round(log10($a), 4) . "</p>";
echo "<p>Exponencial e^b: " . round(exp($b), 4) . "</p>";
echo "<p>Factorial de b: " . array_product(range(1, $b)) . "</p>";
echo "<p>Seno de {$angulo}°: " . round(sin(deg2rad($angulo)), 4) . "</p>";
echo "<p>Coseno de {$angulo}°: " . round(cos(deg2rad($angulo)), 4) . "</p>";
echo "<p>Tangente de {$angulo}°: " . round(tan(deg2rad($angulo)), 4) . "</p>";

echo "<h2>Operadores de asignación e incremento</h2>";
$c = $a;
$c += $b;
echo "<p>c = a; c += b → $c</p>";
$c *= $b;
echo "<p>c *= b → $c</p>";
$c++;
echo "<p>c++ → $c</p>";
$c--;
echo "<p>c-- → $c</p>";
?>
</body>
</html>
