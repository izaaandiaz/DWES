<?php
declare(strict_types=1);

class Cupon
{
    private DateTimeImmutable $caducidad;

    public function __construct(private string $codigo, private int $porcentaje, string $caducidad)
    {
        if ($porcentaje < 1 || $porcentaje > 100) throw new InvalidArgumentException("Porcentaje no válido");
        $this->codigo = strtoupper($codigo);
        $this->caducidad = new DateTimeImmutable($caducidad);
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getPorcentaje(): int { return $this->porcentaje; }
    public function esValido(?DateTimeInterface $fecha = null): bool { return ($fecha ?? new DateTimeImmutable()) <= $this->caducidad; }
}
