<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Tarea 03 - Calculadora estándar</title></head>
<body>
<h1>Calculadora estándar</h1>
<?php
$a = 12;
$b = 4;
echo "<p>Suma: $a + $b = " . ($a + $b) . "</p>";
echo "<p>Resta: $a - $b = " . ($a - $b) . "</p>";
echo "<p>Multiplicación: $a * $b = " . ($a * $b) . "</p>";
echo "<p>División: $a / $b = " . ($b != 0 ? $a / $b : "no se puede dividir entre 0") . "</p>";
?>
</body>
</html>
