<?php
declare(strict_types=1);
require_once __DIR__ . '/Estudiante.php';
require_once __DIR__ . '/Docente.php';
require_once __DIR__ . '/Modulo.php';

/** Grupo de un ciclo formativo (p. ej. 2DAW). */
class Grupo
{
    private string $codigo;
    private string $ciclo;
    private int $curso;
    private ?Docente $tutor = null;
    /** @var Estudiante[] */
    private array $estudiantes = [];
    /** @var Modulo[] */
    private array $modulos = [];

    public function __construct(string $codigo, string $ciclo, int $curso)
    {
        $this->codigo = strtoupper($codigo);
        $this->ciclo = $ciclo;
        $this->curso = $curso;
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getCiclo(): string { return $this->ciclo; }
    public function getCurso(): int { return $this->curso; }
    public function getTutor(): ?Docente { return $this->tutor; }
    public function getEstudiantes(): array { return $this->estudiantes; }
    public function getModulos(): array { return $this->modulos; }

    public function setTutor(Docente $docente): void
    {
        $this->tutor = $docente;
        $docente->setTutor(true);
    }

    public function anadirModulo(Modulo $modulo): void
    {
        $this->modulos[$modulo->getCodigo()] = $modulo;
        foreach ($this->estudiantes as $e) {
            $e->matricular($modulo->getCodigo());
        }
    }

    public function matricular(Estudiante $estudiante): void
    {
        $this->estudiantes[$estudiante->getNia()] = $estudiante;
        $estudiante->setGrupo($this->codigo);
        foreach ($this->modulos as $codigo => $m) {
            $estudiante->matricular($codigo);
        }
    }

    public function darDeBaja(string $nia): void
    {
        unset($this->estudiantes[$nia]);
    }

    public function getNotaMediaGrupo(): ?float
    {
        $medias = array_filter(array_map(fn(Estudiante $e) => $e->getNotaMedia(), $this->estudiantes), fn($m) => $m !== null);
        return $medias ? round(array_sum($medias) / count($medias), 2) : null;
    }
}
