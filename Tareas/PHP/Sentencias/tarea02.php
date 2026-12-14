<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tarea 02 - Hola mundo v2</title>
</head>
<body>
<?php
$hola = "Hola";
$mundo = "mundo";

// echo con comillas simples: el texto se muestra literalmente (no se interpretan variables)
echo '<p>Hola mundo</p>';

// echo con comillas dobles: se interpretan las variables dentro de la cadena
echo "<p>$hola $mundo</p>";

// echo con el operador de concatenación (.)
echo '<p>' . $hola . ' ' . $mundo . '</p>';
?>
</body>
</html>
