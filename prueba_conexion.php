<?php
require_once __DIR__ . '/conexion.php';
try {
    $conexion = conectarBaseDatos();
    $resultado = $conexion->query('SELECT DATABASE()');
    $base = $resultado->fetchColumn();
    echo 'Conexión correcta a: '
        . htmlspecialchars($base, ENT_QUOTES, 'UTF-8');
} catch (PDOException $error) {
    http_response_code(500);
    error_log($error->getMessage());
    echo 'Revisa el servicio, el puerto y las credenciales.';
}