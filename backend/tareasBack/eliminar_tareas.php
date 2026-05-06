<?php

require_once "../../config/conexion.php";

header("Content-Type: application/json");

$method = $_SERVER["REQUEST_METHOD"];

try {

    if ($method === "GET") {
        buscarTarea($conexion);
    } elseif ($method === "POST") {
        eliminarTarea($conexion);
    } else {
        respuesta(false, "Método no permitido");
    }

} catch (Exception $e) {
    respuesta(false, "Error del servidor", $e->getMessage());
}

// ==========================
// FUNCIÓN RESPUESTA ESTÁNDAR
// ==========================
function respuesta($success, $mensaje = "", $error = "", $data = []) {
    echo json_encode([
        "success" => $success,
        "mensaje" => $mensaje,
        "error" => $error,
        "data" => $data
    ]);
    exit;
}

// ==========================
// BUSCAR TAREAS
// ==========================
function buscarTarea($conexion){

    $criterio = trim($_GET["criterio"] ?? "");
    $valor = trim($_GET["valor"] ?? "");
    $estado = $_GET["estado"] ?? "Pendiente";

    // 🔒 Validar columnas permitidas
    $criteriosValidos = ["nombre", "Prioridad", "Estado", "id_Tarea"];

    if(!in_array($criterio, $criteriosValidos)){
        respuesta(false, "Criterio no válido");
    }

    $busqueda = "%$valor%";

    // ==========================
    // QUERY BASE
    // ==========================
    $baseSQL = "SELECT tareas.*, tipo_tarea.nombre AS nombre_tipo
                FROM tareas
                LEFT JOIN tipo_tarea
                ON tareas.id_tipo = tipo_tarea.id_tipo";

    // ==========================
    // FILTRO POR ESTADO
    // ==========================
    $where = [];
    $params = [];
    $types = "";

    if($estado !== "todos"){
        $where[] = "tareas.Estado = ?";
        $params[] = $estado;
        $types .= "s";
    }

    // ==========================
    // FILTRO POR CRITERIO
    // ==========================
    if($criterio === "id_Tarea"){
        $where[] = "tareas.id_Tarea = ?";
        $params[] = intval($valor);
        $types .= "i";
    } else {
        $where[] = "LOWER(tareas.$criterio) LIKE LOWER(?)";
        $params[] = $busqueda;
        $types .= "s";
    }

    // ==========================
    // ARMAR QUERY FINAL
    // ==========================
    if(count($where) > 0){
        $baseSQL .= " WHERE " . implode(" AND ", $where);
    }

    $baseSQL .= " ORDER BY tareas.nombre ASC";

    $stmt = $conexion->prepare($baseSQL);

    if($types){
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    $tareas = [];

    while($row = $resultado->fetch_assoc()){
        $tareas[] = $row;
    }

    respuesta(true, "Consulta exitosa", "", $tareas);
}

// ==========================
// ELIMINAR / REACTIVAR TAREA
// ==========================
function eliminarTarea($conexion){

    $id = $_POST["id_Tarea"] ?? null;
    $accion = $_POST["accion"] ?? "desactivar";

    if(!$id){
        respuesta(false, "ID no recibido");
    }

    // 🔧 Estado correcto y consistente
    $nuevoEstado = ($accion === "reactivar") ? "Pendiente" : "Completada";

    $sql = "UPDATE tareas SET Estado = ? WHERE id_Tarea = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("si", $nuevoEstado, $id);

    if($stmt->execute()){

        $mensaje = ($accion === "reactivar") 
            ? "Tarea reactivada correctamente" 
            : "Tarea completada correctamente";

        respuesta(true, $mensaje);

    } else {
        respuesta(false, "Error al actualizar", $stmt->error);
    }
}
?>