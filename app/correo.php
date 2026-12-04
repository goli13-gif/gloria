<?php

require_once __DIR__ . '/../wp-load.php';

function enviarCorreoRegistro($nombre, $correo) {

    if (!is_email($correo)) {
        return false;
    }

    $nombre = esc_html($nombre);

    $asunto = 'Registro exitoso - Infraestructura de Servicios TI';

    $mensaje = "
    <html>
    <body style='font-family:Arial;background:#f1f5f9;padding:25px;'>

        <div style='background:white;padding:30px;border-radius:12px;max-width:600px;margin:auto;'>

            <h1 style='color:#0284c7;'>
                Registro exitoso
            </h1>

            <h2>Hola, $nombre</h2>

            <p>Tu registro se ha realizado correctamente en nuestra plataforma.</p>

            <p>Tu informacion ha sido almacenada en nuestra base de datos MariaDB.</p>

            <p>Gracias por formar parte de nuestro proyecto.</p>

            <hr>

            <p style='color:#64748b;'>
                Proyecto Final de Infraestructura de Servicios TI
            </p>

        </div>

    </body>
    </html>
    ";

    $headers = [
        'Content-Type: text/html; charset=UTF-8'
    ];

    return wp_mail(
        $correo,
        $asunto,
        $mensaje,
        $headers
    );
}
