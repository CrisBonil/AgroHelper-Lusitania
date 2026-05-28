<?php
header("Content-Type: application/json");

require_once(__DIR__ . "/../../config/conexion.php");
require_once(__DIR__ . "/historial.php");

$idAsignacion = $_POST["idAsignacion"] ?? null;

if (!$idAsignacion) {
    echo json_encode([
        "success" => false,
        "mensaje" => "ID inválido"
    ]);
    exit;
}

// validar duplicados
$sqlValidar = "
    SELECT id_solicitud
    FROM solicitudes_evidencia
    WHERE Id_Asignacion = ?
    AND estado = 'Pendiente'
    LIMIT 1
";

$stmt = $conexion->prepare($sqlValidar);
$stmt->bind_param("i", $idAsignacion);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Ya existe una solicitud"
    ]);
    exit;
}

// insertar solicitud
$sql = "
    INSERT INTO solicitudes_evidencia (
        Id_Asignacion,
        visto_operario,
        fecha_visto
    )
    VALUES (?, 0, NULL)
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idAsignacion);

if ($stmt->execute()) {

    $idUsuario = 1; // luego lo conectamos a sesión real

    registrarHistorial(
        $conexion,
        $idAsignacion,
        "SOLICITUD_EVIDENCIA",
        "El administrador solicitó evidencia",
        $idUsuario
    );

    echo json_encode([
        "success" => true,
        "mensaje" => "Solicitud creada"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "mensaje" => "Error"
    ]);
}