<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tarea 01 - Hola mundo v1</title>
</head>
<body>
<?php
// Vamos a utilizar la función echo
/*
 * Diferencias de echo con respecto a print:
 * - echo es una construcción del lenguaje que NO devuelve ningún valor (void),
 *   por eso no se puede usar dentro de una expresión.
 * - echo admite varios argumentos separados por comas: echo "a", "b";
 * - echo es ligeramente más rápido que print, porque no tiene que devolver nada.
 */
echo "<p>Hola mundo</p>";

// Vamos a utilizar la función print
/*
 * Diferencias de print con respecto a echo:
 * - print también es una construcción del lenguaje, pero SIEMPRE devuelve 1,
 *   por lo que se puede usar dentro de expresiones: $ok = print "Hola";
 * - print solo admite un único argumento.
 * - print es ligeramente más lento que echo por tener que devolver un valor.
 */
print "<p>Hola mundo</p>";
?>
</body>
</html>
