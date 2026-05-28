<?php

require_once __DIR__ . "/../../config/conexion.php";

function registrarHistorial(
    $conexion,
    $idAsignacion,
    $accion,
    $motivo = null,
    $idUsuario = null,
    $estadoAnterior = null,
    $estadoNuevo = null
) {

    $sql = "
        INSERT INTO historial_asignaciones
        (
            id_asignacion,
            accion,
            motivo,
            id_usuario,
            estado_anterior,
            estado_nuevo
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    $stmt = $conexion->prepare($sql);

    if (!$stmt) return false;

    $stmt->bind_param(
        "ississ",
        $idAsignacion,
        $accion,
        $motivo,
        $idUsuario,
        $estadoAnterior,
        $estadoNuevo
    );

    return $stmt->execute();
}