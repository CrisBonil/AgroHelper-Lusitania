<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

require_once "../../config/conexion.php";

$sql = "
SELECT
    n.id_notificacion,
    n.id_asignacion,
    t.nombre AS nombre_tarea
FROM notificaciones_admin_evidencia n
INNER JOIN asignaciones a
    ON n.id_asignacion = a.Id_Asignacion
INNER JOIN tareas t
    ON a.id_Tarea = t.id_Tarea
WHERE n.estado = 'Pendiente'
ORDER BY n.fecha_creacion DESC
";

$result = $conexion->query($sql);
if (!$result) {

    echo json_encode([
        "success" => false,
        "error" => $conexion->error
    ]);

    exit;
}

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);