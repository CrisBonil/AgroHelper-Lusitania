<?php
require_once "../../helpers/auth.php";
requireAdmin();

require_once "../../config/conexion.php";

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$pagina = max(1, $pagina);

$limite = 25;
$offset = ($pagina - 1) * $limite;

$sql = "SELECT 
    a.id_Asignacion,
    a.id_Tarea,
    t.nombre AS nombre_tarea,
    t.Descripcion,
    e.nombres AS nombre_empleado,
    e.Apellidos AS apellido_empleado,
    t.Prioridad,
    a.Estado_Asignacion,
    t.Estado AS Estado_Tarea,
    a.Fecha_Asignacion,
    t.Fecha_Limite,

    (
        SELECT ev.Ruta_Archivo
        FROM evidencias_asignacion ev
        WHERE ev.id_Asignacion1 = a.id_Asignacion
        ORDER BY ev.Fecha_Subida DESC
        LIMIT 1
    ) AS evidencia

FROM asignaciones a
INNER JOIN tareas t ON a.id_Tarea = t.id_Tarea
INNER JOIN empleados e ON a.id_empleado = e.id_empleado
ORDER BY a.Fecha_Asignacion DESC
LIMIT $limite OFFSET $offset";

$resultado = $conexion->query($sql);

$datos = [];

while ($fila = $resultado->fetch_assoc()) {
    $datos[] = $fila;
}

echo json_encode($datos);

$conexion->close();