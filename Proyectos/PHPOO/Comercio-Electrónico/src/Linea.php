<?php
declare(strict_types=1);
require_once __DIR__ . '/Producto.php';

/** Línea de carrito o de pedido: producto, cantidad y precio unitario congelado. */
class Linea
{
    private float $precioUnitario; // sin IVA
    private int $iva;

    public function __construct(private Producto $producto, private int $cantidad)
    {
        $this->setCantidad($cantidad);
        $this->precioUnitario = $producto->getPrecio();
        $this->iva = $producto->getIva();
    }

    public function getProducto(): Producto { return $this->producto; }
    public function getCantidad(): int { return $this->cantidad; }
    public function getPrecioUnitario(): float { return $this->precioUnitario; }
    public function getTipoIva(): int { return $this->iva; }

    public function setCantidad(int $cantidad): void
    {
        if ($cantidad < 1) throw new InvalidArgumentException("La cantidad debe ser al menos 1");
        $this->cantidad = $cantidad;
    }

    public function getBase(): float { return round($this->precioUnitario * $this->cantidad, 2); }
    public function getCuotaIva(): float { return round($this->getBase() * $this->iva / 100, 2); }
    public function getSubtotal(): float { return $this->getBase() + $this->getCuotaIva(); }
}
