<?php
require_once "../../config/conexion.php";
session_start();

// 🔹 Leer JSON
$data = json_decode(file_get_contents("php://input"), true);

$idAsignacion = $data["id_asignacion"] ?? null;
$nuevoEmpleado = $data["nuevo_empleado"] ?? null;
$motivo = $data["motivo"] ?? null;

// 🔹 Validar
if (!$idAsignacion || !$nuevoEmpleado || !$motivo) {
    echo "Datos incompletos";
    exit;
}

// 🔹 1. Obtener datos de la asignación actual
$sql = "SELECT id_Tarea, id_empleado 
        FROM asignaciones 
        WHERE Id_Asignacion = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idAsignacion);
$stmt->execute();

$result = $stmt->get_result();
$asignacion = $result->fetch_assoc();

if (!$asignacion) {
    echo "Asignación no encontrada";
    exit;
}

$idTarea = $asignacion["id_Tarea"];
$empleadoAnterior = $asignacion["id_empleado"];

// 🔹 2. Cancelar asignación actual
$sql2 = "UPDATE asignaciones 
         SET Estado_Asignacion = 'Cancelada' 
         WHERE Id_Asignacion = ?";

$stmt2 = $conexion->prepare($sql2);
$stmt2->bind_param("i", $idAsignacion);
$stmt2->execute();

// 🔹 3. Crear nueva asignación
$sql3 = "INSERT INTO asignaciones 
(id_empleado, id_Tarea, Fecha_Asignacion, Estado_Asignacion)
VALUES (?, ?, CURDATE(), 'Asignada')";

$stmt3 = $conexion->prepare($sql3);
$stmt3->bind_param("ii", $nuevoEmpleado, $idTarea);
$stmt3->execute();

$idNuevaAsignacion = $stmt3->insert_id;

// 🔹 4. Guardar historial (VERSIÓN PRO)
$idUsuario = $_SESSION['id_usuario'] ?? null;

$sql4 = "INSERT INTO historial_asignaciones 
(id_asignacion, id_asignacion_anterior, id_asignacion_nueva, accion, motivo, fecha, id_usuario)
VALUES (?, ?, ?, 'Reasignada', ?, NOW(), ?)";

$stmt4 = $conexion->prepare($sql4);
$stmt4->bind_param(
    "iiisi",
    $idAsignacion,          // el original (compatibilidad)
    $idAsignacion,          // anterior
    $idNuevaAsignacion,     // nueva
    $motivo,
    $idUsuario
);

$stmt4->execute();
echo json_encode([
    "success" => true,
    "mensaje" => "Reasignación completada correctamente"
]);


// 🔥 5. RESETEAR ESTADO DE LA TAREA
$sql5 = "UPDATE tareas SET Estado = 'Pendiente' WHERE id_Tarea = ?";
$stmt5 = $conexion->prepare($sql5);
$stmt5->bind_param("i", $idTarea);
$stmt5->execute();

exit;