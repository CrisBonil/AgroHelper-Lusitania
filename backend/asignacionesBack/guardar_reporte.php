<?php
require_once "../../config/conexion.php";
require_once __DIR__ . "/historial.php";

header("Content-Type: application/json");

$idAsignacion = $_POST["id_asignacion"] ?? null;
$descripcion  = $_POST["descripcion"] ?? null;
$estado       = $_POST["estado"] ?? null;

if (!$idAsignacion || !$descripcion) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Datos incompletos"
    ]);
    exit;
} 

$nombreArchivo = null;

// archivo
// archivo
if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {

    $archivo = $_FILES["archivo"];
    $maxSize = 5 * 1024 * 1024;

if ($archivo["size"] > $maxSize) {

    echo json_encode([
        "success" => false,
        "mensaje" => "La imagen supera el tamaño permitido"
    ]);
    exit;
}

    // extensiones permitidas
    $extensionesPermitidas = ["jpg", "jpeg", "png", "webp", "jfif"];

    // mime types permitidos
    $mimesPermitidos = [
        "image/jpeg",
        "image/png",
        "image/webp"
    ];

    // obtener extensión
    $extension = strtolower(
        pathinfo($archivo["name"], PATHINFO_EXTENSION)
    );

    // validar extensión
    if (!in_array($extension, $extensionesPermitidas)) {

        echo json_encode([
            "success" => false,
            "mensaje" => "Formato de archivo no permitido"
        ]);
        exit;
    }

    // validar mime real
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $archivo["tmp_name"]);
    finfo_close($finfo);

    if (!in_array($mime, $mimesPermitidos)) {

        echo json_encode([
            "success" => false,
            "mensaje" => "Tipo de archivo inválido"
        ]);
        exit;
    }

    // validar que sea imagen real
    if (!getimagesize($archivo["tmp_name"])) {

        echo json_encode([
            "success" => false,
            "mensaje" => "El archivo no es una imagen válida"
        ]);
        exit;
    }

    // nombre seguro
    $nombreArchivo = uniqid("img_", true) . "." . $extension;

    // mover archivo
    $rutaDestino = "../../uploads/evidencias/" . $nombreArchivo;

    if (!move_uploaded_file(
        $archivo["tmp_name"],
        $rutaDestino
    )) {

        echo json_encode([
            "success" => false,
            "mensaje" => "Error al guardar archivo"
        ]);
        exit;
    }
}

// INSERT evidencia
$sql = "
INSERT INTO evidencias_asignacion
(id_Asignacion1, Ruta_Archivo, Fecha_Subida, Descripcion)
VALUES (?, ?, NOW(), ?)
";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("iss", $idAsignacion, $nombreArchivo, $descripcion);

if ($stmt->execute()) {

    $idUsuario = 1;

    registrarHistorial(
        $conexion,
        $idAsignacion,
        "ENVIO_EVIDENCIA",
        "El operario envió evidencia",
        $idUsuario
    );

    // notificación admin
    $sqlNoti = "
        INSERT INTO notificaciones_admin_evidencia (id_asignacion)
        VALUES (?)
    ";

    $stmtNoti = $conexion->prepare($sqlNoti);
    $stmtNoti->bind_param("i", $idAsignacion);
    $stmtNoti->execute();

    // estado
    if ($estado) {
        $sql2 = "
            UPDATE asignaciones
            SET Estado_Asignacion = ?
            WHERE id_Asignacion = ?
        ";

        $stmt2 = $conexion->prepare($sql2);
        $stmt2->bind_param("si", $estado, $idAsignacion);
        $stmt2->execute();
    }

    echo json_encode([
        "success" => true,
        "mensaje" => "Reporte guardado"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "mensaje" => "Error en BD"
    ]);
}