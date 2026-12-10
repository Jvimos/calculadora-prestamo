<?php
declare(strict_types=1);

final class Prestamo
{
    public const TASA_MINIMA = 0.0;
    public const TASA_MAXIMA = 100.0;

    private float $monto;
    private float $tasaInteres;
    private int $plazo;

    public function __construct(float $monto, float $tasaInteres, int $plazo)
    {
        if (!is_finite($monto) || $monto <= 0) {
            throw new InvalidArgumentException('El monto debe ser un valor finito mayor que cero.');
        }

        if (!is_finite($tasaInteres) || $tasaInteres <= self::TASA_MINIMA || $tasaInteres > self::TASA_MAXIMA) {
            throw new InvalidArgumentException('La tasa anual debe ser mayor que 0 % y no superar el 100 %.');
        }

        if ($plazo <= 0) {
            throw new InvalidArgumentException('El plazo debe ser un número entero de meses mayor que cero.');
        }

        $this->monto = $monto;
        $this->tasaInteres = $tasaInteres;
        $this->plazo = $plazo;
    }

    public function calcularInteres(): float
    {
        $interes = $this->monto * ($this->tasaInteres / 100) * ($this->plazo / 12);

        if (!is_finite($interes)) {
            throw new OverflowException('El interés calculado está fuera del rango permitido.');
        }

        return round($interes, 2);
    }

    public function calcularTotalPagar(): float
    {
        $total = $this->monto + $this->calcularInteres();

        if (!is_finite($total)) {
            throw new OverflowException('El total calculado está fuera del rango permitido.');
        }

        return round($total, 2);
    }

    public function calcularCuotaMensual(): float
    {
        return round($this->calcularTotalPagar() / $this->plazo, 2);
    }

    /**
     * @return array{monto: float, tasaInteres: float, plazo: int, interes: float, total: float, cuotaMensual: float}
     */
    public function obtenerResumen(): array
    {
        return [
            'monto' => $this->monto,
            'tasaInteres' => $this->tasaInteres,
            'plazo' => $this->plazo,
            'interes' => $this->calcularInteres(),
            'total' => $this->calcularTotalPagar(),
            'cuotaMensual' => $this->calcularCuotaMensual(),
        ];
    }

    public function getMonto(): float
    {
        return $this->monto;
    }

    public function getTasaInteres(): float
    {
        return $this->tasaInteres;
    }

    public function getPlazo(): int
    {
        return $this->plazo;
    }
}