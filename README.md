# Calculadora de préstamos — APE Unidad 5

## Descripción

Aplicación web académica para calcular un préstamo mediante **interés simple**. El usuario ingresa un monto, una tasa anual mayor que **0 %** y de hasta **100 %** (inclusive), y un plazo entero en meses. La referencia docente de **15.60 %–16.77 % anual** es orientativa, no un límite de validación. La aplicación presenta el interés generado, el total a pagar y una cuota mensual aproximada.

La lógica financiera está encapsulada en la clase `Prestamo`; la interfaz y la validación HTTP se encuentran en `index.php`. El formulario valida los datos en el servidor, escapa las salidas HTML y utiliza un token CSRF de sesión. No guarda datos del usuario.

> La cuota es una estimación educativa: se redondea a dos decimales y no incluye comisiones, seguros ni cargos de una entidad financiera.

## Tecnologías

- PHP 8.0 o superior (XAMPP local recomendado).
- HTML5 y CSS3 responsive, sin dependencias externas.
- Sesiones PHP y token CSRF para proteger el envío del formulario.
- Pruebas ejecutables con PHP CLI, sin instalar paquetes adicionales.

## Estructura del proyecto

```text
calculadora-prestamos/
├── assets/
│   └── css/
│       └── estilos.css
├── clases/
│   └── prestamo.php
├── tests/
│   └── PrestamoTest.php
├── .gitignore
├── favicon.svg
├── index.php
└── README.md
```

### Clase `Prestamo`

La clase está definida en `clases/prestamo.php`, con tipado estricto, atributos privados y validación de sus invariantes en el constructor. Expone getters y los métodos:

- `calcularInteres()`: `monto × (tasa anual / 100) × (plazo en meses / 12)`.
- `calcularTotalPagar()`: monto más interés generado.
- `calcularCuotaMensual()`: total dividido para el número de meses.
- `obtenerResumen()`: arreglo con entradas y resultados del cálculo.

Los valores monetarios calculados se redondean a dos decimales. Los montos no finitos o inválidos generan excepciones explícitas.

## Ejecutar en XAMPP

1. Copia la carpeta `calculadora-prestamos` en `C:\xampp\htdocs\`.
2. Abre el Panel de Control de XAMPP e inicia **Apache**.
3. Visita <http://localhost/calculadora-prestamos/>.
4. Ingresa un monto mayor que cero, una tasa anual mayor que 0 % y hasta 100 % inclusive, y el plazo en meses; presiona **Calcular préstamo**. El rango de 15.60 %–16.77 % es referencial.

No se requiere base de datos ni Composer. Para probar la lógica desde una terminal:

```powershell
cd C:\xampp\htdocs\calculadora-prestamos
php tests\PrestamoTest.php
```

El resultado esperado es `Correcto: 18 comprobaciones.`

## Publicación en hosting gratuito

El proyecto no requiere base de datos, variables de entorno ni dependencias. Para publicarlo en un hosting gratuito que permita PHP:

1. Crea un sitio y verifica que el plan admita PHP 8.0 o superior.
2. Sube el contenido de esta carpeta al directorio público del sitio (por ejemplo, `public_html`), conservando `index.php`, `favicon.svg`, `clases/` y `assets/`.
3. Abre la URL asignada al sitio y prueba un cálculo válido y otro con datos inválidos.
4. Comprueba que el hosting permita sesiones PHP, necesarias para el token del formulario.

### Enlaces de entrega

- **Sitio publicado:** <http://vimsjordi.free.nf/calculadora-prestamos/index.php>
- **Repositorio Git público:** <https://github.com/Jvimos/calculadora-prestamo>

## Inicializar y subir a GitHub

Crea primero un repositorio público vacío en GitHub, sin README, licencia ni `.gitignore` generado por GitHub. Desde PowerShell, ejecuta:

```powershell
cd C:\xampp\htdocs\calculadora-prestamos
git init
git add .
git commit -m "Crear calculadora de préstamos en PHP"
git branch -M main
git remote add origin https://github.com/<USUARIO>/<REPOSITORIO>.git
git push -u origin main
```

Sustituye `<USUARIO>` y `<REPOSITORIO>` por los datos reales del repositorio. Después, reemplaza los estados pendientes de la sección **Enlaces de entrega** con las URLs definitivas.

## Crear un ZIP limpio

Ejecuta estos comandos desde PowerShell. El archivo comprimido queda **fuera** de la carpeta del proyecto para evitar incluirse a sí mismo:

```powershell
cd C:\xampp\htdocs\calculadora-prestamos
$destino = "C:\xampp\htdocs\calculadora-prestamos-entrega.zip"
if (Test-Path $destino) { Remove-Item $destino }
Compress-Archive -Path .\index.php, .\README.md, .\.gitignore, .\clases, .\assets, .\tests -DestinationPath $destino
```

El ZIP contiene únicamente archivos de la aplicación, documentación y pruebas; no incluye `.git`, dependencias ni archivos temporales.

## Guion para video (máximo 3 minutos)

1. **Presentación (0:00–0:20):** Indica el objetivo de la calculadora y que está desarrollada en PHP con POO para la actividad APE de la Unidad 5.
2. **Funcionamiento e ingreso de datos (0:20–0:55):** Abre el sitio, muestra el formulario accesible y explica el monto, la tasa anual admitida (mayor que 0 % y hasta 100 % inclusive), el rango referencial (15.60 %–16.77 %) y el plazo entero en meses. Ingresa un ejemplo: monto 2500, tasa 16 y plazo 12.
3. **Resultados y fórmula (0:55–1:25):** Calcula y explica interés simple: `2500 × 0.16 × (12 / 12) = 400`; total `2900`; cuota aproximada `2900 / 12 = 241.67`. Muestra también el mensaje al probar un dato inválido.
4. **POO y seguridad (1:25–2:10):** Enseña `clases/prestamo.php`; describe atributos privados, constructor validado, getters y los cuatro métodos públicos. Señala la validación del POST, escape HTML, token CSRF y ausencia de almacenamiento de datos.
5. **Hosting y repositorio (2:10–2:50):** Muestra la URL pública ya desplegada y el repositorio GitHub. Recorre brevemente cómo se publica `index.php`, `clases/` y `assets/`. Si aún no están creados, publica el sitio y crea el repositorio antes de grabar esta parte.
6. **Cierre (2:50–3:00):** Resume que la app calcula, valida y presenta la estimación, aclarando que no sustituye una cotización financiera.