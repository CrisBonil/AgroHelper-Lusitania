<?php
$host = "localhost";
$usuario = "root";
$password = "";
$database = "agrohelper_lusitania";

$conexion = new mysqli($host, $usuario, $password, $database);

if($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}

?>

