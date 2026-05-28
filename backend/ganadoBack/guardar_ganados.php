<?php
echo "ejecutando..";
require_once "../../config/conexion.php";

// 🔴 SEGURIDAD: evitar undefined index
$nombres = $_POST["nombres"] ?? null;
$identificacion = $_POST["Nidentificacion"] ?? null;
$sexo = $_POST["sexo"] ?? null;
$raza = $_POST["raza"] ?? null;
$peso_actual = $_POST["peso_actual"] ?? null;
$activo = $_POST["activo"] ?? null;
$estado = $_POST["estado"] ?? null;
$fechaNacimiento = $_POST["fechaNacimiento"] ?? null;
$fecha_ingreso = $_POST["fechaIngreso"] ?? null;
$origen = $_POST["origen"] ?? null;

// 🔴 VALIDACIÓN REAL (esto reemplaza required)
if (
    !$nombres ||
    !$identificacion ||
    !$sexo ||
    !$raza ||
    !$peso_actual ||
    !$activo ||
    !$estado ||
    !$fechaNacimiento ||
    !$fecha_ingreso ||
    !$origen
) {
    header("Location: ../../ganado/agregar_ganado.php?mensaje=campos_vacios");
    exit();
}

// 🔴 VALIDAR FK (evitar error de raza)
if ($raza == "" || $raza == "0") {
    header("Location: ../../ganado/agregar_ganado.php?mensaje=raza_invalida");
    exit();
}

// duplicado
$sql = "SELECT id_animal FROM ganado WHERE numero_identificacion = '$identificacion'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0){
    header("Location: ../../ganado/agregar_ganado.php?mensaje=duplicado");
    exit();
}

// INSERT
$sql = "INSERT INTO ganado
(nombre, numero_identificacion, sexo, id_raza1, peso_actual, activo, estado_animal, Fecha_nacimiento, fecha_Ingreso, Origen)
VALUES
('$nombres', '$identificacion', '$sexo', '$raza', '$peso_actual', '$activo', '$estado', '$fechaNacimiento', '$fecha_ingreso', '$origen')";

if($conexion->query($sql)){
    $ultimo_id = $conexion->insert_id;

    header("Location: ../../ganado/agregar_ganado.php?mensaje=guardado&id_animal=".$ultimo_id);
    exit();

} else {
    header("Location: ../../ganado/agregar_ganado.php?mensaje=error");
    exit();
}
?>