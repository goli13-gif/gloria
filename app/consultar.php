<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../wp-load.php';

if (!current_user_can('manage_options')) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Acceso no autorizado'
    ]);
    exit;
}

require_once 'conexion.php';

try {
    $sql = "SELECT id, nombre, correo, telefono,
            profesion, fecha_registro
            FROM usuarios
            ORDER BY id DESC";

    $stmt = $conexion->query($sql);

    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'usuarios' => $usuarios
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Error al consultar usuarios'
    ]);
}
