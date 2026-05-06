<?php
echo "ejecutando..";
require_once "../../config/conexion.php";

$nombres = $_POST["nombres"];
$identificacion = $_POST["Nidentificacion"];
$sexo = $_POST["sexo"];
$raza = $_POST["raza"];
$peso_actual = $_POST["peso_actual"];
$activo = $_POST["activo"];
$estado = $_POST["estado"];
$fechaNacimiento = $_POST["fechaNacimiento"];
$fecha_ingreso = $_POST["fechaIngreso"];
$origen = $_POST["origen"];

$sql = "SELECT id_animal FROM ganado WHERE numero_identificacion = '$identificacion'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0){
    header("Location: ../../ganado/agregar_ganado.php?mensaje=duplicado");
    exit();
}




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