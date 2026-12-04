<?php
require_once __DIR__ . '/conexion.php';
$folio = filter_input(INPUT_GET, 'folio', FILTER_VALIDATE_INT);
if (!$folio || $folio < 1 || $folio > 4294967295) {
    http_response_code(400);
    exit('Abre un folio válido desde historial_pedidos.php.');
}
$bd = conectarBaseDatos();
$consulta = $bd->prepare(
    'SELECT cliente, horario, subtotal, descuento, total
     FROM pedidos WHERE id = ?'
);
$consulta->execute([$folio]);
$pedido = $consulta->fetch(PDO::FETCH_ASSOC);
if (!$pedido) {
    http_response_code(404);
    exit('El pedido no existe. Regresa al historial.');
}
$consulta = $bd->prepare(
    'SELECT producto, cantidad, precio_unitario
     FROM detalle_pedido WHERE pedido_id = ? ORDER BY id'
);
$consulta->execute([$folio]);
$detalle = $consulta->fetchAll(PDO::FETCH_ASSOC);
function texto($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VetPatrol - Detalle del pedido</title>
<link rel="stylesheet" href="estilos.css">
<style>
/* Enlaces visibles */
.resumen-compra a,
.resumen-compra a:visited {
    color: #c62828;
    text-decoration: underline;
    font-weight: 600;
}
.resumen-compra a:hover {
    color: #8b0000;
}
/* Tablas en rojo */
table {
    border-collapse: collapse;
    margin: 1rem 0;
    width: 100%;
}
th, td {
    padding: .5rem;
    border: 1px solid #c62828;
    text-align: left;
}
th {
    background: #c62828;
    color: #ffffff;
}
tbody tr:nth-child(even) {
    background: #ffebee;
}
tbody tr:hover {
    background: #ffcdd2;
}
form { margin: 1rem 0; }
</style>
</head>
<body>

<header>
<h1>VetPatrol - Control - Veterinaria</h1>
<h2>La mejor atención para tus mascotas</h2>

<div class="menu">
    <nav>
    <a href="index.html">Inicio</a>
    <a href="informacion.html">Información</a>
    <a href="agendar.html">Agendar</a>
    <a href="productos.html" class="activo">Productos</a>
    <a href="contacto.html">Contacto</a>
    <a href="mi_perfil.html">Mi perfil</a>
    </nav>
    <br><p id="mensaje"></p>
</div>
</header>

<main>
<section class="resumen-compra" style="max-width: 800px; margin: 2rem auto;">
    <h2>Pedido #<?= $folio ?></h2>
    <p><a href="historial_pedidos.php">← Volver al historial</a></p>
    <p>Cliente: <?= texto($pedido['cliente']) ?></p>
    <p>Horario: <?= texto($pedido['horario']) ?></p>

    <table>
    <thead><tr>
        <th>Producto</th><th>Cantidad</th><th>Precio unitario</th>
    </tr></thead>
    <tbody>
    <?php foreach ($detalle as $linea): ?>
        <tr>
            <td><?= texto($linea['producto']) ?></td>
            <td><?= (int) $linea['cantidad'] ?></td>
            <td>$<?= number_format((float) $linea['precio_unitario'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    </table>

    <p>Subtotal: $<?= number_format((float) $pedido['subtotal'], 2) ?></p>
    <p>Descuento: $<?= number_format((float) $pedido['descuento'], 2) ?></p>
    <p><strong>Total: $<?= number_format((float) $pedido['total'], 2) ?></strong></p>

    <form action="actualizar_pedido.php" method="post">
        <input type="hidden" name="folio" value="<?= $folio ?>">
        <label for="horario">Horario de recolección</label>
        <select id="horario" name="horario" required>
            <?php foreach (['10:00', '12:00', '16:00'] as $hora): ?>
                <option value="<?= $hora ?>"
                    <?= $hora === $pedido['horario'] ? 'selected' : '' ?>>
                    <?= $hora ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Cambiar horario</button>
    </form>

    <form action="eliminar_pedido.php" method="post"
          onsubmit="return confirm('¿Eliminar este pedido de prueba?')">
        <input type="hidden" name="folio" value="<?= $folio ?>">
        <button type="submit">Eliminar pedido</button>
    </form>
</section>
</main>

<footer>
Contactanos! <br>
<strong>Télefono</strong> 4433029882
<br>
VetPatrol - Todos los derechos reservados ©
</footer>

</body>
</html>