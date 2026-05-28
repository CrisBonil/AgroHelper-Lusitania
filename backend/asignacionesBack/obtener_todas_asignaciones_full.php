<?php

header('Content-Type: application/json');

require_once "../../config/conexion.php";

$sql = "

SELECT
    a.id_Asignacion,
    a.Estado_Asignacion,
    a.Fecha_Asignacion,

    t.Fecha_Limite,
    t.id_Tarea,
    t.nombre AS nombre_tarea,
    t.Descripcion,
    t.Prioridad,

    e.nombres AS nombre_empleado,
    e.Apellidos AS apellido_empleado,

    (
        SELECT Ruta_Archivo
        FROM evidencias_asignacion ev
        WHERE ev.id_Asignacion1 = a.id_Asignacion
        ORDER BY ev.Fecha_Subida DESC
        LIMIT 1
    ) AS evidencia

FROM asignaciones a

INNER JOIN tareas t
    ON a.id_Tarea = t.id_Tarea

INNER JOIN empleados e
    ON a.id_Empleado = e.id_empleado

ORDER BY a.id_Asignacion DESC
";

$result = $conexion->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {

    $data[] = $row;
}

echo json_encode($data);