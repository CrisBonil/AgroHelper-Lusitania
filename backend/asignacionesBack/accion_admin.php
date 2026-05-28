<?php
require_once "../../helpers/auth.php";
require_once "../../config/conexion.php";
requireAdmin();

$data = json_decode(file_get_contents("php://input"), true);

$idAsignacion = $data["id_asignacion"] ?? null;
$accion = $data["accion"] ?? null;
$motivo = $data["motivo"] ?? null;
$idUsuario = $_SESSION["id_usuario"];

if(!$idAsignacion || !$accion || !$motivo){
    echo "Datos incompletos";
    exit;
}



$sqlCheck = "SELECT Estado_Asignacion, id_Tarea
             FROM asignaciones
             WHERE Id_Asignacion = ?";
$stmtCheck = $conexion->prepare($sqlCheck);
$stmtCheck->bind_param("i", $idAsignacion);
$stmtCheck->execute();

$result = $stmtCheck->get_result();
$fila = $result->fetch_assoc();

if (!$fila) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Asignación no encontrada"
    ]);
    exit;
}

$estadoActual = $fila["Estado_Asignacion"];
$idTarea = $fila["id_Tarea"];

// 🔒 VALIDACIONES DE NEGOCIO

if ($accion === "cancelar" && $estadoActual === "Cancelada") {
    echo json_encode([
        "success" => false,
        "mensaje" => "La tarea ya está cancelada"
    ]);
    exit;
}

if ($accion === "reabrir" && $estadoActual !== "Cancelada") {
    echo json_encode([
        "success" => false,
        "mensaje" => "Solo puedes reabrir tareas canceladas"
    ]);
    exit;
}

// Definir estado según acción
if ($accion === "cancelar") {
    $nuevoEstado = "Cancelada";
    $accionTexto = "Cancelación";
} 
else if ($accion === "reabrir") {
    $nuevoEstado = "Asignada";
    $accionTexto = "Reapertura";
}  
 else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Acción inválida"
    ]);
    exit;
}
// 1. Actualizar estado
$sql = "UPDATE asignaciones 
        SET Estado_Asignacion = ? 
        WHERE Id_Asignacion = ?";

        $sqlTarea = "UPDATE tareas
             SET Estado = ?
             WHERE Id_Tarea = ?";

$stmtTarea = $conexion->prepare($sqlTarea);
$stmtTarea->bind_param("si", $nuevoEstado, $idTarea);
$stmtTarea->execute();

$stmt = $conexion->prepare($sql);
$stmt->bind_param("si", $nuevoEstado, $idAsignacion);
$stmt->execute();

// 2. Guardar historial
$sql2 = "INSERT INTO historial_asignaciones (id_Asignacion, accion, motivo, id_usuario)
         VALUES (?, ?, ?, ?)";
         error_log("HISTORIAL INSERTADO: " . $idAsignacion . " - " . $accionTexto);

$accionTexto = $accionTexto ?? 'acción';

$stmt2 = $conexion->prepare($sql2);
$stmt2->bind_param("issi", $idAsignacion, $accionTexto, $motivo, $idUsuario);
if (!$stmt2->execute()) {
    error_log("ERROR INSERT HISTORIAL: " . $stmt2->error);
}

echo json_encode([
    "success" => true,
    "mensaje" => "Acción realizada correctamente"
]);
?>