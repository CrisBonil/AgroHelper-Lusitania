<?php
session_start();
require_once "../../config/conexion.php";

$input = json_decode(file_get_contents("php://input"), true);

$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

if(empty($username) || empty($password)){
    echo json_encode(["success"=>false, "message"=>"Datos incompletos"]);
    exit;
}

// Buscar usuario
$sql = "SELECT * FROM usuarios WHERE Username = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo json_encode(["success"=>false, "message"=>"Usuario no existe"]);
    exit;
}

$user = $result->fetch_assoc();

// Verificar contraseña
if(password_verify($password, $user['Password_hash'])){
    
    $_SESSION['usuario'] = $user['Username'];
    $_SESSION['id_usuario'] = $user['id_usuario'];
    $_SESSION['id_empleado'] = $user['id_empleado'];
    $_SESSION['rol'] = $user['id_rol'];

echo json_encode([
    "success" => true,
    "rol" => $user['id_rol']
]);

} else {
    echo json_encode(["success"=>false, "message"=>"Contraseña incorrecta"]);
}

$stmt->close();
$conexion->close();
?>