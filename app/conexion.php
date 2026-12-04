<?php

$host = getenv('INFRA_DB_HOST') ?: 'db';
$base = getenv('INFRA_DB_NAME');
$usuario = getenv('INFRA_DB_USER');
$password = getenv('INFRA_DB_PASSWORD');

try {
    $conexion = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8mb4",
        $usuario,
        $password
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Error de conexión con la base de datos');
}
