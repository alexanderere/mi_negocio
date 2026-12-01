<?php
require_once __DIR__ . '/conexion.php'; // (o db.php, según se llame tu archivo de conexión)

/**
 * Guarda un pedido y su detalle en la base de datos.
 * Devuelve el id (folio) del pedido insertado.
 */
function guardarPedido($pdo, $cliente, $horario, $subtotal, $descuento, $total, $detalle): int
{
    // Ya NO usamos global $pdo; porque ahora llega como parámetro.

    $pdo->beginTransaction();

    try {
        // ─── 1. Insertar cabecera en `pedidos` ───
        $sqlPedido = "
            INSERT INTO pedidos (cliente, horario, subtotal, descuento, total)
            VALUES (:cliente, :horario, :subtotal, :descuento, :total)
        ";
        $stmtPedido = $pdo->prepare($sqlPedido);
        $stmtPedido->execute([
            'cliente'   => $cliente,
            'horario'   => $horario,
            'subtotal'  => $subtotal,
            'descuento' => $descuento,
            'total'     => $total,
        ]);

        $folio = (int) $pdo->lastInsertId();

        // ─── 2. Insertar líneas en `detalle_pedido` ───
        $sqlDetalle = "
            INSERT INTO detalle_pedido (pedido_id, producto, cantidad, precio_unitario)
            VALUES (:pedido_id, :producto, :cantidad, :precio_unitario)
        ";
        $stmtDetalle = $pdo->prepare($sqlDetalle);

        foreach ($detalle as $linea) {
            $stmtDetalle->execute([
                'pedido_id'       => $folio,
                'producto'        => $linea['producto'],
                'cantidad'        => (int) $linea['cantidad'],
                'precio_unitario' => $linea['precio_unitario'],
            ]);
        }

        $pdo->commit();
        return $folio;

    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}