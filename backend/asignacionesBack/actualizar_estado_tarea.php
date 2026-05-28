<?php
session_start();
require_once "../../config/conexion.php";

// 🔒 Validar sesión básica
if (!isset($_SESSION['id_empleado']) || !isset($_SESSION['id_usuario'])) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Sesión no válida"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

// 🔥 AHORA SOPORTA AMBOS
$id_tarea = $data['id_Tarea'] ?? null;
$id_asignacion = $data['id_asignacion'] ?? null;
$nuevo_estado = $data['estado'] ?? null;

$id_empleado = $_SESSION['id_empleado'];
$idUsuario = $_SESSION['id_usuario'];

if ((!$id_tarea && !$id_asignacion) || !$nuevo_estado) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Datos incompletos"
    ]);
    exit;
}

// ==========================================
// 🔍 1. OBTENER ASIGNACIÓN (PRIORIDAD AL ID_ASIGNACION)
// ==========================================

if ($id_asignacion) {

    $sqlCheck = "SELECT Id_Asignacion, Estado_Asignacion, id_Tarea 
                 FROM asignaciones 
                 WHERE Id_Asignacion = ?";

    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bind_param("i", $id_asignacion);

} else {

    // 🔄 COMPATIBILIDAD CON ADMIN
    $sqlCheck = "SELECT Id_Asignacion, Estado_Asignacion, id_Tarea
                FROM asignaciones
                WHERE id_Tarea = ?
                AND id_empleado = ?
                AND Estado_Asignacion IN ('Asignada', 'En Progreso')
                ORDER BY Id_Asignacion DESC
                LIMIT 1;";

    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bind_param("ii", $id_tarea, $id_empleado);
}

$stmtCheck->execute();
$result = $stmtCheck->get_result();
$fila = $result->fetch_assoc();

if (!$fila) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Asignación no encontrada"
    ]);
    exit;
}

$idAsignacion = $fila["Id_Asignacion"];
$estadoActual = $fila["Estado_Asignacion"];
$id_tarea_real = $fila["id_Tarea"];

// ⛔ Evitar cambios innecesarios
if ($estadoActual === $nuevo_estado) {
    echo json_encode([
        "success" => false,
        "mensaje" => "El estado ya es el mismo"
    ]);
    exit;
}

// ==========================================
// 🔄 2. ACTUALIZAR ESTADO EN ASIGNACIONES (PRINCIPAL)
// ==========================================

$sql2 = "UPDATE asignaciones 
         SET Estado_Asignacion = ? 
         WHERE Id_Asignacion = ?";

$stmt2 = $conexion->prepare($sql2);
$stmt2->bind_param("si", $nuevo_estado, $idAsignacion);
$stmt2->execute();

// ==========================================
// 🔄 3. (OPCIONAL PERO MANTENIDO) ACTUALIZAR EN TAREAS
// ==========================================

$sql1 = "UPDATE tareas SET Estado = ? WHERE id_Tarea = ?";
$stmt1 = $conexion->prepare($sql1);
$stmt1->bind_param("si", $nuevo_estado, $id_tarea_real);
$stmt1->execute();

// ==========================================
// 🧠 4. DEFINIR ACCIÓN
// ==========================================

if ($nuevo_estado === "En Progreso") {
    $accion = "Inicio";
} elseif ($nuevo_estado === "Completada") {
    $accion = "Completada";
} elseif ($nuevo_estado === "Cancelada") {
    $accion = "Cancelada";
} else {
    $accion = "Cambio";
}

$motivo = "Cambio de estado por operario";

// ==========================================
// 🔒 5. EVITAR DUPLICADOS EN HISTORIAL
// ==========================================

$sqlUltimo = "SELECT accion, fecha 
              FROM historial_asignaciones 
              WHERE id_Asignacion = ?
              ORDER BY fecha DESC 
              LIMIT 1";

$stmtUltimo = $conexion->prepare($sqlUltimo);
$stmtUltimo->bind_param("i", $idAsignacion);
$stmtUltimo->execute();
$resUltimo = $stmtUltimo->get_result();
$ultimo = $resUltimo->fetch_assoc();

if ($ultimo && $ultimo["accion"] === $accion) {

    $fechaUltima = new DateTime($ultimo["fecha"]);
    $ahora = new DateTime();

    $diff = $ahora->getTimestamp() - $fechaUltima->getTimestamp();

    if ($diff < 5) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Acción duplicada evitada"
        ]);
        exit;
    }
}

// ==========================================
// 📝 6. GUARDAR HISTORIAL
// ==========================================

$sqlHist = "INSERT INTO historial_asignaciones 
(id_asignacion, accion, motivo, id_usuario, estado_anterior, estado_nuevo)
VALUES (?, ?, ?, ?, ?, ?)";

$stmtHist = $conexion->prepare($sqlHist);
$stmtHist->bind_param(
    "ississ",
    $idAsignacion,
    $accion,
    $motivo,
    $idUsuario,
    $estadoActual,
    $nuevo_estado
);

$stmtHist->execute();

// ==========================================
// ✅ RESPUESTA FINAL
// ==========================================

echo json_encode([
    "success" => true,
    "mensaje" => "Estado actualizado correctamente"
]);