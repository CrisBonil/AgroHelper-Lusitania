<?php

require_once "../../config/conexion.php";

$sql = "SELECT 
            usuarios.id_usuario,
            usuarios.id_empleado,
            usuarios.Username,
            usuarios.estado,
            usuarios.fecha_de_creacion,
            empleados.nombres AS nombre_empleado,
            empleados.Apellidos AS apellido
        FROM usuarios
        INNER JOIN empleados 
        ON usuarios.id_empleado = empleados.id_empleado
        ORDER BY usuarios.id_usuario DESC";

$resultado = $conexion->query($sql);

$usuarios = [];

while ($fila = $resultado->fetch_assoc()) {
    $usuarios[] = $fila;
}

echo json_encode([
    "success" => true,
    "data" => $usuarios
]);

$conexion->close();

?>