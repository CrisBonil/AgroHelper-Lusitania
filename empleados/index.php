<?php
require_once "../helpers/auth.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Plantilla de Empleados AgroHelper</title>
</head>
<body class="modo-oscuro">
  <div class="app-contenedor">

    <!-- BARRA SUPERIOR / HEADER -->
    <header id="topbar">
      <div class="app-header-left">
        <img class="logoImg" id="logoImg" src="../imgs/homeReal.svg" alt="logo">
      </div>

      <nav class="main-nav">
        <a href="../pantallaPrincipal/index.php">Atrás</a>
        <a href="../Inventario/index.php">Inventario</a>
        <a href="../empleados/index.php" class="active">Gestion de Empleados</a>
        <a href="../Informes/index.php">Informes</a>
      </nav>

      <div class="user-info">
        <span id="nombreUsuarioHeader">
  <?php echo $_SESSION['nombre'] ?? 'Sin nombre'; ?> <?php echo $_SESSION['apellido'] ?? ''; ?>
</span>
  <button id="btnToggleModo" class="pestañas-small">
    Modo claro
  </button>
  <button id="btnLogout" class="btn-logout">Cerrar sesión</button>
</div>
    </header>

    <!-- TÍTULO Y TABS DE ESTA PÁGINA -->
    <div style="margin-top: 12px; display:flex; justify-content:space-between; align-items:center;">
      <h1 class="titulosGenerales" style="margin:0;">
        Gestion de Empleados
      </h1>

      <nav id="menuTabs">
  <button id="tabAgregar" class="pestañas-small">Agregar Empleado</button>
  <button id="tabMostrar" class="pestañas-small">Mostrar Empleados</button>
  <button id="tabModificar" class="pestañas-small">Modificar Empleado</button>
  <button id="tabEliminar" class="pestañas-small">Eliminar Empleado</button>
</nav>
    </div>


  

    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="agregar_empleados.js"></script>
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/auth.js"></script>
    
</body>
</html>
