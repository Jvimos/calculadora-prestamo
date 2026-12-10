<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/clases/prestamo.php';

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function obtenerCampoPost(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';

    return is_string($valor) ? trim($valor) : '';
}

$campos = [
    'monto' => '',
    'tasaInteres' => '16.00',
    'plazo' => '12',
];
$errores = [];
$resumen = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($campos) as $nombre) {
        $campos[$nombre] = obtenerCampoPost($nombre);
    }

    $tokenRecibido = $_POST['csrf_token'] ?? '';
    if (!is_string($tokenRecibido) || !hash_equals($_SESSION['csrf_token'], $tokenRecibido)) {
        $errores[] = 'La sesión del formulario expiró. Recarga la página e inténtalo nuevamente.';
    } else {
        $montoIngresado = obtenerCampoPost('monto');
        $tasaIngresada = obtenerCampoPost('tasaInteres');
        $plazoIngresado = obtenerCampoPost('plazo');
        $montoValido = null;
        $tasaValida = null;
        $plazoValido = null;

        if ($montoIngresado === '' || !is_numeric($montoIngresado)) {
            $errores[] = 'Ingresa un monto numérico mayor que cero.';
        } else {
            $montoValido = (float) $montoIngresado;
            if (!is_finite($montoValido) || $montoValido <= 0) {
                $errores[] = 'El monto debe ser un valor finito mayor que cero.';
            }
        }

        if ($tasaIngresada === '' || !is_numeric($tasaIngresada)) {
            $errores[] = 'Ingresa una tasa de interés anual válida.';
        } else {
            $tasaValida = (float) $tasaIngresada;
            if (!is_finite($tasaValida) || $tasaValida < Prestamo::TASA_MINIMA || $tasaValida > Prestamo::TASA_MAXIMA) {
                $errores[] = 'La tasa anual debe estar entre 15.60 % y 16.77 %.';
            }
        }

        if ($plazoIngresado === '' || !preg_match('/\A[0-9]+\z/', $plazoIngresado)) {
            $errores[] = 'El plazo debe ser un número entero de meses mayor que cero.';
        } else {
            $plazoValidado = filter_var(
                $plazoIngresado,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );
            if ($plazoValidado === false) {
                $errores[] = 'El plazo debe ser un número entero de meses mayor que cero.';
            } else {
                $plazoValido = $plazoValidado;
            }
        }

        if ($errores === [] && $montoValido !== null && $tasaValida !== null && $plazoValido !== null) {
            try {
                $prestamo = new Prestamo($montoValido, $tasaValida, $plazoValido);
                $resumen = $prestamo->obtenerResumen();
            } catch (InvalidArgumentException $exception) {
                $errores[] = $exception->getMessage();
            } catch (OverflowException $exception) {
                $errores[] = 'Los valores ingresados son demasiado grandes para realizar el cálculo.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Calcula el interés simple, el total y la cuota mensual aproximada de un préstamo.">
    <title>Calculadora de préstamos | APE Unidad 5</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <div class="contenedor encabezado__contenido">
            <a class="marca" href="index.php" aria-label="Calculadora de préstamos, inicio">
                <span class="marca__icono" aria-hidden="true">$</span>
                <span>Finanzas claras</span>
            </a>
            <span class="etiqueta-unidad">APE · Unidad 5</span>
        </div>
    </header>

    <main class="contenedor principal">
        <section class="intro" aria-labelledby="titulo-principal">
            <p class="sobrelinea">Calculadora de préstamos</p>
            <h1 id="titulo-principal">Planifica tu próximo paso</h1>
            <p class="intro__texto">Ingresa los datos del préstamo para conocer el interés simple, el total y una cuota mensual aproximada.</p>
        </section>

        <div class="columnas">
            <section class="tarjeta formulario-tarjeta" aria-labelledby="titulo-formulario">
                <div class="tarjeta__encabezado">
                    <span class="paso" aria-hidden="true">01</span>
                    <div>
                        <h2 id="titulo-formulario">Datos del préstamo</h2>
                        <p>Completa todos los campos para calcular.</p>
                    </div>
                </div>

                <?php if ($errores !== []): ?>
                    <div class="alerta alerta--error" role="alert" aria-labelledby="titulo-errores">
                        <h3 id="titulo-errores">Revisa los datos ingresados</h3>
                        <ul>
                            <?php foreach ($errores as $error): ?>
                                <li><?= escapar($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php">
                    <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">

                    <div class="campo">
                        <label for="monto">Monto solicitado</label>
                        <div class="entrada-con-prefijo">
                            <span aria-hidden="true">$</span>
                            <input
                                id="monto"
                                name="monto"
                                type="number"
                                min="0.01"
                                step="0.01"
                                inputmode="decimal"
                                placeholder="Ej. 2500.00"
                                value="<?= escapar($campos['monto']) ?>"
                                required
                                aria-describedby="ayuda-monto"
                            >
                        </div>
                        <small id="ayuda-monto">Debe ser un valor positivo.</small>
                    </div>

                    <div class="campo">
                        <label for="tasaInteres">Tasa de interés anual</label>
                        <div class="entrada-con-sufijo">
                            <input
                                id="tasaInteres"
                                name="tasaInteres"
                                type="number"
                                min="15.60"
                                max="16.77"
                                step="0.01"
                                inputmode="decimal"
                                value="<?= escapar($campos['tasaInteres']) ?>"
                                required
                                aria-describedby="ayuda-tasa"
                            >
                            <span aria-hidden="true">%</span>
                        </div>
                        <small id="ayuda-tasa">Rango permitido: 15.60 % a 16.77 % anual.</small>
                    </div>

                    <div class="campo">
                        <label for="plazo">Plazo</label>
                        <div class="entrada-con-sufijo">
                            <input
                                id="plazo"
                                name="plazo"
                                type="number"
                                min="1"
                                step="1"
                                inputmode="numeric"
                                value="<?= escapar($campos['plazo']) ?>"
                                required
                                aria-describedby="ayuda-plazo"
                            >
                            <span>meses</span>
                        </div>
                        <small id="ayuda-plazo">Ingresa un número entero mayor que cero.</small>
                    </div>

                    <button class="boton" type="submit">
                        Calcular préstamo
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
                <p class="nota-seguridad"><span aria-hidden="true">●</span> Tus datos se procesan en esta página y no se almacenan.</p>
            </section>

            <section class="tarjeta resultados-tarjeta" aria-labelledby="titulo-resultados" aria-live="polite">
                <div class="tarjeta__encabezado">
                    <span class="paso paso--claro" aria-hidden="true">02</span>
                    <div>
                        <h2 id="titulo-resultados">Resumen del préstamo</h2>
                        <p>Estimación con interés simple.</p>
                    </div>
                </div>

                <?php if ($resumen !== null): ?>
                    <div class="resultado-principal">
                        <span>Valor total a pagar</span>
                        <strong>$<?= number_format($resumen['total'], 2, '.', ',') ?></strong>
                    </div>
                    <dl class="lista-resultados">
                        <div>
                            <dt>Monto solicitado</dt>
                            <dd>$<?= number_format($resumen['monto'], 2, '.', ',') ?></dd>
                        </div>
                        <div>
                            <dt>Interés generado</dt>
                            <dd>$<?= number_format($resumen['interes'], 2, '.', ',') ?></dd>
                        </div>
                        <div class="lista-resultados__cuota">
                            <dt>Cuota mensual aproximada</dt>
                            <dd>$<?= number_format($resumen['cuotaMensual'], 2, '.', ',') ?></dd>
                        </div>
                    </dl>
                    <p class="nota-calculo">
                        Tasa anual: <?= number_format($resumen['tasaInteres'], 2, '.', ',') ?> % ·
                        Plazo: <?= (int) $resumen['plazo'] ?> meses
                    </p>
                <?php else: ?>
                    <div class="estado-vacio">
                        <span class="estado-vacio__icono" aria-hidden="true">↗</span>
                        <h3>Tu estimación aparecerá aquí</h3>
                        <p>Completa el formulario y selecciona <strong>Calcular préstamo</strong> para ver el detalle.</p>
                    </div>
                    <div class="formula">
                        <span>Fórmula de interés simple</span>
                        <p><strong>Interés</strong> = monto × tasa anual × (meses ÷ 12)</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <aside class="aviso" aria-label="Nota sobre el cálculo">
            <span class="aviso__icono" aria-hidden="true">i</span>
            <p>Este resultado es una estimación educativa basada en interés simple. No incluye comisiones, seguros ni otros cargos que una entidad financiera pudiera aplicar.</p>
        </aside>
    </main>

    <footer class="pie">
        <div class="contenedor pie__contenido">
            <span>Proyecto académico · Programación Orientada a Objetos en PHP</span>
            <span>Unidad 5: Seguridad y vulnerabilidades</span>
        </div>
    </footer>
</body>
</html>