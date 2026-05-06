<?php
require_once "../../config/conexion.php";

$idAsignacion = $_POST["id_asignacion"] ?? null;
$descripcion = $_POST["descripcion"] ?? null;
$estado = $_POST["estado"] ?? null;

if(!$idAsignacion || !$descripcion){
    echo "Datos incompletos";
    exit;
}

$nombreArchivo = null;

if(isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0){

    $extension = pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION);
    $nombreArchivo = time() . "." . $extension;

    $rutaDestino = "../../uploads/evidencias/" . $nombreArchivo;

    if(!move_uploaded_file($_FILES["archivo"]["tmp_name"], $rutaDestino)){
        echo "Error al subir archivo";
        exit;
    }
}

// INSERTAR
$sql = "INSERT INTO evidencias_asignacion 
(id_Asignacion1, Ruta_Archivo, Fecha_Subida, Descripcion)
VALUES (?, ?, NOW(), ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("iss", $idAsignacion, $nombreArchivo, $descripcion);

if($stmt->execute()){

    // 🔄 actualizar estado (esto era lo que te faltaba)
    if($estado){
        $sql2 = "UPDATE asignaciones SET Estado_Asignacion = ? WHERE id_asignacion = ?";
        $stmt2 = $conexion->prepare($sql2);
        $stmt2->bind_param("si", $estado, $idAsignacion);
        $stmt2->execute();
    }

    echo "Reporte guardado correctamente";

}else{
    echo "Error al guardar en BD";
}