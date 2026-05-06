<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔹 Verifica si hay sesión activa
function requireLogin() {
    if (!isset($_SESSION['usuario'])) {
        header("Location: /ProyectoAgroHelperLusitania/index.php");
        exit;
    }
}


// 🔹 Verifica si es ADMIN (id_rol = 6)
function requireAdmin() {
    requireLogin();

    if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 6) {
        header("Location: /ProyectoAgroHelperLusitania/pantallaPrincipal/index.php");
        exit;
    }
}

function requireOperario() {
    requireLogin();

    if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
        header("Location: /ProyectoAgroHelperLusitania/pantallaPrincipal/indexAdmin.php");
        exit;
    }
}
// 🔹 Verifica roles específicos (para futuro)
function requireRole($roles = []) {
    requireLogin();

    if (!in_array($_SESSION['rol'], $roles)) {
        header("Location: /ProyectoAgroHelperLusitania/pantallaPrincipal/index.php");
        exit;
    }
}
