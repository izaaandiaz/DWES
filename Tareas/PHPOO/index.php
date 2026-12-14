<?php
declare(strict_types=1);
require_once __DIR__ . '/Persona.php';
require_once __DIR__ . '/Estudiante.php';
require_once __DIR__ . '/Docente.php';
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Trabajos - PHP POO</title></head>
<body>
<h1>Trabajos: PHP POO</h1>
<?php
$personas = [
    new Persona('12345678Z', 'Carmen', 'Española', 'Española', 'F', 'ESP', '1990-05-21', 'BAA000589', '2031-05-21',
        'Oviedo (Asturias)', 'Juan / María', 'C/ Uría 1, 33003 Oviedo'),
    new Estudiante('87654321X', 'Izan', 'Díaz', 'Álvarez', 'M', 'ESP', '2005-03-14', 'CAB123456', '2030-03-14',
        'Gijón (Asturias)', 'Pedro / Lucía', 'C/ Corrida 10, 33206 Gijón', 'NIA0012345', 'Desarrollo de Aplicaciones Web', 2, '2DAW'),
    new Docente('11111111H', 'Luis', 'Fernández', 'García', 'M', 'ESP', '1978-11-02', 'BCD654321', '2029-11-02',
        'Avilés (Asturias)', 'José / Ana', 'C/ Galiana 5, 33402 Avilés', 'A01PS1234',
        'Sistemas y Aplicaciones Informáticas', 'Informática y Comunicaciones', true),
];

// Polimorfismo: todas son Persona, pero cada una muestra sus datos propios
foreach ($personas as $p) {
    echo "<h2>" . get_class($p) . ": {$p->getNombreCompleto()}</h2>";
    echo $p;
}
?>
</body>
</html>
