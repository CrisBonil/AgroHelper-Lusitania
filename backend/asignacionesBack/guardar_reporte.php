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
if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {

    $extension = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));
    $nombreArchivo = uniqid("img_", true) . "." . $extension;

    move_uploaded_file(
        $_FILES["archivo"]["tmp_name"],
        "../../uploads/evidencias/" . $nombreArchivo
    );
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