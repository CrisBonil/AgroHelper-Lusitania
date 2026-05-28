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
            $baseSQL = "
                SELECT DISTINCT tareas.*, tipo_tarea.nombre AS nombre_tipo
                FROM tareas
                LEFT JOIN tipo_tarea
                    ON tareas.id_tipo = tipo_tarea.id_tipo
                LEFT JOIN asignaciones
                    ON tareas.id_Tarea = asignaciones.id_Tarea
            ";

    // ==========================
    // FILTRO POR ESTADO
    // ==========================
   $where[] = "asignaciones.id_Tarea IS NULL";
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

    if(!$id){
        respuesta(false, "ID no recibido");
    }

    // ==========================
    // VALIDAR SI YA FUE ASIGNADA
    // ==========================
    $sqlCheck = "SELECT COUNT(*) AS total 
                 FROM asignaciones 
                 WHERE id_Tarea = ?";

    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $id);
    $stmtCheck->execute();

    $resultado = $stmtCheck->get_result();
    $fila = $resultado->fetch_assoc();

    if($fila["total"] > 0){
        respuesta(false, "No se puede eliminar: la tarea ya fue asignada");
    }

    // ==========================
    // DELETE REAL
    // ==========================
    $sql = "DELETE FROM tareas WHERE id_Tarea = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        respuesta(true, "Tarea eliminada correctamente");
    } else {
        respuesta(false, "Error al eliminar", $stmt->error);
    }
}
?>