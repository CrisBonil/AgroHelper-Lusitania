<?php
require_once "../../config/conexion.php";

$input = json_decode(file_get_contents("php://input"), true);

$idUsuario = $input['idUsuario'];

// VALIDAR
if(empty($idUsuario)){
    echo json_encode(["success"=>false, "message"=>"ID requerido"]);
    exit;
}

// 1️⃣ Obtener estado actual
$sql = "SELECT estado FROM usuarios WHERE id_usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo json_encode(["success"=>false, "message"=>"Usuario no encontrado"]);
    exit;
}

$row = $result->fetch_assoc();
$estadoActual = $row['estado'];

// 2️⃣ Cambiar estado
$nuevoEstado = ($estadoActual === "Activo") ? "Inactivo" : "Activo";

// 3️⃣ Actualizar
$sqlUpdate = "UPDATE usuarios SET estado = ? WHERE id_usuario = ?";
$stmtUpdate = $conexion->prepare($sqlUpdate);
$stmtUpdate->bind_param("si", $nuevoEstado, $idUsuario);

if($stmtUpdate->execute()){
    echo json_encode(["success"=>true]);
} else {
    echo json_encode(["success"=>false, "message"=>$stmtUpdate->error]);
}

$stmt->close();
$stmtUpdate->close();
$conexion->close();
?>