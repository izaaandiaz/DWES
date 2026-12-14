<?php
declare(strict_types=1);
// Prueba por consola de las clases: php prueba.php
require_once __DIR__ . '/datos.php';

$t = crearTienda();
$cliente = $t->login('cliente@ejemplo.com', 'cliente1234');
echo "Login: ", $cliente?->getNombre(), " (", $cliente?->getRol(), ")\n";
echo "Login incorrecto: ", var_export($t->login('cliente@ejemplo.com', 'mala'), true), "\n";

$carrito = new Carrito();
$carrito->anadir($t->getProducto(1), 1);
$carrito->anadir($t->getProducto(2), 2);
$carrito->anadir($t->getProducto(4), 1);
printf("Carrito: %d artículos, total %.2f €\n", count($carrito), $carrito->getTotal());

try { $carrito->anadir($t->getProducto(5), 10); } catch (RuntimeException $e) { echo "Control de stock: ", $e->getMessage(), "\n"; }

$pedido = $t->realizarPedido($cliente, $carrito, 'dwes10');
printf("Pedido %d: base %.2f + IVA %.2f - dto %.2f = %.2f € [%s]\n", $pedido->getId(), $pedido->getBase(), $pedido->getIva(), $pedido->getDescuento(), $pedido->getTotal(), $pedido->getEstado()->value);
echo "Stock portátil tras la compra: ", $t->getProducto(1)->getStock(), "\n";
echo "Carrito vacío tras comprar: ", var_export($carrito->estaVacio(), true), "\n";

$pedido->cambiarEstado(EstadoPedido::PAGADO);
try { $pedido->cambiarEstado(EstadoPedido::ENTREGADO); } catch (LogicException $e) { echo "Flujo de estados: ", $e->getMessage(), "\n"; }
$pedido->cambiarEstado(EstadoPedido::CANCELADO);
echo "Estado: ", $pedido->getEstado()->value, " · stock portátil devuelto: ", $t->getProducto(1)->getStock(), "\n";
