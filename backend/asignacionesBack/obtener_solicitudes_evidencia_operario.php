<?php

header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__ . "/../../config/conexion.php");

$idEmpleado = $_POST["idEmpleado"] ?? null;

if (!$idEmpleado) {
    echo json_encode([
        "success" => false,
        "mensaje" => "ID de empleado requerido"
    ]);
    exit;
}

$sql = "
SELECT
    se.id_solicitud,
    se.Id_Asignacion,
    se.fecha_solicitud,
    se.fecha_vista_operario,
    se.estado,
    a.id_Tarea,
    a.Estado_Asignacion,
    t.nombre AS nombre_tarea,
    t.Descripcion
FROM solicitudes_evidencia se
INNER JOIN asignaciones a
    ON se.Id_Asignacion = a.Id_Asignacion
INNER JOIN tareas t
    ON a.id_Tarea = t.id_Tarea
WHERE a.id_empleado = ?
  AND se.estado = 'Pendiente'
  AND (
      se.fecha_reactivacion IS NULL
      OR se.fecha_reactivacion <= NOW()
  )
ORDER BY se.fecha_solicitud DESC
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idEmpleado);
$stmt->execute();

$result = $stmt->get_result();

$solicitudes = [];

while ($row = $result->fetch_assoc()) {
    $solicitudes[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $solicitudes
]);

$stmt->close();
$conexion->close();