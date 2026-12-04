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
require_once 'correo.php';

$datos = json_decode(file_get_contents('php://input'), true);

$nombre = trim($datos['nombre'] ?? '');
$correo = trim($datos['correo'] ?? '');
$telefono = trim($datos['telefono'] ?? '');
$profesion = trim($datos['profesion'] ?? '');

if (
    empty($nombre) ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    empty($telefono) ||
    empty($profesion)
) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Completa correctamente todos los campos'
    ]);
    exit;
}

try {

    $conexion->exec("
        CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(150) NOT NULL,
            correo VARCHAR(150) NOT NULL UNIQUE,
            telefono VARCHAR(20) NOT NULL,
            profesion VARCHAR(100) NOT NULL,
            fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $sql = "INSERT INTO usuarios
            (nombre, correo, telefono, profesion)
            VALUES
            (:nombre, :correo, :telefono, :profesion)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':nombre' => $nombre,
        ':correo' => $correo,
        ':telefono' => $telefono,
        ':profesion' => $profesion
    ]);

} catch (PDOException $e) {

    if ($e->getCode() === '23000') {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'El correo ya esta registrado'
        ]);
    } else {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al guardar el registro'
        ]);
    }

    exit;
}

try {
    $correoEnviado = enviarCorreoRegistro($nombre, $correo);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $correoEnviado = false;
}

echo json_encode([
    'success' => true,
    'correo_enviado' => $correoEnviado,
    'message' => $correoEnviado
        ? 'Registro exitoso. Notificacion enviada.'
        : 'Registro guardado, pero no se pudo enviar el correo.'
]);
