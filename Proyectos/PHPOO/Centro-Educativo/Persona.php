<?php
declare(strict_types=1);

/**
 * Clase Persona basada en los campos del DNI español.
 *
 * Anverso: primer apellido, segundo apellido, nombre, sexo, nacionalidad,
 *          fecha de nacimiento, número de soporte (IDESP), fecha de validez, número DNI.
 * Reverso: lugar de nacimiento, provincia/país, nombre de los padres, domicilio,
 *          localidad y provincia del domicilio.
 */
class Persona
{
    private string $dni;
    private string $nombre;
    private string $primerApellido;
    private string $segundoApellido;
    private string $sexo;
    private string $nacionalidad;
    private DateTime $fechaNacimiento;
    private string $numeroSoporte;
    private DateTime $fechaValidez;
    private string $lugarNacimiento;
    private string $nombrePadres;
    private string $domicilio;

    public function __construct(
        string $dni,
        string $nombre,
        string $primerApellido,
        string $segundoApellido,
        string $sexo,
        string $nacionalidad,
        string $fechaNacimiento,
        string $numeroSoporte,
        string $fechaValidez,
        string $lugarNacimiento,
        string $nombrePadres,
        string $domicilio
    ) {
        $this->setDni($dni);
        $this->setNombre($nombre);
        $this->setPrimerApellido($primerApellido);
        $this->setSegundoApellido($segundoApellido);
        $this->setSexo($sexo);
        $this->setNacionalidad($nacionalidad);
        $this->setFechaNacimiento($fechaNacimiento);
        $this->setNumeroSoporte($numeroSoporte);
        $this->setFechaValidez($fechaValidez);
        $this->setLugarNacimiento($lugarNacimiento);
        $this->setNombrePadres($nombrePadres);
        $this->setDomicilio($domicilio);
    }

    public function __destruct()
    {
        echo "<p><em>Se ha destruido el objeto " . static::class . " de {$this->getNombreCompleto()}.</em></p>";
    }

    // ---------- Getters ----------
    public function getDni(): string { return $this->dni; }
    public function getNombre(): string { return $this->nombre; }
    public function getPrimerApellido(): string { return $this->primerApellido; }
    public function getSegundoApellido(): string { return $this->segundoApellido; }
    public function getSexo(): string { return $this->sexo; }
    public function getNacionalidad(): string { return $this->nacionalidad; }
    public function getFechaNacimiento(): DateTime { return $this->fechaNacimiento; }
    public function getNumeroSoporte(): string { return $this->numeroSoporte; }
    public function getFechaValidez(): DateTime { return $this->fechaValidez; }
    public function getLugarNacimiento(): string { return $this->lugarNacimiento; }
    public function getNombrePadres(): string { return $this->nombrePadres; }
    public function getDomicilio(): string { return $this->domicilio; }

    // ---------- Setters ----------
    public function setDni(string $dni): void
    {
        $dni = strtoupper(trim($dni));
        if (!self::validarDni($dni)) {
            throw new InvalidArgumentException("DNI no válido: $dni");
        }
        $this->dni = $dni;
    }

    public function setNombre(string $nombre): void { $this->nombre = trim($nombre); }
    public function setPrimerApellido(string $apellido): void { $this->primerApellido = trim($apellido); }
    public function setSegundoApellido(string $apellido): void { $this->segundoApellido = trim($apellido); }

    public function setSexo(string $sexo): void
    {
        $sexo = strtoupper(trim($sexo));
        if (!in_array($sexo, ['M', 'F', 'X'], true)) {
            throw new InvalidArgumentException("Sexo no válido (M, F o X): $sexo");
        }
        $this->sexo = $sexo;
    }

    public function setNacionalidad(string $nacionalidad): void { $this->nacionalidad = strtoupper(trim($nacionalidad)); }
    public function setFechaNacimiento(string $fecha): void { $this->fechaNacimiento = new DateTime($fecha); }
    public function setNumeroSoporte(string $numero): void { $this->numeroSoporte = strtoupper(trim($numero)); }
    public function setFechaValidez(string $fecha): void { $this->fechaValidez = new DateTime($fecha); }
    public function setLugarNacimiento(string $lugar): void { $this->lugarNacimiento = trim($lugar); }
    public function setNombrePadres(string $padres): void { $this->nombrePadres = trim($padres); }
    public function setDomicilio(string $domicilio): void { $this->domicilio = trim($domicilio); }

    // ---------- Otros métodos ----------
    public static function validarDni(string $dni): bool
    {
        if (!preg_match('/^(\d{8})([A-Z])$/', $dni, $m)) {
            return false;
        }
        $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
        return $letras[(int)$m[1] % 23] === $m[2];
    }

    public function getNombreCompleto(): string
    {
        return "{$this->nombre} {$this->primerApellido} {$this->segundoApellido}";
    }

    public function getEdad(): int
    {
        return $this->fechaNacimiento->diff(new DateTime())->y;
    }

    public function dniCaducado(): bool
    {
        return $this->fechaValidez < new DateTime();
    }

    public function __toString(): string
    {
        $filas = [
            'DNI' => $this->dni,
            'Nombre' => $this->nombre,
            'Primer apellido' => $this->primerApellido,
            'Segundo apellido' => $this->segundoApellido,
            'Sexo' => $this->sexo,
            'Nacionalidad' => $this->nacionalidad,
            'Fecha de nacimiento' => $this->fechaNacimiento->format('d/m/Y') . " ({$this->getEdad()} años)",
            'Número de soporte' => $this->numeroSoporte,
            'Válido hasta' => $this->fechaValidez->format('d/m/Y') . ($this->dniCaducado() ? ' (CADUCADO)' : ''),
            'Lugar de nacimiento' => $this->lugarNacimiento,
            'Hijo/a de' => $this->nombrePadres,
            'Domicilio' => $this->domicilio,
        ];
        $html = "<table border='1' cellpadding='4'>";
        foreach ($this->filasExtra() + $filas as $campo => $valor) {
            $html .= "<tr><th align='left'>$campo</th><td>" . htmlspecialchars((string)$valor) . "</td></tr>";
        }
        return $html . "</table>";
    }

    /** Las clases hijas pueden añadir filas a la tabla de __toString(). */
    protected function filasExtra(): array
    {
        return [];
    }
}
