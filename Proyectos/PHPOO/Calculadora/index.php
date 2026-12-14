<?php
declare(strict_types=1);
require_once __DIR__ . '/src/CalculadoraCientifica.php';

session_start();
$modo = ($_GET['modo'] ?? 'estandar') === 'cientifica' ? 'cientifica' : 'estandar';
$calc = $modo === 'cientifica' ? new CalculadoraCientifica() : new Calculadora();
$_SESSION['historial'] ??= [];

$a = $_POST['a'] ?? '';
$b = $_POST['b'] ?? '';
$resultado = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    $num = fn($v) => match (trim((string)$v)) { 'π', 'pi' => (string)CalculadoraCientifica::PI, 'e' => (string)CalculadoraCientifica::E, default => trim((string)$v) };
    try {
        if (!is_numeric($num($a)) || ($b !== '' && !is_numeric($num($b)))) {
            throw new InvalidArgumentException("Introduce números válidos (puedes usar π y e)");
        }
        $resultado = $calc->calcular($op, (float)$num($a), $b === '' ? null : (float)$num($b));
        $_SESSION['historial'] = array_slice(array_merge($calc->getHistorial(), $_SESSION['historial']), 0, 10);
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
if (isset($_GET['borrar'])) $_SESSION['historial'] = [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
    <style>
        body { font-family: system-ui, sans-serif; display: flex; gap: 2rem; justify-content: center; padding: 2rem; background: #f1f3f6; }
        .calc { background: #263238; color: #fff; padding: 1.5rem; border-radius: 12px; width: 340px; }
        .calc input { width: 100%; box-sizing: border-box; font-size: 1.3rem; padding: .5rem; margin-bottom: .5rem; border-radius: 6px; border: 0; }
        .ops { display: grid; grid-template-columns: repeat(4, 1fr); gap: .4rem; }
        .ops button { padding: .7rem 0; font-size: 1.1rem; border: 0; border-radius: 6px; background: #ff9800; color: #fff; cursor: pointer; }
        .ops button.u { background: #546e7a; }
        .res { font-size: 1.6rem; text-align: right; margin: .8rem 0; min-height: 2rem; word-break: break-all; }
        .err { color: #ff8a80; font-size: 1rem; }
        nav a { color: #90caf9; margin-right: 1rem; }
        aside { background: #fff; padding: 1rem 1.5rem; border-radius: 12px; min-width: 240px; }
    </style>
</head>
<body>
<div class="calc">
    <nav><a href="?modo=estandar">Estándar</a><a href="?modo=cientifica">Científica</a></nav>
    <h2>Calculadora <?= $modo === 'cientifica' ? 'científica' : 'estándar' ?></h2>
    <div class="res">
        <?php if ($error): ?><span class="err"><?= htmlspecialchars($error) ?></span>
        <?php elseif ($resultado !== null): ?><?= round($resultado, 10) ?><?php endif; ?>
    </div>
    <form method="post" action="?modo=<?= $modo ?>">
        <input name="a" placeholder="Número A" value="<?= htmlspecialchars((string)$a) ?>" required>
        <input name="b" placeholder="Número B (solo operaciones de 2 operandos)" value="<?= htmlspecialchars((string)$b) ?>">
        <div class="ops">
            <?php foreach ($calc->operaciones() as $simbolo => [$metodo, $n]): ?>
                <button name="op" value="<?= $simbolo ?>" class="<?= $n === 1 ? 'u' : '' ?>" title="<?= $metodo ?>"><?= $simbolo ?></button>
            <?php endforeach; ?>
        </div>
    </form>
    <?php if ($modo === 'cientifica'): ?><p><small>Constantes: π = <?= CalculadoraCientifica::PI ?>, e = <?= CalculadoraCientifica::E ?>. Los ángulos van en grados.</small></p><?php endif; ?>
</div>
<aside>
    <h3>Historial</h3>
    <ol><?php foreach ($_SESSION['historial'] as $linea): ?><li><?= htmlspecialchars($linea) ?></li><?php endforeach; ?></ol>
    <a href="?modo=<?= $modo ?>&borrar=1">Borrar historial</a>
</aside>
</body>
</html>
