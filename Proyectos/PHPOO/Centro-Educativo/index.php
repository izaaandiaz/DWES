<?php
declare(strict_types=1);
// Controlador: recibe la petición, usa el modelo y elige la vista
require_once __DIR__ . '/datos.php';

$centro = crearCentro();
$vista = $_GET['vista'] ?? 'inicio';
$titulo = $centro->getNombre();

ob_start();
switch ($vista) {
    case 'docentes':
        $docentes = $centro->getDocentes();
        require __DIR__ . '/vistas/docentes.php';
        break;
    case 'grupo':
        $grupo = $centro->getGrupo($_GET['codigo'] ?? '');
        require __DIR__ . ($grupo ? '/vistas/grupo.php' : '/vistas/no_encontrado.php');
        break;
    case 'persona':
        $persona = $centro->buscarPorDni($_GET['dni'] ?? '');
        require __DIR__ . ($persona ? '/vistas/persona.php' : '/vistas/no_encontrado.php');
        break;
    default:
        require __DIR__ . '/vistas/inicio.php';
}
$contenido = ob_get_clean();
require __DIR__ . '/vistas/plantilla.php';
