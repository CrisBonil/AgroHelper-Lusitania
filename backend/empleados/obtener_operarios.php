<?php
require_once "../../config/conexion.php";

$sql = "SELECT id_empleado, nombres, Apellidos
        FROM empleados
        WHERE estado = 'activo'
        AND id_rol1 != 6
        ORDER BY nombres ASC";

$stmt = $conexion->prepare($sql);

$stmt->execute();

$resultado = $stmt->get_result();

$empleados = [];

while ($fila = $resultado->fetch_assoc()) {
    $empleados[] = $fila;
}

echo json_encode($empleados);