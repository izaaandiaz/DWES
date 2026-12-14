<?php
declare(strict_types=1);
require_once __DIR__ . '/Grupo.php';

/** Centro educativo: contiene docentes y grupos. */
class CentroEducativo
{
    private string $codigo;
    private string $nombre;
    private string $localidad;
    /** @var Docente[] */
    private array $docentes = [];
    /** @var Grupo[] */
    private array $grupos = [];

    public function __construct(string $codigo, string $nombre, string $localidad)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->localidad = $localidad;
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getNombre(): string { return $this->nombre; }
    public function getLocalidad(): string { return $this->localidad; }
    public function getDocentes(): array { return $this->docentes; }
    public function getGrupos(): array { return $this->grupos; }

    public function contratar(Docente $docente): void { $this->docentes[$docente->getNrp()] = $docente; }
    public function anadirGrupo(Grupo $grupo): void { $this->grupos[$grupo->getCodigo()] = $grupo; }

    public function getGrupo(string $codigo): ?Grupo { return $this->grupos[strtoupper($codigo)] ?? null; }

    public function totalEstudiantes(): int
    {
        return array_sum(array_map(fn(Grupo $g) => count($g->getEstudiantes()), $this->grupos));
    }

    /** Busca a una persona (docente o estudiante) por su DNI. */
    public function buscarPorDni(string $dni): ?Persona
    {
        foreach ($this->docentes as $d) {
            if ($d->getDni() === strtoupper($dni)) return $d;
        }
        foreach ($this->grupos as $g) {
            foreach ($g->getEstudiantes() as $e) {
                if ($e->getDni() === strtoupper($dni)) return $e;
            }
        }
        return null;
    }
}
