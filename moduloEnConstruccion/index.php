<?php
require_once "../helpers/auth.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Monitoreo de Ganado - AgroHelper</title>
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="../css/moduloEnConstruccion.css">
</head>
<body class="modo-oscuro">
  <div id="app">
    <!-- Barra superior -->
    <div style="display: flex;"></div>
<header id="topbar">
  <div class="app-header-left">
    <img class="logoImg" id="logoImg" src="../imgs/homeReal.svg" alt="logo">
  </div>

  <nav class="main-nav">
    <a href="../pantallaPrincipal/index.php">Atrás</a>
    <a href="../moduloEnConstruccion/index.php" class="active">En Construccion</a>
    <a href="../ganado/index.php" >Ganado</a>
    <a href="../GestionDeTareas/index.php">Gestion de Tareas</a>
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



  <script src="../Informes/modo-tema.js"></script>
  <script src="../js/auth.js"></script>



</body>

</html>