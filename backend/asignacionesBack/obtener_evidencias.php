<?php
require_once "../../config/conexion.php";

$idAsignacion = $_GET["id_asignacion"];

$sql = "SELECT * FROM evidencias_asignacion WHERE id_Asignacion1 = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idAsignacion);
$stmt->execute();

$result = $stmt->get_result();

$evidencias = [];

while($row = $result->fetch_assoc()){
    $evidencias[] = $row;
}

echo json_encode($evidencias);