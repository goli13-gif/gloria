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

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'ID de usuario no valido'
    ]);
    exit;
}

try {
    $sql = "DELETE FROM usuarios WHERE id = :id";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Usuario eliminado correctamente'
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Usuario no encontrado'
        ]);
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Error al eliminar el usuario'
    ]);
}
