<?php
header("Content-Type: application/json");

require_once "../../config/conexion.php";
require_once __DIR__ . "/historial.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id_notificacion"] ?? null;

if (!$id) {
    echo json_encode(["success" => false]);
    exit;
}

// obtener asignación antes de marcar
$sqlGet = "
    SELECT id_asignacion
    FROM notificaciones_admin_evidencia
    WHERE id_notificacion = ?
";

$stmt = $conexion->prepare($sqlGet);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

$idAsignacion = $row["id_asignacion"] ?? null;

// marcar vista
$sql = "
UPDATE notificaciones_admin_evidencia
SET estado = 'Vista'
WHERE id_notificacion = ?
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

// historial
if ($idAsignacion) {

    registrarHistorial(
        $conexion,
        $idAsignacion,
        "REVISION_EVIDENCIA",
        "El administrador revisó la evidencia",
        1
    );
}

echo json_encode(["success" => true]);