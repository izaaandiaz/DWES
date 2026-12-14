<?php
declare(strict_types=1);
require_once __DIR__ . '/CentroEducativo.php';

// "Modelo" de prueba: datos en memoria (en la UT6 se cargarán de una base de datos)
function crearCentro(): CentroEducativo
{
    $centro = new CentroEducativo('33024150', 'CIFP de ejemplo', 'Oviedo');

    $luis = new Docente('11111111H', 'Luis', 'Fernández', 'García', 'M', 'ESP', '1978-11-02', 'BCD654321', '2029-11-02',
        'Avilés', 'José / Ana', 'C/ Galiana 5, Avilés', 'A01PS1234', 'Sistemas y Aplicaciones Informáticas', 'Informática');
    $marta = new Docente('22222222J', 'Marta', 'López', 'Suárez', 'F', 'ESP', '1982-04-18', 'BDE111222', '2030-04-18',
        'Oviedo', 'Andrés / Rosa', 'C/ Fruela 3, Oviedo', 'A01PS5678', 'Informática', 'Informática');
    $centro->contratar($luis);
    $centro->contratar($marta);

    $daw2 = new Grupo('2DAW', 'Desarrollo de Aplicaciones Web', 2);
    $daw2->setTutor($marta);
    $dwes = new Modulo('DWES', 'Desarrollo Web en Entorno Servidor', 8);
    $dwec = new Modulo('DWEC', 'Desarrollo Web en Entorno Cliente', 7);
    $diw  = new Modulo('DIW', 'Diseño de Interfaces Web', 6);
    $dwes->asignarDocente($luis);
    $dwec->asignarDocente($marta);
    $diw->asignarDocente($marta);
    foreach ([$dwes, $dwec, $diw] as $m) $daw2->anadirModulo($m);

    $alumnado = [
        ['87654321X', 'Izan', 'Díaz', 'Álvarez', 'M', '2005-03-14', 'NIA0012345', [8.5, 7, 9]],
        ['33333333P', 'Sara', 'Menéndez', 'Rodríguez', 'F', '2004-07-30', 'NIA0012346', [9, 9.5, 8]],
        ['44444444A', 'Hugo', 'Pérez', 'Martínez', 'M', '2005-12-01', 'NIA0012347', [5, 6.5, 7]],
    ];
    foreach ($alumnado as [$dni, $nom, $ap1, $ap2, $sexo, $nac, $nia, $notas]) {
        $e = new Estudiante($dni, $nom, $ap1, $ap2, $sexo, 'ESP', $nac, 'XYZ000000', '2031-01-01',
            'Asturias', '—', 'Asturias', $nia, 'Desarrollo de Aplicaciones Web', 2, '2DAW');
        $daw2->matricular($e);
        foreach (['DWES', 'DWEC', 'DIW'] as $i => $cod) $e->setNota($cod, $notas[$i]);
    }
    $centro->anadirGrupo($daw2);
    return $centro;
}
