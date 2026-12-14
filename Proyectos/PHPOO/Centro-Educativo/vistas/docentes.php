<h2>Docentes</h2>
<table>
    <tr><th>NRP</th><th>Nombre</th><th>Especialidad</th><th>Tutor/a</th><th>Módulos</th></tr>
    <?php foreach ($docentes as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d->getNrp()) ?></td>
            <td><a href="?vista=persona&dni=<?= $d->getDni() ?>"><?= htmlspecialchars($d->getNombreCompleto()) ?></a></td>
            <td><?= htmlspecialchars($d->getEspecialidad()) ?></td>
            <td><?= $d->isTutor() ? 'Sí' : 'No' ?></td>
            <td><?= htmlspecialchars(implode(', ', $d->getModulos())) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
