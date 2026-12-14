<h2>Centro <?= htmlspecialchars($centro->getCodigo()) ?> · <?= htmlspecialchars($centro->getLocalidad()) ?></h2>
<ul>
    <li>Docentes: <?= count($centro->getDocentes()) ?></li>
    <li>Grupos: <?= count($centro->getGrupos()) ?></li>
    <li>Estudiantes: <?= $centro->totalEstudiantes() ?></li>
</ul>
<form method="get">
    <input type="hidden" name="vista" value="persona">
    <label>Buscar por DNI: <input name="dni" pattern="\d{8}[A-Za-z]" required></label>
    <button>Buscar</button>
</form>
