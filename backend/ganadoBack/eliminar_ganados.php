<?php

require_once "../../config/conexion.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$method = $_SERVER["REQUEST_METHOD"];

header("Content-Type: application/json");


if($method === "GET"){
    buscarAnimal($conexion);
}

if($method === "POST"){
    eliminarAnimal($conexion);
}

function buscarAnimal($conexion){

$criterio = $_GET["criterio"] ?? "";
$valor = $_GET["valor"] ?? "";
$estado = $_GET["estado"] ?? "activo";

if($estado === "activo"){
    $estadoDB = "Si";
} elseif($estado === "inactivo"){
    $estadoDB = "No";
}


$criteriosValidos = [
"nombre",
"numero_identificacion",
"id_animal"
];

if(!in_array($criterio,$criteriosValidos)){
    echo json_encode([]);
    exit;
}

$busqueda = "%".$valor."%";

if($estado === "todos"){

    $sql = "SELECT ganado.*, razas.nombre_raza
            FROM ganado
            JOIN razas ON ganado.id_raza1 = razas.id_raza
            WHERE $criterio LIKE ?
            ORDER BY ganado.nombre ASC";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $busqueda);

} else {

    $sql = "SELECT ganado.*, razas.nombre_raza
            FROM ganado
            JOIN razas ON ganado.id_raza1 = razas.id_raza
            WHERE activo = ?
            AND $criterio LIKE ?
            ORDER BY ganado.nombre ASC";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $estadoDB, $busqueda);
}

$stmt->execute();

$resultado = $stmt->get_result();

$animales = [];

while($row = $resultado->fetch_assoc()){
    $animales[] = $row;
}

echo json_encode($animales);

$stmt->close();
exit;
}

function eliminarAnimal($conexion){

$id = $_POST["id_animal"] ?? null;
$accion = $_POST["accion"] ?? "desactivar";

if(!$id){
    echo json_encode([
        "success"=>false,
        "mensaje"=>"ID no recibido"
    ]);
    exit;
}

if($accion === "reactivar"){
    $sql = "UPDATE ganado SET activo = 'Si' WHERE id_animal = ?";
} else {
    $sql = "UPDATE ganado SET activo = 'No' WHERE id_animal = ?";
}
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);

if($stmt->execute()){

    $mensaje = ($accion === "reactivar") 
        ? "Animal reactivado correctamente" 
        : "Animal desactivado correctamente";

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