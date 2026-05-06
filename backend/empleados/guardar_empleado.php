<?php
echo "ejecutando..";
require_once "../../config/conexion.php";

$nombres = $_POST["nombres"];
$apellidos = $_POST["apellidos"];
$tipo_documento = $_POST["tipo_documento"];
$Nidentificacion = $_POST["Nidentificacion"];
$fechaNacimiento = $_POST["fechaNacimiento"];
$correo = $_POST["correo"];
$hijos = $_POST["hijos"];
$ciudadOrigen = $_POST["ciudadOrigen"];
$salario = $_POST["salario"];
$tipo_rol = $_POST["tipo_rol"];


$fotoActual = "";



if(isset($_FILES["fotoPersona"]) && $_FILES["fotoPersona"]["error"] == 0){
    $nombreOriginal = $_FILES["fotoPersona"]["name"];
    $extension = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
    $nombreUnico = time() . "." . $extension;

    $rutaDestino = "../../uploads/empleados/" . $nombreUnico;

    move_uploaded_file($_FILES["fotoPersona"]["tmp_name"], $rutaDestino);

    $fotoActual = $nombreUnico;

    $rutaFoto = "uploads/empleados/" . $nombreUnico;
   
} 

$identificacion = $_POST["Nidentificacion"];

$sql = "SELECT id_empleado FROM empleados WHERE NumeroDeIdentidad = '$identificacion'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0){
    header("Location: ../../empleados/agregar_empleados.php?mensaje=duplicado");
    exit();
}




$sql = "INSERT INTO empleados
(nombres, Apellidos, tipo_documento, NumeroDeIdentidad, fechaDeNacimiento, EMail, NumeroDeHijos, ciudadDeOrigen, salario, foto, id_rol1)

VALUES

('$nombres', '$apellidos', '$tipo_documento', '$Nidentificacion', '$fechaNacimiento', '$correo', '$hijos', '$ciudadOrigen', '$salario', '$fotoActual', '$tipo_rol')";



if($conexion->query($sql)){
    $ultimo_id = $conexion->insert_id;

    header("Location: ../../empleados/agregar_empleados.php?mensaje=guardado&id_empleado=".$ultimo_id);
    
    exit();
    
    } else {
        header("Location: ../../empleados/agregar_empleados.php?mensaje=error");
        
        exit();
        
    }

?>