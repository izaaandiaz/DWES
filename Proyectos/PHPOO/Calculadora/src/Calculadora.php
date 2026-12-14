<?php
declare(strict_types=1);

/** Calculadora estándar: suma, resta, multiplicación y división. */
class Calculadora
{
    /** @var string[] historial de operaciones realizadas */
    protected array $historial = [];

    public function sumar(float $a, float $b): float { return $this->registrar("$a + $b", $a + $b); }
    public function restar(float $a, float $b): float { return $this->registrar("$a - $b", $a - $b); }
    public function multiplicar(float $a, float $b): float { return $this->registrar("$a × $b", $a * $b); }

    public function dividir(float $a, float $b): float
    {
        if ($b == 0) {
            throw new DivisionByZeroError("No se puede dividir entre 0");
        }
        return $this->registrar("$a ÷ $b", $a / $b);
    }

    /** Operaciones disponibles: símbolo => [método, nº de operandos]. */
    public function operaciones(): array
    {
        return ['+' => ['sumar', 2], '-' => ['restar', 2], '×' => ['multiplicar', 2], '÷' => ['dividir', 2]];
    }

    public function calcular(string $op, float $a, ?float $b = null): float
    {
        $ops = $this->operaciones();
        if (!isset($ops[$op])) {
            throw new InvalidArgumentException("Operación no soportada: $op");
        }
        [$metodo, $n] = $ops[$op];
        if ($n === 2 && $b === null) {
            throw new InvalidArgumentException("La operación $op necesita dos operandos");
        }
        return $n === 2 ? $this->$metodo($a, $b) : $this->$metodo($a);
    }

    public function getHistorial(): array { return $this->historial; }

    protected function registrar(string $expresion, float $resultado): float
    {
        $this->historial[] = "$expresion = " . round($resultado, 10);
        return $resultado;
    }
}
