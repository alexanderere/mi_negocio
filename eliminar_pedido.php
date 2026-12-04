<?php
require_once __DIR__ . '/conexion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Usa el botón Eliminar pedido desde el detalle.');
}
$folio = filter_input(INPUT_POST, 'folio', FILTER_VALIDATE_INT);
if (!$folio || $folio < 1 || $folio > 4294967295) {
    http_response_code(400);
    exit('El folio no es válido.');
}
$bd = conectarBaseDatos();
$bd->beginTransaction();
try {
    $bloqueo = $bd->prepare('SELECT id FROM pedidos WHERE id = ? FOR UPDATE');
    $bloqueo->execute([$folio]);
    $existe = $bloqueo->fetch(PDO::FETCH_ASSOC);
    if (!$existe) {
        $bd->rollBack();
        http_response_code(404);
        exit('El pedido ya no existe. Regresa al historial.');
    }
    $detalle = $bd->prepare('DELETE FROM detalle_pedido WHERE pedido_id = ?');
    $detalle->execute([$folio]);
    $pedido = $bd->prepare('DELETE FROM pedidos WHERE id = ?');
    $pedido->execute([$folio]);
    $bd->commit();
} catch (PDOException $error) {
    $bd->rollBack();
    error_log($error->getMessage());
    http_response_code(500);
    exit('No se pudo eliminar el pedido.');
}
header('Location: historial_pedidos.php', true, 303);
exit;