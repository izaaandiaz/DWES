<?php
declare(strict_types=1);
// Controlador frontal de la tienda (los datos están en memoria; en la UT6 pasarán a MySQL con PDO)
require_once __DIR__ . '/datos.php';
session_start();

$tienda = crearTienda();
$_SESSION['carrito'] ??= [];        // idProducto => cantidad
$_SESSION['pedidos'] ??= [];        // resúmenes de pedidos realizados
$mensaje = $error = null;

// Reconstruir el carrito a partir de la sesión
$carrito = new Carrito();
foreach ($_SESSION['carrito'] as $id => $cant) {
    if ($p = $tienda->getProducto((int)$id)) {
        try { $carrito->anadir($p, (int)$cant); } catch (RuntimeException) {}
    }
}
$usuario = isset($_SESSION['email']) ? $tienda->login($_SESSION['email'], $_SESSION['pw']) : null;

$accion = $_POST['accion'] ?? null;
try {
    switch ($accion) {
        case 'anadir':
            $p = $tienda->getProducto((int)$_POST['id']) ?? throw new RuntimeException("Producto inexistente");
            $carrito->anadir($p, max(1, (int)($_POST['cantidad'] ?? 1)));
            $mensaje = "Añadido: {$p->getNombre()}";
            break;
        case 'quitar':
            $carrito->quitar((int)$_POST['id']);
            break;
        case 'login':
            $usuario = $tienda->login($_POST['email'] ?? '', $_POST['password'] ?? '') ?? throw new RuntimeException("Credenciales incorrectas");
            session_regenerate_id(true);
            $_SESSION['email'] = $usuario->getEmail();
            $_SESSION['pw'] = $_POST['password']; // solo para la demo en memoria; con BD se guardaría el id del usuario
            $mensaje = "Hola, {$usuario->getNombre()}";
            break;
        case 'logout':
            session_destroy();
            header('Location: index.php');
            exit;
        case 'comprar':
            if (!$usuario instanceof Cliente) throw new RuntimeException("Inicia sesión como cliente para comprar");
            $pedido = $tienda->realizarPedido($usuario, $carrito, trim($_POST['cupon'] ?? '') ?: null);
            $_SESSION['pedidos'][] = sprintf('Pedido de %s – %d líneas – total %.2f € (%s)', $pedido->getFecha()->format('d/m/Y H:i'),
                count($pedido->getLineas()), $pedido->getTotal(), $pedido->getEstado()->value);
            $mensaje = sprintf("Pedido realizado. Total: %.2f €", $pedido->getTotal());
            break;
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

// Guardar el carrito en la sesión
$_SESSION['carrito'] = [];
foreach ($carrito->getLineas() as $l) $_SESSION['carrito'][$l->getProducto()->getId()] = $l->getCantidad();

$categoria = isset($_GET['cat']) ? (int)$_GET['cat'] : null;
$e = fn($s) => htmlspecialchars((string)$s);
$eur = fn(float $n) => number_format($n, 2, ',', '.') . ' €';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($tienda->getNombre()) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6f8; }
        header { background: #1e3a5f; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fff; }
        main { display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; padding: 1.5rem 2rem; }
        .productos { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; }
        .card, aside { background: #fff; border-radius: 10px; padding: 1rem; box-shadow: 0 1px 3px #0002; }
        .precio { font-size: 1.3rem; font-weight: bold; color: #1e3a5f; }
        .msg { background: #d4edda; padding: .6rem 2rem; } .err { background: #f8d7da; padding: .6rem 2rem; }
        table { width: 100%; border-collapse: collapse; font-size: .9rem; } td { padding: .25rem 0; }
        button { background: #ff7a00; color: #fff; border: 0; padding: .4rem .8rem; border-radius: 6px; cursor: pointer; }
        input { padding: .3rem; }
        @media (max-width: 760px) { main { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<header>
    <h1><?= $e($tienda->getNombre()) ?></h1>
    <nav>
        <a href="index.php">Todo</a>
        <?php foreach ($tienda->getCategorias() as $c): ?> · <a href="?cat=<?= $c->getId() ?>"><?= $e($c->getNombre()) ?></a><?php endforeach; ?>
    </nav>
    <div>🛒 <?= count($carrito) ?></div>
</header>
<?php if ($mensaje): ?><div class="msg"><?= $e($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="err"><?= $e($error) ?></div><?php endif; ?>
<main>
    <section class="productos">
        <?php foreach ($tienda->getProductos($categoria) as $p): ?>
            <article class="card">
                <small><?= $e($p->getCategoria()->getNombre()) ?></small>
                <h3><?= $e($p->getNombre()) ?></h3>
                <p><?= $e($p->getDescripcion()) ?></p>
                <p class="precio"><?= $eur($p->getPrecioConIva()) ?></p>
                <p><small>IVA <?= $p->getIva() ?> % incluido · Stock: <?= $p->getStock() ?></small></p>
                <form method="post">
                    <input type="hidden" name="accion" value="anadir"><input type="hidden" name="id" value="<?= $p->getId() ?>">
                    <input type="number" name="cantidad" value="1" min="1" max="<?= $p->getStock() ?>" style="width:4rem">
                    <button <?= $p->hayStock() ? '' : 'disabled' ?>>Añadir</button>
                </form>
            </article>
        <?php endforeach; ?>
    </section>
    <aside>
        <h2>Carrito</h2>
        <?php if ($carrito->estaVacio()): ?><p>Vacío</p><?php else: ?>
            <table>
                <?php foreach ($carrito->getLineas() as $l): ?>
                    <tr><td><?= $l->getCantidad() ?> × <?= $e($l->getProducto()->getNombre()) ?></td>
                        <td align="right"><?= $eur($l->getSubtotal()) ?></td>
                        <td><form method="post"><input type="hidden" name="accion" value="quitar"><input type="hidden" name="id" value="<?= $l->getProducto()->getId() ?>"><button title="Quitar">✕</button></form></td></tr>
                <?php endforeach; ?>
                <tr><th align="left">Total</th><th align="right"><?= $eur($carrito->getTotal()) ?></th></tr>
            </table>
            <form method="post">
                <input type="hidden" name="accion" value="comprar">
                <p><input name="cupon" placeholder="Cupón (prueba: DWES10)"></p>
                <button>Realizar pedido</button>
            </form>
        <?php endif; ?>
        <hr>
        <?php if ($usuario): ?>
            <p>Sesión: <strong><?= $e($usuario->getNombre()) ?></strong> (<?= $usuario->getRol() ?>)</p>
            <form method="post"><input type="hidden" name="accion" value="logout"><button>Cerrar sesión</button></form>
            <?php if ($_SESSION['pedidos']): ?><h3>Mis pedidos</h3><ul><?php foreach ($_SESSION['pedidos'] as $r): ?><li><?= $e($r) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php else: ?>
            <h3>Iniciar sesión</h3>
            <form method="post">
                <input type="hidden" name="accion" value="login">
                <p><input type="email" name="email" placeholder="cliente@ejemplo.com" required></p>
                <p><input type="password" name="password" placeholder="cliente1234" required></p>
                <button>Entrar</button>
            </form>
        <?php endif; ?>
    </aside>
</main>
</body>
</html>
