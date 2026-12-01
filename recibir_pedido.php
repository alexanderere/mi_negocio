<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Cargamos la conexión primero para que $pdo exista
require_once __DIR__ . '/conexion.php'; // Asegúrate de que este sea el nombre de tu archivo de conexión
require_once __DIR__ . '/guardar_pedido.php';

$pdo = conectarBaseDatos();
// ═══════════════════════════════════════════════════════════
// A. Catálogo de servicios VetPatrol
// ═══════════════════════════════════════════════════════════
$catalogo = [
    'consulta'        => ['nombre' => 'Consulta general',          'precio' => 350.00],
    'vacunacion'      => ['nombre' => 'Vacunación',                'precio' => 250.00],
    'banos'           => ['nombre' => 'Baños y estética',          'precio' => 200.00],
    'desparasitacion' => ['nombre' => 'Desparasitación',           'precio' => 180.00],
    'cirugias'        => ['nombre' => 'Cirugías y esterilización', 'precio' => 1200.00],
    'adopciones'      => ['nombre' => 'Adopciones',                'precio' => 0.00],
    'urgencias'       => ['nombre' => 'Urgencias',                 'precio' => 500.00],
    'hospitalizacion' => ['nombre' => 'Hospitalización',           'precio' => 600.00],
];

$error    = '';
$detalle  = [];
$subtotal = 0;

// ─── Datos del formulario ───
$nombre     = $_POST['cliente']    ?? '';
$cliente    = is_string($nombre) ? trim($nombre) : '';
$horario    = $_POST['horario']    ?? '';
$cantidades = $_POST['cantidades'] ?? [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $error = 'Confirma el pedido desde Productos.';
} elseif ($cliente === '' || !preg_match('/^.{1,60}$/us', $cliente)) {
    $error = 'Escribe un nombre de hasta 60 caracteres.';
} elseif (!in_array($horario, ['10:00', '12:00', '16:00'], true)) {
    $error = 'Selecciona un horario válido.';
} elseif (!is_array($cantidades)) {
    $error = 'Revisa las cantidades del pedido.';
}

// ═══════════════════════════════════════════════════════════
// B. Valida las cantidades y arma el detalle
// ═══════════════════════════════════════════════════════════
if ($error === '') {
    foreach ($cantidades as $clave => $valor) {
        $cantidad = is_string($valor) && $valor === '' ? 0
            : filter_var($valor, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 9999],
            ]);

        if (!isset($catalogo[$clave]) || $cantidad === false) {
            $error = 'Revisa los productos y las cantidades.';
            break;
        }

        if ($cantidad === 0) {
            continue;
        }

        $producto = $catalogo[$clave];
        $importe  = round($cantidad * $producto['precio'], 2);
        $subtotal += $importe;

        $detalle[] = [
            'producto'        => $producto['nombre'],
            'cantidad'        => $cantidad,
            'importe'         => $importe,
            'precio_unitario' => $producto['precio'],
        ];
    }

    if ($error === '' && $detalle === []) {
        $error = 'Agrega al menos un producto.';
    }
}

// ═══════════════════════════════════════════════════════════
// C. Calcula totales (SIN descuento)
// ═══════════════════════════════════════════════════════════
$subtotal  = round($subtotal, 2);
$descuento = 0;
$total     = $subtotal;


// ═══════════════════════════════════════════════════════════
// D. GUARDAR EN BASE DE DATOS
// ═══════════════════════════════════════════════════════════
$folio = null;
if ($error === '') {
    try {
        // 2. Le pasamos $pdo como primer parámetro
        $folio = guardarPedido(
            $pdo, $cliente, $horario, $subtotal, $descuento, $total, $detalle
        );
    } catch (Throwable $fallo) {
        error_log($fallo->getMessage());
        http_response_code(500);
         $error = 'El pedido no se pudo guardar. Detalle: ' . $fallo->getMessage();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VetPatrol | Pedido</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1>VetPatrol - Control - Veterinaria</h1>
    <h2>La mejor atención para tus mascotas</h2>
</header>

<main>
<section class="resumen-compra" style="max-width: 700px; margin: 2rem auto;">

<?php if ($error !== ''): ?>

    <h2>No se pudo confirmar el pedido</h2>
    <p style="color:#b00020;"><strong><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <p><a href="productos.html">← Volver a Productos</a></p>

<?php else: ?>

    <h2>Resumen del pedido</h2>
    
    <p>Pedido guardado. Folio #<?= (int) $folio ?></p>
    <p>Cliente: <?= htmlspecialchars($cliente, ENT_QUOTES, 'UTF-8') ?></p>
    <p>Recolección: <?= htmlspecialchars($horario, ENT_QUOTES, 'UTF-8') ?> hrs</p>

    <ul>
    <?php foreach ($detalle as $linea): ?>
        <li>
            <?= (int) $linea['cantidad'] ?> ×
            <?= htmlspecialchars($linea['producto'], ENT_QUOTES, 'UTF-8') ?>
            — $<?= number_format($linea['importe'], 2) ?>
        </li>
    <?php endforeach; ?>
    </ul>

    <p>Subtotal: $<?= number_format($subtotal, 2) ?></p>
    <p><strong>Total: $<?= number_format($total, 2) ?> MXN</strong></p>

    <p style="margin-top:1.5rem;">
        <a href="productos.html">← Volver a Productos</a>
    </p>

<?php endif; ?>
</section>
</main>

<footer>
    Contactanos! <br>
    <strong>Télefono</strong> 4433029882 <br>
    VetPatrol - Todos los derechos reservados ©
</footer>

</body>
</html>