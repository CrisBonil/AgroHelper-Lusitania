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
$sql = "SELECT u.*, e.nombres, e.apellidos
        FROM usuarios u
        INNER JOIN empleados e ON u.id_empleado = e.id_empleado
        WHERE u.Username = ?
        AND u.estado = 'Activo'";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo json_encode(["success"=>false, "message"=>"Usuario o Contraseña incorrectos"]);
    exit;
}

$user = $result->fetch_assoc();

// Verificar contraseña
if(password_verify($password, $user['Password_hash'])){
    // buscar datos del empleado
$sqlEmp = "SELECT nombres, Apellidos FROM empleados WHERE id_empleado = ?";
$stmtEmp = $conexion->prepare($sqlEmp);
$stmtEmp->bind_param("i", $user['id_empleado']);
$stmtEmp->execute();
$resEmp = $stmtEmp->get_result();
$emp = $resEmp->fetch_assoc();
    
$_SESSION['usuario'] = $user['Username'];
$_SESSION['id_usuario'] = $user['id_usuario'];
$_SESSION['id_empleado'] = $user['id_empleado'];
$_SESSION['rol'] = $user['id_rol'];

$_SESSION['nombre'] = $emp['nombres'];
$_SESSION['apellido'] = $emp['Apellidos'];

echo json_encode([
    "success" => true,
    "rol" => $user['id_rol'],
    "idEmpleado" => $user['id_empleado'],
    "username" => $user['Username']
]);

} else {
    echo json_encode(["success"=>false, "message"=>"Usuario o Contraseña incorrectos"]);
}

$stmt->close();
$conexion->close();
?>