<?php
declare(strict_types=1);

/** Módulo profesional (asignatura) de un ciclo formativo. */
class Modulo
{
    private string $codigo;
    private string $nombre;
    private int $horasSemanales;
    private ?Docente $docente = null;

    public function __construct(string $codigo, string $nombre, int $horasSemanales)
    {
        $this->codigo = strtoupper($codigo);
        $this->nombre = $nombre;
        $this->horasSemanales = $horasSemanales;
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getNombre(): string { return $this->nombre; }
    public function getHorasSemanales(): int { return $this->horasSemanales; }
    public function getDocente(): ?Docente { return $this->docente; }

    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setHorasSemanales(int $horas): void { $this->horasSemanales = $horas; }

    public function asignarDocente(Docente $docente): void
    {
        $this->docente = $docente;
        $docente->asignarModulo($this->nombre);
    }
}
