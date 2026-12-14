<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 960px; margin: auto; padding: 1rem; }
        nav a { margin-right: 1rem; }
        table { border-collapse: collapse; } th, td { border: 1px solid #bbb; padding: .3rem .6rem; text-align: left; }
    </style>
</head>
<body>
<header>
    <h1><?= htmlspecialchars($titulo) ?></h1>
    <nav><a href="index.php">Inicio</a><a href="?vista=docentes">Docentes</a>
        <?php foreach ($centro->getGrupos() as $g): ?><a href="?vista=grupo&codigo=<?= $g->getCodigo() ?>">Grupo <?= $g->getCodigo() ?></a><?php endforeach; ?>
    </nav>
</header>
<main><?= $contenido ?></main>
</body>
</html>
