<?php

require_once "../../config/conexion.php";

if(isset($_GET["criterio"]) && isset($_GET["valor"])){

    $criterio = $_GET["criterio"];
    $valor = $_GET["valor"];

    $criteriosValidos = [
"nombre",
"numero_identificacion",
"id_animal"
];

if(!in_array($criterio,$criteriosValidos)){
    echo json_encode([]);
    exit;
}

    $sql = "SELECT ganado.*, razas.nombre_raza
            FROM ganado
            LEFT JOIN razas ON ganado.id_raza1 = razas.id_raza
            WHERE ganado.activo = 'Si'
            AND ganado.$criterio LIKE '%$valor%'
            ORDER BY ganado.nombre ASC";


    $resultado = $conexion->query($sql);
    
    if(!$resultado){
    die(json_encode([
        "error" => "Error en SQL",
        "detalle" => $conexion->error
    ]));
    }

    $animales = [];

    while($fila = $resultado->fetch_assoc()){
        $animales[] = $fila;
    }

    echo json_encode($animales);
}
?>