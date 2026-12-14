<h2>Grupo <?= htmlspecialchars($grupo->getCodigo()) ?> – <?= htmlspecialchars($grupo->getCiclo()) ?> (<?= $grupo->getCurso() ?>º)</h2>
<p>Tutor/a: <?= $grupo->getTutor() ? htmlspecialchars($grupo->getTutor()->getNombreCompleto()) : '—' ?></p>
<h3>Módulos</h3>
<ul>
    <?php foreach ($grupo->getModulos() as $m): ?>
        <li><?= htmlspecialchars("{$m->getCodigo()} – {$m->getNombre()} ({$m->getHorasSemanales()} h/sem)") ?>
            · <?= $m->getDocente() ? htmlspecialchars($m->getDocente()->getNombreCompleto()) : 'sin docente' ?></li>
    <?php endforeach; ?>
</ul>
<h3>Estudiantes</h3>
<table>
    <tr><th>NIA</th><th>Nombre</th><?php foreach ($grupo->getModulos() as $m): ?><th><?= $m->getCodigo() ?></th><?php endforeach; ?><th>Media</th></tr>
    <?php foreach ($grupo->getEstudiantes() as $e): ?>
        <tr>
            <td><?= htmlspecialchars($e->getNia()) ?></td>
            <td><a href="?vista=persona&dni=<?= $e->getDni() ?>"><?= htmlspecialchars($e->getNombreCompleto()) ?></a></td>
            <?php foreach ($e->getNotas() as $nota): ?><td><?= $nota ?? '—' ?></td><?php endforeach; ?>
            <td><strong><?= $e->getNotaMedia() ?? '—' ?></strong></td>
        </tr>
    <?php endforeach; ?>
</table>
<p>Nota media del grupo: <strong><?= $grupo->getNotaMediaGrupo() ?? '—' ?></strong></p>
