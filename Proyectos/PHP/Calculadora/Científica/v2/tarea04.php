<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Tarea 04 - Calculadora científica v2</title></head>
<body>
<h1>Calculadora científica v2</h1>
<?php
// Constantes: número pi y número e
define("PI", 3.141592653589793);
const E = 2.718281828459045;

$a = 9;
$b = 2;
$radio = 3;
$angulo = 30; // en grados

echo "<h2>Constantes</h2>";
echo "<p>PI = " . PI . "</p>";
echo "<p>E = " . E . "</p>";

echo "<h2>Operadores aritméticos (a = $a, b = $b)</h2>";
echo "<p>Suma: " . ($a + $b) . " | Resta: " . ($a - $b) . "</p>";
echo "<p>Multiplicación: " . ($a * $b) . " | División: " . ($b != 0 ? $a / $b : "error") . "</p>";
echo "<p>División entera: " . intdiv($a, $b) . " | Módulo: " . ($a % $b) . "</p>";
echo "<p>Potencia (a ** b): " . ($a ** $b) . "</p>";

echo "<h2>Funciones científicas</h2>";
echo "<p>Raíz cuadrada de a: " . sqrt($a) . "</p>";
echo "<p>Raíz cúbica de a: " . round($a ** (1 / 3), 4) . "</p>";
echo "<p>Logaritmo neperiano de a: " . round(log($a), 4) . "</p>";
echo "<p>Logaritmo en base 10 de a: " . round(log10($a), 4) . "</p>";
echo "<p>Factorial de b: " . array_product(range(1, $b)) . "</p>";

echo "<h2>Usando la constante E</h2>";
echo "<p>e^b: " . round(E ** $b, 4) . "</p>";
echo "<p>ln(e) = " . log(E) . "</p>";

echo "<h2>Usando la constante PI</h2>";
$rad = $angulo * PI / 180;
echo "<p>{$angulo}° en radianes: " . round($rad, 4) . "</p>";
echo "<p>Seno: " . round(sin($rad), 4) . " | Coseno: " . round(cos($rad), 4) . " | Tangente: " . round(tan($rad), 4) . "</p>";
echo "<p>Longitud de la circunferencia (r = $radio): " . round(2 * PI * $radio, 4) . "</p>";
echo "<p>Área del círculo (r = $radio): " . round(PI * $radio ** 2, 4) . "</p>";
echo "<p>Volumen de la esfera (r = $radio): " . round(4 / 3 * PI * $radio ** 3, 4) . "</p>";
?>
</body>
</html>
