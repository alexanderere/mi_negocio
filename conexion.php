
<?php
function conectarBaseDatos(): PDO
{
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=VetPatrol_UrinchoTinoco;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
