<?php
declare(strict_types=1);
require_once __DIR__ . '/Categoria.php';

class Producto
{
    public const IVA_GENERAL = 21;
    public const IVA_REDUCIDO = 10;
    public const IVA_SUPERREDUCIDO = 4;

    public function __construct(
        private int $id,
        private string $nombre,
        private string $descripcion,
        private float $precio,          // sin IVA
        private Categoria $categoria,
        private int $stock = 0,
        private int $iva = self::IVA_GENERAL
    ) {
        $this->setPrecio($precio);
        $this->setStock($stock);
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getDescripcion(): string { return $this->descripcion; }
    public function getPrecio(): float { return $this->precio; }
    public function getIva(): int { return $this->iva; }
    public function getCategoria(): Categoria { return $this->categoria; }
    public function getStock(): int { return $this->stock; }

    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setDescripcion(string $d): void { $this->descripcion = $d; }
    public function setCategoria(Categoria $c): void { $this->categoria = $c; }

    public function setPrecio(float $precio): void
    {
        if ($precio < 0) throw new InvalidArgumentException("El precio no puede ser negativo");
        $this->precio = round($precio, 2);
    }

    public function setStock(int $stock): void
    {
        if ($stock < 0) throw new InvalidArgumentException("El stock no puede ser negativo");
        $this->stock = $stock;
    }

    public function getPrecioConIva(): float
    {
        return round($this->precio * (1 + $this->iva / 100), 2);
    }

    public function hayStock(int $cantidad = 1): bool { return $this->stock >= $cantidad; }

    public function reducirStock(int $cantidad): void
    {
        if (!$this->hayStock($cantidad)) {
            throw new RuntimeException("Stock insuficiente de {$this->nombre} (quedan {$this->stock})");
        }
        $this->stock -= $cantidad;
    }

    public function aumentarStock(int $cantidad): void { $this->stock += $cantidad; }
}
