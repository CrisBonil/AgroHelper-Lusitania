<?php
require_once "../../config/conexion.php";

$idRolOperario = 1;

$sql = "SELECT id_empleado, nombres, Apellidos
        FROM empleados
        WHERE estado = 'activo'
        AND id_rol1 = ?
        ORDER BY nombres ASC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idRolOperario);
$stmt->execute();

$resultado = $stmt->get_result();

$empleados = [];

while ($fila = $resultado->fetch_assoc()) {
    $empleados[] = $fila;
}

echo json_encode($empleados);