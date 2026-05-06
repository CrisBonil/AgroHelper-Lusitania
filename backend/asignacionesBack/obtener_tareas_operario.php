
<?php
error_log("PATH REAL: " . __FILE__);
session_start();
error_log("==== ENDPOINT obtener_tareas_operario EJECUTADO ====");
error_log("ID EMPLEADO SESSION: " . ($_SESSION['id_empleado'] ?? 'NO EXISTE'));
error_log("URI: " . $_SERVER['REQUEST_URI']);
error_log("METHOD: " . $_SERVER['REQUEST_METHOD']);
require_once "../../config/conexion.php";
require_once "../../helpers/auth.php";
requireOperario();

header('Content-Type: application/json');

error_log("USER AGENT: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'NO UA'));

$id_empleado = $_SESSION['id_empleado'];
error_log("==== ANTES DEL SQL ====");
$sql = "SELECT 
    a.id_Asignacion,
    t.id_Tarea,
    t.nombre AS nombre_tarea,
    t.Descripcion AS Descripcion,
    t.Estado,
    t.Fecha_Limite,
    t.Prioridad,

    e.nombres AS nombre_empleado,
    e.Apellidos AS apellido_empleado,

    u.Username,

-- Última acción
(
    SELECT h.accion
    FROM historial_asignaciones h
    WHERE h.id_Asignacion = a.id_Asignacion
    ORDER BY h.fecha DESC
    LIMIT 1
) AS ultima_accion,

-- Última fecha
(
    SELECT h.fecha
    FROM historial_asignaciones h
    WHERE h.id_Asignacion = a.id_Asignacion
    ORDER BY h.fecha DESC
    LIMIT 1
) AS ultimo_cambio,

-- Último autor
(
    SELECT CONCAT(e2.nombres, ' ', e2.Apellidos)
    FROM historial_asignaciones h
    INNER JOIN usuarios u2 ON u2.id_usuario = h.id_usuario
    INNER JOIN empleados e2 ON e2.id_empleado = u2.id_empleado
    WHERE h.id_Asignacion = a.id_Asignacion
    ORDER BY h.fecha DESC
    LIMIT 1
) AS ultimo_autor

FROM asignaciones a
INNER JOIN tareas t ON a.id_Tarea = t.id_Tarea
INNER JOIN empleados e ON e.id_empleado = a.id_empleado
INNER JOIN usuarios u ON u.id_empleado = e.id_empleado
WHERE a.id_empleado = ?
AND a.Estado_Asignacion != 'Cancelada'
ORDER BY t.Fecha_Limite ASC";

$stmt = $conexion->prepare($sql);
if (!$stmt) {
    error_log("❌ ERROR EN PREPARE: " . $conexion->error);
}
$stmt->bind_param("i", $id_empleado);
$stmt->execute();

$result = $stmt->get_result();

$tareas = [];

while ($row = $result->fetch_assoc()) {
    $tareas[] = $row;
}
error_log("RESULTADOS ENVIADOS: " . count($tareas));
echo json_encode($tareas);