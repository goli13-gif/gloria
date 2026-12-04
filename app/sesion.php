<?php
require_once __DIR__ . '/../wp-load.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (!current_user_can('manage_options')) {
    http_response_code(403);

    echo json_encode([
        'success' => false,
        'message' => 'Debes iniciar sesion como administrador'
    ]);

    exit;
}

echo json_encode([
    'success' => true,
    'nonce' => wp_create_nonce('infra_crud')
]);
