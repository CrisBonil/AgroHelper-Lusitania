<?php

header("Content-Type: application/json");
require_once "../../config/conexion.php";
require_once __DIR__ . "/historial.php";


$idSolicitud = $_POST["idSolicitud"] ?? null;
$accion = $_POST["accion"] ?? "vista";

if (!$idSolicitud) {
    echo json_encode(["success" => false, "mensaje" => "ID requerido"]);
    exit;
}

if ($accion === "vista") {

    $fechaVista = date("Y-m-d H:i:s");

    $sql = "UPDATE solicitudes_evidencia
            SET estado = 'Vista',
                fecha_vista_operario = ?
            WHERE id_solicitud = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("si", $fechaVista, $idSolicitud);

} elseif ($accion === "posponer") {

    $sql = "UPDATE solicitudes_evidencia
            SET fecha_reactivacion = DATE_ADD(NOW(), INTERVAL 5 MINUTE)
            WHERE id_solicitud = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $idSolicitud);
}

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}

$stmt->close();
$conexion->close();