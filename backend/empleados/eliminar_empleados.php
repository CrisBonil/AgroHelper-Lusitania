<?php

require_once "../../config/conexion.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$method = $_SERVER["REQUEST_METHOD"];

header("Content-Type: application/json");


if($method === "GET"){
    buscarEmpleado($conexion);
}

if($method === "POST"){
    eliminarEmpleado($conexion);
}

function buscarEmpleado($conexion){

$criterio = $_GET["criterio"] ?? "";
$valor = $_GET["valor"] ?? "";
$estado = $_GET["estado"] ?? "activo";

$criteriosValidos = [
"nombres",
"Apellidos",
"NumeroDeIdentidad",
"id_empleado"
];

if(!in_array($criterio,$criteriosValidos)){
    echo json_encode([]);
    exit;
}

$busqueda = "%".$valor."%";

if($estado === "todos"){

    $sql = "SELECT empleados.*, roles.nombre_rol
            FROM empleados
            JOIN roles ON empleados.id_rol1 = roles.id_rol
            WHERE $criterio LIKE ?
            ORDER BY empleados.nombres ASC";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $busqueda);

} else {

    $sql = "SELECT empleados.*, roles.nombre_rol
            FROM empleados
            JOIN roles ON empleados.id_rol1 = roles.id_rol
            WHERE estado = ?
            AND $criterio LIKE ?
            ORDER BY empleados.nombres ASC";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $estado, $busqueda);
}

$stmt->execute();

$resultado = $stmt->get_result();

$empleados = [];

while($row = $resultado->fetch_assoc()){
    $empleados[] = $row;
}

echo json_encode($empleados);

$stmt->close();
exit;



echo json_encode($empleados);

$stmt->close();
exit;

}

function eliminarEmpleado($conexion){

$id = $_POST["id_empleado"] ?? null;
$accion = $_POST["accion"] ?? "desactivar";

if(!$id){
    echo json_encode([
        "success"=>false,
        "mensaje"=>"ID no recibido"
    ]);
    exit;
}

if($accion === "reactivar"){
    $sql = "UPDATE empleados SET estado = 'activo' WHERE id_empleado = ?";
} else {
    $sql = "UPDATE empleados SET estado = 'inactivo' WHERE id_empleado = ?";
}
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);

if($stmt->execute()){

    $mensaje = ($accion === "reactivar") 
        ? "Empleado reactivado correctamente" 
        : "Empleado desactivado correctamente";

    echo json_encode([
        "success"=>true,
        "mensaje"=>$mensaje
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "mensaje"=>$stmt->error
    ]);
}

$stmt->close();
$conexion->close();
exit;
}

?>