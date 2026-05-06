<?php
require_once "../../config/conexion.php";

// Forzar que devuelva JSON
header("Content-Type: application/json");

// Detectar método
$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    buscarAnimal($conexion);
} elseif ($method === "POST") {
    actualizarAnimal($conexion);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "Método no soportado"
    ]);
    exit;
}

// =======================
// FUNCION PARA BUSCAR
// =======================
function buscarAnimal($conexion) {
    $criterio = $_GET["criterio"] ?? "";
    $valor = $_GET["valor"] ?? "";

    $criteriosValidos = ["nombre", "numero_identificacion", "id_animal"];
    if (!in_array($criterio, $criteriosValidos)) {
        echo json_encode([]);
        exit;
    }

    $sql = "SELECT ganado.*, razas.nombre_raza
            FROM ganado
            LEFT JOIN razas ON ganado.id_raza1 = razas.id_raza
            WHERE ganado.activo = 'Si'
            AND $criterio LIKE ?
            ORDER BY ganado.nombre ASC";

    $stmt = $conexion->prepare($sql);
    if (!$stmt) {
        echo json_encode([
            "success" => false,
            "mensaje" => "Error en prepare: ".$conexion->error
        ]);
        exit;
    }

    $busqueda = "%".$valor."%";
    $stmt->bind_param("s", $busqueda);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $animales = [];
    while($row = $resultado->fetch_assoc()) {
        $animales[] = $row;
    }

    echo json_encode($animales);
    $stmt->close();
    $conexion->close();
    exit;
}

// =======================
// FUNCION PARA ACTUALIZAR
// =======================
function actualizarAnimal($conexion) {
    // Variables seguras usando ?? para evitar warnings
    $id = $_POST["id_animal"] ?? null;
    if (!$id) {
        echo json_encode(["success"=>false,"mensaje"=>"No se recibió el id del animal"]);
        exit;
    }

    $nombre = $_POST["nombre"] ?? '';
    $numero_identificacion = $_POST["numero_identificacion"] ?? '';
    $sexo = $_POST["sexo"] ?? '';
    $id_raza1 = $_POST["id_raza1"] ?? 0;
    $peso_actual = $_POST["peso_actual"] ?? 0;
    $activo = $_POST["activo"] ?? '';
    $estado_animal = $_POST["estado_animal"] ?? '';
    $Fecha_nacimiento = $_POST["Fecha_nacimiento"] ?? null;
    $fecha_Ingreso = $_POST["fecha_Ingreso"] ?? null;
    $Origen = $_POST["Origen"] ?? '';

    $sql = "UPDATE ganado SET
        nombre = ?,
        numero_identificacion = ?,
        sexo = ?,
        id_raza1 = ?,
        peso_actual = ?,
        activo = ?,
        estado_animal = ?,
        Fecha_nacimiento = ?,
        fecha_Ingreso = ?,
        Origen = ?
        WHERE id_animal = ?";

    $stmt = $conexion->prepare($sql);
    if (!$stmt) {
        echo json_encode(["success"=>false,"mensaje"=>"Error en prepare: ".$conexion->error]);
        exit;
    }

    // bind_param: s=string, i=int, d=decimal
    $stmt->bind_param(
        "sssidsssssi",
        $nombre,
        $numero_identificacion,
        $sexo,
        $id_raza1,
        $peso_actual,
        $activo,
        $estado_animal,
        $Fecha_nacimiento,
        $fecha_Ingreso,
        $Origen,
        $id
    );

    if ($stmt->execute()) {
        echo json_encode(["success"=>true,"mensaje"=>"Animal modificado correctamente"]);
    } else {
        echo json_encode(["success"=>false,"mensaje"=>$stmt->error]);
    }

    $stmt->close();
    $conexion->close();
    exit;
}
?>