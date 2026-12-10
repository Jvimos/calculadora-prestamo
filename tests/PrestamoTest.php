<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../clases/prestamo.php';

$pruebasEjecutadas = 0;

function comprobar(bool $condicion, string $mensaje): void
{
    global $pruebasEjecutadas;
    $pruebasEjecutadas++;

    if (!$condicion) {
        throw new RuntimeException('Falló la prueba: ' . $mensaje);
    }
}

function comprobarExcepcion(callable $accion, string $mensaje): void
{
    try {
        $accion();
    } catch (InvalidArgumentException $exception) {
        comprobar(true, $mensaje);
        return;
    }

    comprobar(false, $mensaje);
}

$prestamo = new Prestamo(2500.00, 16.00, 12);
comprobar($prestamo->calcularInteres() === 400.0, 'interés simple para 12 meses');
comprobar($prestamo->calcularTotalPagar() === 2900.0, 'total del préstamo');
comprobar($prestamo->calcularCuotaMensual() === round(2900 / 12, 2), 'cuota mensual aproximada');
comprobar($prestamo->getMonto() === 2500.0, 'getter del monto');
comprobar($prestamo->getTasaInteres() === 16.0, 'getter de la tasa');
comprobar($prestamo->getPlazo() === 12, 'getter del plazo');
comprobar($prestamo->obtenerResumen()['total'] === 2900.0, 'resumen con total calculado');

$prestamoMedioAno = new Prestamo(1000.00, 15.60, 6);
comprobar($prestamoMedioAno->calcularInteres() === 78.0, 'conversión de meses a años');

comprobarExcepcion(
    static function (): void {
        new Prestamo(0.0, 16.00, 12);
    },
    'rechaza un monto igual a cero'
);
comprobarExcepcion(
    static function (): void {
        new Prestamo(100.0, 20.0, 12);
    },
    'rechaza una tasa fuera del rango'
);
comprobarExcepcion(
    static function (): void {
        new Prestamo(100.0, 16.0, 0);
    },
    'rechaza un plazo no positivo'
);

try {
    (new Prestamo(PHP_FLOAT_MAX, 16.0, PHP_INT_MAX))->calcularInteres();
    comprobar(false, 'rechaza un cálculo fuera del rango numérico');
} catch (OverflowException $exception) {
    comprobar(true, 'rechaza un cálculo fuera del rango numérico');
}

echo 'Correcto: ' . $pruebasEjecutadas . " comprobaciones.\n";
