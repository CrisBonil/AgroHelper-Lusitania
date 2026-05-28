<?php
echo "ejecutando..";
require_once "../../config/conexion.php";
require_once "../../config/validar_archivo.php";

$nombres = $_POST["nombres"] ?? null;
$apellidos = $_POST["apellidos"] ?? null;
$tipo_documento = $_POST["tipo_documento"] ?? null;
$Nidentificacion = $_POST["Nidentificacion"] ?? null;
$fechaNacimiento = $_POST["fechaNacimiento"] ?? null;
$correo = $_POST["correo"] ?? null;
$hijos = $_POST["hijos"] ?? null;
$ciudadOrigen = $_POST["ciudadOrigen"] ?? null;
$salario = $_POST["salario"] ?? null;
$tipo_rol = $_POST["tipo_rol"] ?? null;


$fotoActual = "";


if (isset($_FILES["fotoPersona"]) && $_FILES["fotoPersona"]["error"] == 0) {

    list($ok, $error) = validarImagen($_FILES["fotoPersona"]);

    if (!$ok) {
        echo "<script>
            alert('$error');
            window.history.back();
        </script>";
        exit();
    }

    $extension = strtolower(
        pathinfo($_FILES["fotoPersona"]["name"], PATHINFO_EXTENSION)
    );

    $nombreUnico = uniqid('emp_', true) . "." . $extension;

    $rutaDestino = "../../uploads/empleados/" . $nombreUnico;

    if (!move_uploaded_file($_FILES["fotoPersona"]["tmp_name"], $rutaDestino)) {
        echo "<script>
            alert('Error al subir la imagen');
            window.history.back();
        </script>";
        exit();
    }

    $fotoActual = $nombreUnico;
}


$sql = "SELECT id_empleado FROM empleados WHERE NumeroDeIdentidad = '$Nidentificacion'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0){
    header("Location: ../../empleados/agregar_empleados.php?mensaje=duplicado");
    exit();
}

if (
    !$nombres ||
    !$apellidos ||
    !$tipo_documento ||
    !$Nidentificacion ||
    !$fechaNacimiento ||
    !$correo ||
    !$ciudadOrigen ||
    !$salario ||
    !$tipo_rol
) {
    die("Faltan campos obligatorios");
}

if ($hijos === null || $hijos === "") {
    die("Debe ingresar número de hijos");
}


$stmt = $conexion->prepare("
    INSERT INTO empleados
    (nombres, Apellidos, tipo_documento, NumeroDeIdentidad, fechaDeNacimiento, EMail, NumeroDeHijos, ciudadDeOrigen, salario, foto, id_rol1)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssssisdsi",
    $nombres,
    $apellidos,
    $tipo_documento,
    $Nidentificacion,
    $fechaNacimiento,
    $correo,
    $hijos,
    $ciudadOrigen,
    $salario,
    $fotoActual,
    $tipo_rol
);
if ($stmt->execute()) {

    $ultimo_id = $conexion->insert_id;

    header("Location: ../../empleados/agregar_empleados.php?mensaje=guardado&id_empleado=".$ultimo_id);
    exit();

} else {

    header("Location: ../../empleados/agregar_empleados.php?mensaje=error");
    exit();
}
?>