<?php

require_once "../../helpers/auth.php";
require_once "../../config/conexion.php";

// requireAdmin();

$idAsignacion = $_GET["id_asignacion"] ?? null;

if (!$idAsignacion) {

    echo json_encode([]);
    exit;
}

$sql = "
SELECT 
    h.id_historial,
    h.id_asignacion,
    h.accion,
    h.motivo,
    h.fecha,

    h.estado_anterior,
    h.estado_nuevo,

    h.empleado_anterior,
    h.empleado_nuevo,

    u.Username

FROM historial_asignaciones h

LEFT JOIN usuarios u 
    ON u.id_usuario = h.id_usuario

WHERE h.id_asignacion = ?

ORDER BY h.fecha DESC
";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("i", $idAsignacion);

$stmt->execute();

$result = $stmt->get_result();

$datos = [];

while ($fila = $result->fetch_assoc()) {

    $datos[] = $fila;
}

echo json_encode($datos);

$stmt->close();
$conexion->close();