<?php
session_start();

header('Content-Type: application/json');

echo json_encode([
    "idEmpleado" => $_SESSION['id_empleado'] ?? null,
    "nombre" => $_SESSION['nombre'] ?? null,
    "apellido" => $_SESSION['apellido'] ?? null,
    "rol" => $_SESSION['rol'] ?? null
]);