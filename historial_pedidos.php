<?php
require_once __DIR__ . '/conexion.php';
$bd = conectarBaseDatos();
$pedidos = $bd->query(
    'SELECT id, cliente, horario, total FROM pedidos ORDER BY id DESC'
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VetPatrol - Historial de pedidos</title>
<link rel="stylesheet" href="estilos.css">
<style>
/* Enlaces visibles (por si estilos.css los vuelve blancos o sin contraste) */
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
    <h2>Historial de pedidos</h2>
    <p><a href="productos.html">← Volver a Productos</a></p>

    <?php if (count($pedidos) === 0): ?>
        <p>Aún no hay pedidos registrados.</p>
    <?php else: ?>
        <table>
        <thead><tr>
            <th>Folio</th><th>Cliente</th><th>Horario</th>
            <th>Total</th><th>Acción</th>
        </tr></thead>
        <tbody>
        <?php foreach ($pedidos as $pedido): ?>
            <tr>
                <td><?= (int) $pedido['id'] ?></td>
                <td><?= htmlspecialchars($pedido['cliente'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($pedido['horario'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>$<?= number_format((float) $pedido['total'], 2) ?></td>
                <td>
                    <a href="detalle_pedido.php?folio=<?= (int) $pedido['id'] ?>">
                        Ver detalle
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        </table>
    <?php endif; ?>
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