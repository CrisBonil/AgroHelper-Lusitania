<?php
require_once "../../config/conexion.php";

$input = json_decode(file_get_contents("php://input"), true);

$idUsuario  = $input['idUsuario'];
$idEmpleado = $input['idEmpleado'];
$username   = $input['username'];
$estado     = $input['estado'];
$password   = $input['password'];

// Validaciones básicas
if(empty($idUsuario) || empty($idEmpleado) || empty($username)){
    echo json_encode(["success"=>false, "message"=>"Datos incompletos"]);
    exit;
}

// 1️⃣ Revisar si el username ya existe en otro usuario
$sqlCheck = "SELECT id_usuario FROM usuarios WHERE username = ? AND id_usuario != ?";
$stmtCheck = $conexion->prepare($sqlCheck);
$stmtCheck->bind_param("si", $username, $idUsuario);
$stmtCheck->execute();
$stmtCheck->store_result();

if($stmtCheck->num_rows > 0){
    echo json_encode(["success"=>false, "message"=>"El username ya está en uso"]);
    exit;
}
$stmtCheck->close();

// 2️⃣ Preparar UPDATE
if(!empty($password)){
    $passwordHash = Password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios SET id_empleado=?, username=?, estado=?, Password_hash=? WHERE id_usuario=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("isssi", $idEmpleado, $username, $estado, $passwordHash, $idUsuario);
} else {
    $sql = "UPDATE usuarios SET id_empleado=?, username=?, estado=? WHERE id_usuario=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("issi", $idEmpleado, $username, $estado, $idUsuario);
}

// Ejecutar y devolver respuesta
if($stmt->execute()){
    echo json_encode(["success"=>true]);
} else {
    echo json_encode(["success"=>false, "message"=>$stmt->error]);
}

$stmt->close();
$conexion->close();
?>