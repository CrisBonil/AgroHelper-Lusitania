<?php
require_once '../../config/conexion.php';

$input = json_decode(file_get_contents('php://input'), true);

$idEmpleado = $input['idEmpleado'];
$username = $input['username'];
$password = $input['password']; 
$estado = $input['estado']; 

if(empty($idEmpleado) || empty($username) || empty($password) || empty($estado)) {
    echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios.']);
    exit;
}

$sqlCheck = "SELECT id_usuario FROM usuarios WHERE username = ?";
$stmtCheck = $conexion->prepare($sqlCheck);
$stmtCheck->bind_param("s", $username);
$stmtCheck->execute();
$stmtCheck->store_result();

if($stmtCheck->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'El username ya existe.']);
    exit;
}

$stmtCheck->close();

$passwordHash = Password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (id_empleado, username, Password_hash, estado) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("isss", $idEmpleado, $username, $passwordHash, $estado);

if($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Usuario creado exitosamente.']);
} else {
    echo json_encode(['success' => false, 'message' =>$stmt->error]);
}

$stmt->close();
$conexion->close();

?>