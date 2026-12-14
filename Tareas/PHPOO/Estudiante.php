<?php
declare(strict_types=1);
require_once __DIR__ . '/Persona.php';

/**
 * Clase Estudiante: hereda de Persona y añade los datos académicos.
 */
class Estudiante extends Persona
{
    private string $nia;       // Número de Identificación del Alumnado
    private string $ciclo;
    private int $curso;
    private string $grupo;
    /** @var array<string, float|null> asignatura => nota */
    private array $notas = [];

    public function __construct(
        string $dni, string $nombre, string $primerApellido, string $segundoApellido,
        string $sexo, string $nacionalidad, string $fechaNacimiento, string $numeroSoporte,
        string $fechaValidez, string $lugarNacimiento, string $nombrePadres, string $domicilio,
        string $nia, string $ciclo, int $curso, string $grupo
    ) {
        parent::__construct(
            $dni, $nombre, $primerApellido, $segundoApellido, $sexo, $nacionalidad,
            $fechaNacimiento, $numeroSoporte, $fechaValidez, $lugarNacimiento, $nombrePadres, $domicilio
        );
        $this->setNia($nia);
        $this->setCiclo($ciclo);
        $this->setCurso($curso);
        $this->setGrupo($grupo);
    }

    public function __destruct()
    {
        echo "<p><em>Se ha dado de baja al estudiante {$this->nia}.</em></p>";
        parent::__destruct();
    }

    // ---------- Getters ----------
    public function getNia(): string { return $this->nia; }
    public function getCiclo(): string { return $this->ciclo; }
    public function getCurso(): int { return $this->curso; }
    public function getGrupo(): string { return $this->grupo; }
    public function getNotas(): array { return $this->notas; }

    // ---------- Setters ----------
    public function setNia(string $nia): void { $this->nia = trim($nia); }
    public function setCiclo(string $ciclo): void { $this->ciclo = trim($ciclo); }

    public function setCurso(int $curso): void
    {
        if ($curso < 1 || $curso > 2) {
            throw new InvalidArgumentException("El curso debe ser 1 o 2");
        }
        $this->curso = $curso;
    }

    public function setGrupo(string $grupo): void { $this->grupo = strtoupper(trim($grupo)); }

    // ---------- Otros métodos ----------
    public function matricular(string $asignatura): void
    {
        $this->notas[$asignatura] = null;
    }

    public function setNota(string $asignatura, float $nota): void
    {
        if (!array_key_exists($asignatura, $this->notas)) {
            throw new InvalidArgumentException("No está matriculado/a en $asignatura");
        }
        if ($nota < 0 || $nota > 10) {
            throw new InvalidArgumentException("La nota debe estar entre 0 y 10");
        }
        $this->notas[$asignatura] = $nota;
    }

    public function getNotaMedia(): ?float
    {
        $calificadas = array_filter($this->notas, fn($n) => $n !== null);
        return $calificadas ? round(array_sum($calificadas) / count($calificadas), 2) : null;
    }

    protected function filasExtra(): array
    {
        return [
            'NIA' => $this->nia,
            'Ciclo / curso / grupo' => "{$this->ciclo} · {$this->curso}º · {$this->grupo}",
            'Nota media' => $this->getNotaMedia() ?? 'sin calificar',
        ];
    }
}
