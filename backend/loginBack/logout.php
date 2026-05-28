<?php
session_start();

// 1. borrar variables de sesión
session_unset();

// 2. destruir sesión en servidor
session_destroy();

// 3. borrar cookie del navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(session_name(), '', time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 4. redirigir
header("Location: /ProyectoAgroHelperLusitania/index.php");
exit;