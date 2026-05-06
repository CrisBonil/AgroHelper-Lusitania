<?php

require_once "../../config/conexion.php";

if(isset($_GET["criterio"]) && isset($_GET["valor"])){

    $criterio = $_GET["criterio"];
    $valor = $_GET["valor"];

    $criteriosValidos = [
        "nombre",
        "Prioridad",
        "Estado",
        "id_tarea"
    ];

    if(!in_array($criterio,$criteriosValidos)){
        echo json_encode([]);
        exit;
    }

    $sql = "SELECT tareas.*, tipo_tarea.nombre AS nombre_tipo
            FROM tareas
            LEFT JOIN tipo_tarea 
            ON tareas.id_tipo = tipo_tarea.id_tipo
            WHERE LOWER(tareas.$criterio) LIKE LOWER(?)
            ORDER BY tareas.Descripcion ASC";

    $stmt = $conexion->prepare($sql);

    $busqueda = "%" . trim($valor) . "%";

    $stmt->bind_param("s", $busqueda);

    $stmt->execute();

    $resultado = $stmt->get_result();
   

    $tareas = [];

    while($fila = $resultado->fetch_assoc()){
        $tareas[] = $fila;
    }

    echo json_encode($tareas);

    $stmt->close();
    $conexion->close();
}
?>