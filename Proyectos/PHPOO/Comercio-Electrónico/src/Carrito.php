<?php
declare(strict_types=1);
require_once __DIR__ . '/Linea.php';

class Carrito implements Countable
{
    /** @var array<int, Linea> idProducto => línea */
    private array $lineas = [];

    public function anadir(Producto $producto, int $cantidad = 1): void
    {
        $id = $producto->getId();
        $nueva = isset($this->lineas[$id]) ? $this->lineas[$id]->getCantidad() + $cantidad : $cantidad;
        if (!$producto->hayStock($nueva)) {
            throw new RuntimeException("Solo quedan {$producto->getStock()} unidades de {$producto->getNombre()}");
        }
        $this->lineas[$id] = new Linea($producto, $nueva);
    }

    public function cambiarCantidad(int $idProducto, int $cantidad): void
    {
        if (!isset($this->lineas[$idProducto])) return;
        if ($cantidad <= 0) { $this->quitar($idProducto); return; }
        $this->lineas[$idProducto]->setCantidad($cantidad);
    }

    public function quitar(int $idProducto): void { unset($this->lineas[$idProducto]); }
    public function vaciar(): void { $this->lineas = []; }
    public function getLineas(): array { return array_values($this->lineas); }
    public function estaVacio(): bool { return !$this->lineas; }
    public function count(): int { return array_sum(array_map(fn(Linea $l) => $l->getCantidad(), $this->lineas)); }

    public function getTotal(): float
    {
        return round(array_sum(array_map(fn(Linea $l) => $l->getSubtotal(), $this->lineas)), 2);
    }
}
