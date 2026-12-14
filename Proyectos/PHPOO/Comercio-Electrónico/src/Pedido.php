<?php
declare(strict_types=1);
require_once __DIR__ . '/Linea.php';
require_once __DIR__ . '/EstadoPedido.php';
require_once __DIR__ . '/Cupon.php';
require_once __DIR__ . '/Cliente.php';

class Pedido
{
    private static int $contador = 0;
    private int $id;
    private DateTimeImmutable $fecha;
    private EstadoPedido $estado = EstadoPedido::PENDIENTE;
    /** @var Linea[] */
    private array $lineas;

    public function __construct(private Cliente $cliente, array $lineas, private string $direccionEnvio, private ?Cupon $cupon = null)
    {
        if (!$lineas) throw new InvalidArgumentException("Un pedido necesita al menos una línea");
        if ($cupon && !$cupon->esValido()) throw new InvalidArgumentException("El cupón {$cupon->getCodigo()} ha caducado");
        $this->id = ++self::$contador;
        $this->fecha = new DateTimeImmutable();
        $this->lineas = $lineas;
    }

    public function getId(): int { return $this->id; }
    public function getCliente(): Cliente { return $this->cliente; }
    public function getFecha(): DateTimeImmutable { return $this->fecha; }
    public function getEstado(): EstadoPedido { return $this->estado; }
    public function getLineas(): array { return $this->lineas; }
    public function getDireccionEnvio(): string { return $this->direccionEnvio; }
    public function getCupon(): ?Cupon { return $this->cupon; }

    public function getBase(): float { return round(array_sum(array_map(fn(Linea $l) => $l->getBase(), $this->lineas)), 2); }
    public function getIva(): float { return round(array_sum(array_map(fn(Linea $l) => $l->getCuotaIva(), $this->lineas)), 2); }
    public function getDescuento(): float { return $this->cupon ? round(($this->getBase() + $this->getIva()) * $this->cupon->getPorcentaje() / 100, 2) : 0.0; }
    public function getTotal(): float { return round($this->getBase() + $this->getIva() - $this->getDescuento(), 2); }

    public function cambiarEstado(EstadoPedido $nuevo): void
    {
        if (!$this->estado->puedePasarA($nuevo)) {
            throw new LogicException("No se puede pasar de '{$this->estado->value}' a '{$nuevo->value}'");
        }
        if ($nuevo === EstadoPedido::CANCELADO) {
            foreach ($this->lineas as $l) $l->getProducto()->aumentarStock($l->getCantidad()); // devolver stock
        }
        $this->estado = $nuevo;
    }
}
