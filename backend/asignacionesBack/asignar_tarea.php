<?php
require_once __DIR__ . "/../../config/conexion.php";
require_once __DIR__ . "/../../helpers/auth.php";

requireAdmin();

$data = json_decode(file_get_contents("php://input"), true);


$idTarea = $data['id_tarea'] ?? null;
$idEmpleado = $data['nuevo_empleado'] ?? null;
$motivo = $data['motivo'] ?? '';

if (!$idTarea || !$idEmpleado) {
    echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    exit;
}

// insertar asignación
$sql = "INSERT INTO asignaciones (id_Tarea, id_empleado, Estado_Asignacion, Fecha_Asignacion)
VALUES (?, ?, 'Asignada', NOW())";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $idTarea, $idEmpleado);

if ($stmt->execute()) {
    $idAsignacion = $stmt->insert_id;

$sqlHistorial = "INSERT INTO historial_asignaciones 
(id_asignacion, accion, motivo, fecha) 
VALUES (?, 'Asignada', ?, NOW())";

$stmtHistorial = $conexion->prepare($sqlHistorial);
$stmtHistorial->bind_param("is", $idAsignacion, $motivo);
$stmtHistorial->execute();
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => $stmt->error]);
}