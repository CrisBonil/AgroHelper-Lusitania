<?php
require_once __DIR__ . "/../../config/conexion.php";
require_once __DIR__ . "/../../helpers/auth.php";

//requireAdmin();//

header('Content-Type: application/json');

try {

    $sql = "SELECT t.id_Tarea, t.nombre, t.Descripcion, t.Prioridad
            FROM tareas t
            LEFT JOIN asignaciones a ON t.id_Tarea = a.id_Tarea
            WHERE a.id_Tarea IS NULL";

    $resultado = $conexion->query($sql);

    $tareas = [];

    while ($fila = $resultado->fetch_assoc()) {
        $tareas[] = $fila;
    }

    echo json_encode([
        "success" => true,
        "data" => $tareas
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}