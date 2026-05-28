<?php

header("Content-Type: application/json");
require_once "../../config/conexion.php";
require_once __DIR__ . "/../asignacionesBack/historial.php";

$data = json_decode(file_get_contents("php://input"), true);

$idEmpleado = $data["idEmpleado"] ?? null;
$modulo = $data["modulo"] ?? null;

if (!$idEmpleado || !$modulo) {
    echo json_encode(["success" => false, "mensaje" => "Datos incompletos"]);
    exit;
}





/* 🔍 VERIFICAR PENDIENTES */
$sql = "
SELECT COUNT(*) as pendientes
FROM solicitudes_evidencia se
INNER JOIN asignaciones a ON se.Id_Asignacion = a.Id_Asignacion
WHERE a.id_empleado = ?
AND se.estado = 'Pendiente'
AND (
    se.fecha_reactivacion IS NULL
    OR se.fecha_reactivacion <= NOW()
)
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idEmpleado);
$stmt->execute();

$result = $stmt->get_result()->fetch_assoc();

$tienePendientes = $result["pendientes"] > 0;


/* 💾 INSERT ACCESO */
$sqlInsert = "
INSERT INTO accesos_modulo_operario
(id_empleado, modulo, fecha_acceso, tenia_solicitudes_pendientes)
VALUES (?, ?, NOW(), 1)
";

$stmt2 = $conexion->prepare($sqlInsert);
$stmt2->bind_param("is", $idEmpleado, $modulo);

if ($stmt2->execute()) {



/* 🔍 OBTENER ASIGNACIONES CON SOLICITUDES PENDIENTES */
$sqlPendientes = "
SELECT se.id_solicitud, se.Id_Asignacion
FROM solicitudes_evidencia se
INNER JOIN asignaciones a
    ON se.Id_Asignacion = a.Id_Asignacion
WHERE a.id_empleado = ?
AND se.estado = 'Pendiente'
AND se.visto_operario = 0
AND (
    se.fecha_reactivacion IS NULL
    OR se.fecha_reactivacion <= NOW()
)
";

$stmtPendientes = $conexion->prepare($sqlPendientes);

$stmtPendientes->bind_param("i", $idEmpleado);

$stmtPendientes->execute();

$resultPendientes = $stmtPendientes->get_result();


while ($fila = $resultPendientes->fetch_assoc()) {

    $idSolicitud = $fila["id_solicitud"];

    // 👁️ marcar solicitud como vista
$sqlVista = "
UPDATE solicitudes_evidencia
SET visto_operario = 1,
    fecha_visto = NOW(),
    fecha_vista_operario = NOW()
WHERE id_solicitud = ?
";

    $stmtVista = $conexion->prepare($sqlVista);

    $stmtVista->bind_param("i", $idSolicitud);

    $stmtVista->execute();

    // 📝 historial
    registrarHistorial(
        $conexion,
        $fila["Id_Asignacion"],
        "SOLICITUD_VISTA_OPERARIO",
        "El operario visualizó la solicitud de evidencia",
        $idEmpleado
    );
}
$stmtPendientes->close();
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}

$conexion->close();