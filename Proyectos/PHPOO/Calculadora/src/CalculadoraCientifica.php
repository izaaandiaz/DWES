<?php
declare(strict_types=1);
require_once __DIR__ . '/Calculadora.php';

/** Calculadora científica: hereda la estándar y añade operaciones y constantes. */
class CalculadoraCientifica extends Calculadora
{
    public const PI = 3.141592653589793;
    public const E = 2.718281828459045;

    public function modulo(float $a, float $b): float
    {
        if ($b == 0) throw new DivisionByZeroError("Módulo entre 0");
        return $this->registrar("$a mod $b", fmod($a, $b));
    }

    public function potencia(float $a, float $b): float { return $this->registrar("$a ^ $b", $a ** $b); }

    public function raiz(float $a): float
    {
        if ($a < 0) throw new InvalidArgumentException("No existe la raíz cuadrada real de un negativo");
        return $this->registrar("√$a", sqrt($a));
    }

    public function ln(float $a): float
    {
        if ($a <= 0) throw new InvalidArgumentException("El logaritmo solo existe para números positivos");
        return $this->registrar("ln($a)", log($a));
    }

    public function log10(float $a): float
    {
        if ($a <= 0) throw new InvalidArgumentException("El logaritmo solo existe para números positivos");
        return $this->registrar("log($a)", log10($a));
    }

    public function exponencial(float $a): float { return $this->registrar("e^$a", self::E ** $a); }
    public function seno(float $grados): float { return $this->registrar("sen({$grados}°)", sin($grados * self::PI / 180)); }
    public function coseno(float $grados): float { return $this->registrar("cos({$grados}°)", cos($grados * self::PI / 180)); }
    public function tangente(float $grados): float { return $this->registrar("tan({$grados}°)", tan($grados * self::PI / 180)); }

    public function factorial(float $n): float
    {
        if ($n < 0 || floor($n) != $n || $n > 170) {
            throw new InvalidArgumentException("El factorial necesita un entero entre 0 y 170");
        }
        return $this->registrar("$n!", $n == 0 ? 1 : array_product(range(1, (int)$n)));
    }

    public function operaciones(): array
    {
        return parent::operaciones() + [
            'mod' => ['modulo', 2], 'xʸ' => ['potencia', 2], '√' => ['raiz', 1], 'ln' => ['ln', 1],
            'log' => ['log10', 1], 'eˣ' => ['exponencial', 1], 'sen' => ['seno', 1], 'cos' => ['coseno', 1],
            'tan' => ['tangente', 1], 'n!' => ['factorial', 1],
        ];
    }
}
