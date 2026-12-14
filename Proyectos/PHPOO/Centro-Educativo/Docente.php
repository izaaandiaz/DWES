<?php
declare(strict_types=1);
require_once __DIR__ . '/Persona.php';

/**
 * Clase Docente: hereda de Persona y añade los datos profesionales.
 */
class Docente extends Persona
{
    private string $nrp;            // Número de Registro de Personal
    private string $especialidad;
    private string $departamento;
    private bool $tutor;
    private int $horasLectivas;
    /** @var string[] */
    private array $modulos = [];

    public function __construct(
        string $dni, string $nombre, string $primerApellido, string $segundoApellido,
        string $sexo, string $nacionalidad, string $fechaNacimiento, string $numeroSoporte,
        string $fechaValidez, string $lugarNacimiento, string $nombrePadres, string $domicilio,
        string $nrp, string $especialidad, string $departamento, bool $tutor = false, int $horasLectivas = 18
    ) {
        parent::__construct(
            $dni, $nombre, $primerApellido, $segundoApellido, $sexo, $nacionalidad,
            $fechaNacimiento, $numeroSoporte, $fechaValidez, $lugarNacimiento, $nombrePadres, $domicilio
        );
        $this->setNrp($nrp);
        $this->setEspecialidad($especialidad);
        $this->setDepartamento($departamento);
        $this->setTutor($tutor);
        $this->setHorasLectivas($horasLectivas);
    }

    public function __destruct()
    {
        echo "<p><em>El/la docente {$this->nrp} ha finalizado su relación con el centro.</em></p>";
        parent::__destruct();
    }

    // ---------- Getters ----------
    public function getNrp(): string { return $this->nrp; }
    public function getEspecialidad(): string { return $this->especialidad; }
    public function getDepartamento(): string { return $this->departamento; }
    public function isTutor(): bool { return $this->tutor; }
    public function getHorasLectivas(): int { return $this->horasLectivas; }
    public function getModulos(): array { return $this->modulos; }

    // ---------- Setters ----------
    public function setNrp(string $nrp): void { $this->nrp = strtoupper(trim($nrp)); }
    public function setEspecialidad(string $especialidad): void { $this->especialidad = trim($especialidad); }
    public function setDepartamento(string $departamento): void { $this->departamento = trim($departamento); }
    public function setTutor(bool $tutor): void { $this->tutor = $tutor; }

    public function setHorasLectivas(int $horas): void
    {
        if ($horas < 0 || $horas > 25) {
            throw new InvalidArgumentException("Horas lectivas no válidas: $horas");
        }
        $this->horasLectivas = $horas;
    }

    // ---------- Otros métodos ----------
    public function asignarModulo(string $modulo): void
    {
        if (!in_array($modulo, $this->modulos, true)) {
            $this->modulos[] = $modulo;
        }
    }

    protected function filasExtra(): array
    {
        return [
            'NRP' => $this->nrp,
            'Especialidad' => $this->especialidad,
            'Departamento' => $this->departamento,
            'Tutor/a' => $this->tutor ? 'Sí' : 'No',
            'Horas lectivas' => $this->horasLectivas,
            'Módulos' => $this->modulos ? implode(', ', $this->modulos) : '—',
        ];
    }
}
