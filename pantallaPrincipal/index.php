<?php
require_once "../helpers/auth.php";
requireOperario();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <title>AgroHelper - Dashboard</title>
  <link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
  <!-- Header fijo -->
  <header class="header">
      <img src="../imgs/homeReal.svg" alt="AgroHelper" class="logo">
    <div class="user-info">
            <span id="nombreUsuarioHeader">
  <?php echo $_SESSION['nombre'] ?? 'Sin nombre'; ?> <?php echo $_SESSION['apellido'] ?? ''; ?>
</span>
      <button id="btnLogout" class="btn-logout">🚪 Salir</button>
    </div>
  </header>

  <!-- Menú principal -->
  <nav class="menu-principal">
    <div class="menu-grid">

     <a href="../monitoreoDeTareas/index.php" class="menu-item empleados">
        <div class="icon">📋</div>
        <h3>Tareas</h3>
        <p>Revision de las Actividades</p>
      </a>


    </div>
  </nav>

  <script src="../js/auth.js"></script>
</body>
</html>
