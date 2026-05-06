<?php
require_once "../../config/conexion.php";

// Traer todos los empleados activos
$sql = "SELECT empleados.id_empleado, empleados.nombres AS nombre, empleados.Apellidos AS apellido
        FROM empleados
        WHERE empleados.estado = 'activo'
        ORDER BY empleados.nombres ASC";

$resultado = $conexion->query($sql);

$empleados = [];

if($resultado){
    while($fila = $resultado->fetch_assoc()){
        $empleados[] = $fila;
    }
}

// Devolver JSON
echo json_encode([
    "success" => true,
    "data" => $empleados
]);

$conexion->close();
?>