<?php
require_once "../../config/conexion.php";

$sql = "SELECT Estado_Asignacion, COUNT(*) as total
        FROM asignaciones
        GROUP BY Estado_Asignacion";

$result = $conexion->query($sql);

$resumen = [
    "Pendiente" => 0,
    "En Progreso" => 0,
    "Completada" => 0,
    "Cancelada" => 0
];

while ($row = $result->fetch_assoc()) {

    $estado = $row["Estado_Asignacion"];

    // 🔥 NORMALIZAR AQUÍ
    if ($estado === "Asignada") {
        $estado = "Pendiente";
    }

    if (isset($resumen[$estado])) {
        $resumen[$estado] += (int)$row["total"];
    }
}

echo json_encode($resumen);