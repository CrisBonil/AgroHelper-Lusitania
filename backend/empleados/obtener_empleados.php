<?php

require_once "../../config/conexion.php";

if(isset($_GET["criterio"]) && isset($_GET["valor"])){

    $criterio = $_GET["criterio"];
    $valor = $_GET["valor"];

    $criteriosValidos = [
"nombres",
"Apellidos",
"NumeroDeIdentidad",
"id_empleado"
];

if(!in_array($criterio,$criteriosValidos)){
    echo json_encode([]);
    exit;
}

    $sql = "SELECT empleados.*, roles.nombre_rol
            FROM empleados
            LEFT JOIN roles ON empleados.id_rol1 = roles.id_rol
            WHERE empleados.estado = 'activo'
            AND $criterio LIKE '%$valor%'
            ORDER BY empleados.nombres ASC";

    $resultado = $conexion->query($sql);

    $empleados = [];

    while($fila = $resultado->fetch_assoc()){
        $empleados[] = $fila;
    }

    echo json_encode($empleados);
}
?>