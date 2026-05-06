<?php

require_once "../../config/conexion.php";

$method = $_SERVER["REQUEST_METHOD"];

header("Content-Type: application/json");

if($method === "GET"){
    buscarTarea($conexion);
}

if($method === "POST"){
    actualizarTarea($conexion);
}

function buscarTarea($conexion){

$criterio = $_GET["criterio"] ?? "";
$valor = $_GET["valor"] ?? "";

 $criteriosValidos = ["nombre","Descripcion","Prioridad","Estado","id_tarea"];

    if(!in_array($criterio, $criteriosValidos)){
        echo json_encode([]);
        exit;
    }

    $sql = "SELECT tareas.*, tipo_tarea.nombre AS nombre_tipo
            FROM tareas
            LEFT JOIN tipo_tarea 
            ON tareas.id_tipo = tipo_tarea.id_tipo
            WHERE LOWER(tareas.Estado) = 'pendiente'
            AND LOWER (tareas.$criterio) LIKE LOWER(?)
            ORDER BY tareas.nombre ASC";

$stmt = $conexion->prepare($sql);

$busqueda = "%".trim($valor)."%";
$stmt->bind_param("s",$busqueda);

$stmt->execute();

$resultado = $stmt->get_result();

$tareas = [];

while($row = $resultado->fetch_assoc()){
    $tareas[] = $row;
}

echo json_encode($tareas);

$stmt->close();
exit;

}

function actualizarTarea($conexion){


$id = $_POST["id_Tarea"];

if(empty($id)){
    echo json_encode([
        "success"=>false,
        "mensaje"=>"ID de tarea no recibido"
    ]);
    exit;
}

$tipoTarea = $_POST["id_tipo"];
$nombre = $_POST["nombre"];
$descripcion = $_POST["Descripcion"];
$fechaLimite = $_POST["Fecha_Limite"];
$prioridad = $_POST["Prioridad"];



$fotoNombre = null;

if(isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0){

    //  VALIDAR QUE SEA UNA IMAGEN REAL 
    $tipo = mime_content_type($_FILES["imagen"]["tmp_name"]);

    $permitidos = ["image/jpeg", "image/png", "image/webp"];

    if(!in_array($tipo, $permitidos)){
        echo json_encode([
            "success"=>false,
            "mensaje"=>"Archivo no es una imagen válida"
        ]);
        exit;
    }

$carpetaDestino = "../../uploads/peticionTareas/";
$nombreUnico = time() . "_" . $_FILES["imagen"]["name"];
$rutaFinal = $carpetaDestino . $nombreUnico;
move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaFinal);
$fotoActual = $nombreUnico;
}

if($fotoNombre){

$sql = "UPDATE tareas SET 
id_tipo=?,
nombre=?,
Descripcion=?,
Fecha_Limite=?,
Prioridad=?,
imagen=?
WHERE id_Tarea=?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
"isssssi",
$tipoTarea,
$nombre,
$descripcion,
$fechaLimite,
$prioridad,
$fotoNombre,
$id
);

}else{

$sql = "UPDATE tareas SET 
id_tipo=?,
nombre=?,
Descripcion=?,
Fecha_Limite=?,
Prioridad=?
WHERE id_Tarea=?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
"issssi",
$tipoTarea,
$nombre,
$descripcion,
$fechaLimite,
$prioridad,
$id
);

}

if($stmt->execute()){
    echo json_encode([
        "success"=>true,
        "mensaje"=>"Tarea modificada correctamente"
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