 <?php
echo "ejecutando..";
require_once "../../config/conexion.php";

$tipo_tarea = $_POST["tipoTarea"] ?? "";
$nombre = $_POST["nombre"] ?? "";
$descripcion = $_POST["descripcion"] ?? "";
$fechaLimite = $_POST["fechaLimite"] ?? null;
$Prioridad = $_POST["prioridad"] ?? "";
$estado = "pendiente";

$fotoActual = "";



if(isset($_FILES["fotoTarea"]) && $_FILES["fotoTarea"]["error"] == 0){
    $nombreOriginal = $_FILES["fotoTarea"]["name"];
    $extension = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
    $nombreUnico = time() . "." . $extension;

$rutaDestino = "../../uploads/peticionTareas/" . $nombreUnico;

move_uploaded_file($_FILES["fotoTarea"]["tmp_name"], $rutaDestino);


$fotoActual = $nombreUnico;
}


$stmt = $conexion->prepare("INSERT INTO tareas 
(id_tipo, nombre, Descripcion, Fecha_Limite, Prioridad, imagen, Estado)
VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("issssss", $tipo_tarea, $nombre, $descripcion, $fechaLimite, $Prioridad, $fotoActual, $estado);

if($stmt->execute()){
    $ultimo_id = $conexion->insert_id;

    header("Location: ../../GestionDeTareas/crear_tarea.php?mensaje=guardado&id_Tarea=".$ultimo_id);
    exit();
} else {
    header("Location: ../../GestionDeTareas/crear_tarea.php?mensaje=error");
    exit();
}
    $ultimo_id = $conexion->insert_id;

    header("Location: ../../GestionDeTareas/crear_tarea.php?mensaje=guardado&id_Tarea=".$ultimo_id);
    
    
    exit();
    

?>