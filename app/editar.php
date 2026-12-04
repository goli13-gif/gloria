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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

if (!wp_verify_nonce($_SERVER['HTTP_X_WP_NONCE'] ?? '', 'infra_crud')) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Solicitud no autorizada'
    ]);
    exit;
}

require_once 'conexion.php';

$datos = json_decode(file_get_contents('php://input'), true);

$id = (int) ($datos['id'] ?? 0);
$nombre = trim($datos['nombre'] ?? '');
$correo = trim($datos['correo'] ?? '');
$telefono = trim($datos['telefono'] ?? '');
$profesion = trim($datos['profesion'] ?? '');

if ($id <= 0 || empty($nombre) ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    empty($telefono) || empty($profesion)) {

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Completa correctamente todos los campos'
    ]);
    exit;
}

try {
    $sql = "UPDATE usuarios SET
            nombre = :nombre,
            correo = :correo,
            telefono = :telefono,
            profesion = :profesion
            WHERE id = :id";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':nombre' => $nombre,
        ':correo' => $correo,
        ':telefono' => $telefono,
        ':profesion' => $profesion,
        ':id' => $id
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Usuario actualizado correctamente'
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Error al actualizar el usuario'
    ]);
}
