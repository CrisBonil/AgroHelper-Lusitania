<?php

require_once "../../config/conexion.php";
require_once "../../config/validar_archivo.php";

$method = $_SERVER["REQUEST_METHOD"];

header("Content-Type: application/json");

if($method === "GET"){
    buscarEmpleado($conexion);
}

if($method === "POST"){
    actualizarEmpleado($conexion);
}

function buscarEmpleado($conexion){

$criterio = $_GET["criterio"] ?? "";
$valor = $_GET["valor"] ?? "";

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

    $sql = "SELECT empleados.*, roles.nombre_rol
            FROM empleados
            LEFT JOIN roles ON empleados.id_rol1 = roles.id_rol
            WHERE empleados.estado = 'activo'
            AND $criterio LIKE ?
            ORDER BY empleados.nombres ASC";

$stmt = $conexion->prepare($sql);

$busqueda = "%".$valor."%";
$stmt->bind_param("s",$busqueda);

$stmt->execute();

$resultado = $stmt->get_result();

$empleados = [];

while($row = $resultado->fetch_assoc()){
    $empleados[] = $row;
}

echo json_encode($empleados);

$stmt->close();
exit;

}

function actualizarEmpleado($conexion){


$id = $_POST["id_empleado"];
$nombres = $_POST["nombres"];
$apellidos = $_POST["apellidos"];
$rol = $_POST["tipo_rol"];
$tipo_documento = $_POST["tipo_documento"];
$numero_id = $_POST["NumeroDeIdentidad"];
$fecha_nacimiento = $_POST["fechaDeNacimiento"];
$correo = $_POST["EMail"];
$ciudad = $_POST["ciudadDeOrigen"];
$salario = $_POST["salario"];
$hijos = $_POST["NumeroDeHijos"];

$fotoNombre = null;

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {

    list($ok, $error) = validarImagen($_FILES["foto"]);

    if (!$ok) {
        echo json_encode([
            "success" => false,
            "mensaje" => $error
        ]);
        exit();
    }

    $carpetaDestino = "../../uploads/empleados/";

    $extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

    $fotoNombre = uniqid("emp_", true) . "." . $extension;

    $rutaFinal = $carpetaDestino . $fotoNombre;

    if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $rutaFinal)) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Error al subir la imagen"
        ]);
        exit();
    }
}
if($fotoNombre){

$sql = "UPDATE empleados SET 
nombres=?,
Apellidos=?,
id_rol1=?,
tipo_documento=?,
NumeroDeIdentidad=?,
fechaDeNacimiento=?,
EMail=?,
ciudadDeOrigen=?,
salario=?,
NumeroDeHijos=?,
foto=?
WHERE id_empleado=?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
"ssiiisssissi",
$nombres,
$apellidos,
$rol,
$tipo_documento,
$numero_id,
$fecha_nacimiento,
$correo,
$ciudad,
$salario,
$hijos,
$fotoNombre,
$id
);

}else{

$sql = "UPDATE empleados SET 
nombres=?,
Apellidos=?,
id_rol1=?,
tipo_documento=?,
NumeroDeIdentidad=?,
fechaDeNacimiento=?,
EMail=?,
ciudadDeOrigen=?,
salario=?,
NumeroDeHijos=?
WHERE id_empleado=?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
"ssiiisssisi",
$nombres,
$apellidos,
$rol,
$tipo_documento,
$numero_id,
$fecha_nacimiento,
$correo,
$ciudad,
$salario,
$hijos,
$id
);

}

if($stmt->execute()){
    echo json_encode([
        "success"=>true,
        "mensaje"=>"Empleado modificado correctamente"
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "mensaje"=>$stmt->error
    ]);
}

$stmt->close();
$conexion->close();

}