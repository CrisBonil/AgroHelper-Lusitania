<?php

function validarImagen($archivo, $maxMB = 5) {

    if (!isset($archivo) || $archivo["error"] !== 0) {
        return [false, "Archivo inválido"];
    }

   $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];
    $mimePermitidos = ['image/jpeg', 'image/png', 'image/webp'];

    $extension = strtolower(
        pathinfo($archivo["name"], PATHINFO_EXTENSION)
    );

    $mime = mime_content_type($archivo["tmp_name"]);

    if (!in_array($extension, $permitidas)) {
        return [false, "Formato  de Imagen no permitido"];
    }

    if (!in_array($mime, $mimePermitidos)) {
        return [false, "Archivo inválido"];
    }

    if ($archivo["size"] > ($maxMB * 1024 * 1024)) {
        return [false, "Archivo demasiado grande"];
    }

    return [true, null];
}