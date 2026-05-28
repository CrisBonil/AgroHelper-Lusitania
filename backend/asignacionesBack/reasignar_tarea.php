<?php
require_once "../../config/conexion.php";
session_start();

$data = json_decode(file_get_contents("php://input"), true);

$idAsignacion = $data["id_asignacion"] ?? null;
$nuevoEmpleado = $data["nuevo_empleado"] ?? null;
$motivo = $data["motivo"] ?? null;

if (!$idAsignacion || !$nuevoEmpleado || !$motivo) {
    echo json_encode(["success" => false, "mensaje" => "Datos incompletos"]);
    exit;
}

// 🔹 1. Obtener asignación actual
$sql = "SELECT id_Tarea, id_empleado 
        FROM asignaciones 
        WHERE Id_Asignacion = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idAsignacion);
$stmt->execute();

$result = $stmt->get_result();
$asignacion = $result->fetch_assoc();

if (!$asignacion) {
    echo json_encode(["success" => false, "mensaje" => "Asignación no encontrada"]);
    exit;
}

$idTarea = $asignacion["id_Tarea"];
$empleadoAnterior = $asignacion["id_empleado"];

/* ======================================================
   🔥 TRANSACCIÓN SEGURA
====================================================== */
$conexion->begin_transaction();

try {

    // 🔹 2. Cancelar asignación actual
    $sql2 = "UPDATE asignaciones 
             SET Estado_Asignacion = 'Cancelada' 
             WHERE Id_Asignacion = ?";

    $stmt2 = $conexion->prepare($sql2);
    $stmt2->bind_param("i", $idAsignacion);
    $stmt2->execute();

    // 🔥 3. EVITAR DUPLICADOS ACTIVOS (IMPORTANTE)
    $sqlCheck = "SELECT Id_Asignacion 
                 FROM asignaciones 
                 WHERE id_Tarea = ? 
                 AND Estado_Asignacion IN ('Asignada', 'En Progreso')
                 LIMIT 1";

    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $idTarea);
    $stmtCheck->execute();
    $resCheck = $stmtCheck->get_result();

    if ($resCheck->num_rows > 0) {

        $dup = $resCheck->fetch_assoc();

        // cancelar la anterior activa (si existe)
        $sqlCancel = "UPDATE asignaciones 
                      SET Estado_Asignacion = 'Cancelada'
                      WHERE Id_Asignacion = ?";

        $stmtCancel = $conexion->prepare($sqlCancel);
        $stmtCancel->bind_param("i", $dup["Id_Asignacion"]);
        $stmtCancel->execute();
    }

    // 🔹 4. Crear nueva asignación
    $sql3 = "INSERT INTO asignaciones 
    (id_empleado, id_Tarea, Fecha_Asignacion, Estado_Asignacion)
    VALUES (?, ?, CURDATE(), 'Asignada')";

    $stmt3 = $conexion->prepare($sql3);
    $stmt3->bind_param("ii", $nuevoEmpleado, $idTarea);
    $stmt3->execute();

    $idNuevaAsignacion = $stmt3->insert_id;

    // 🔹 5. Historial (registro del evento)
    $idUsuario = $_SESSION['id_usuario'] ?? null;

    $sql4 = "INSERT INTO historial_asignaciones 
    (id_asignacion, id_asignacion_anterior, id_asignacion_nueva, accion, motivo, fecha, id_usuario)
    VALUES (?, ?, ?, 'Reasignada', ?, NOW(), ?)";

    $stmt4 = $conexion->prepare($sql4);
    $stmt4->bind_param(
        "iiisi",
        $idAsignacion,
        $idAsignacion,
        $idNuevaAsignacion,
        $motivo,
        $idUsuario
    );

    $stmt4->execute();

    // 🔹 6. Reset estado de tarea
    $sql5 = "UPDATE tareas SET Estado = 'Asignada' WHERE id_Tarea = ?";
    $stmt5 = $conexion->prepare($sql5);
    $stmt5->bind_param("i", $idTarea);
    $stmt5->execute();

    $conexion->commit();

    echo json_encode([
        "success" => true,
        "mensaje" => "Reasignación completada correctamente"
    ]);

} catch (Exception $e) {

    $conexion->rollback();

    echo json_encode([
        "success" => false,
        "mensaje" => "Error en reasignación"
    ]);
}
?>