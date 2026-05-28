<?php

require_once "../../config/conexion.php";
require_once "../../config/validar_archivo.php";

$tipo_tarea = $_POST["tipoTarea"] ?? "";
$nombre = $_POST["nombre"] ?? "";
$descripcion = $_POST["descripcion"] ?? "";
$fechaLimite = $_POST["fechaLimite"] ?? null;
$Prioridad = $_POST["prioridad"] ?? "";
$estado = "pendiente";

$fotoActual = "";

/* VALIDACIÓN + SUBIDA SEGURA */
if (isset($_FILES["fotoTarea"]) && $_FILES["fotoTarea"]["error"] == 0) {

    list($ok, $error) = validarImagen($_FILES["fotoTarea"]);

 if (!$ok) {
    echo "<script>
        alert('$error');
        window.history.back();
    </script>";
    exit();
}

    $extension = strtolower(
        pathinfo($_FILES["fotoTarea"]["name"], PATHINFO_EXTENSION)
    );

    $nombreUnico = uniqid('tarea_', true) . "." . $extension;

    $rutaDestino = "../../uploads/peticionTareas/" . $nombreUnico;

    if (!is_uploaded_file($_FILES["fotoTarea"]["tmp_name"])) {
    echo "Archivo inválido";
    exit;
    }

    if (!move_uploaded_file($_FILES["fotoTarea"]["tmp_name"], $rutaDestino)) {
        echo "Error al subir archivo";
        exit;
    }


    $fotoActual = $nombreUnico;
}

/* INSERT */
$stmt = $conexion->prepare("INSERT INTO tareas 
(id_tipo, nombre, Descripcion, Fecha_Limite, Prioridad, imagen, Estado)
VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "issssss",
    $tipo_tarea,
    $nombre,
    $descripcion,
    $fechaLimite,
    $Prioridad,
    $fotoActual,
    $estado
);

if ($stmt->execute()) {
    $ultimo_id = $conexion->insert_id;
    header("Location: ../../GestionDeTareas/crear_tarea.php?mensaje=guardado&id_Tarea=".$ultimo_id);
    exit();
} else {
    echo "<script>
        alert('Error al guardar la tarea');
        window.history.back();
    </script>";
    exit();
}