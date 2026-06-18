<?php
require_once "../helpers/auth.php";
requireAdmin();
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
      <a href="../empleados/index.php" class="menu-item empleados">
        <div class="icon">👥</div>
        <h3>Empleados</h3>
        <p>Gestión de personal</p>
      </a>
      
      <a href="../moduloEnConstruccion/index.php" class="menu-item inventario">
        <div class="icon">📦</div>
        <h3>Inventario</h3>
        <p>Insumos y materiales</p>
      </a>
      
      <a href="../ganado/index.php" class="menu-item ganado">
        <div class="icon">🐄</div>
        <h3>Ganado</h3>
        <p>Gestion de los animales</p>
      </a>
      
      <a href="../moduloEnConstruccion/index.php" class="menu-item reportes">
        <div class="icon">📥</div>
        <h3>Reportes</h3>
        <p>Informes mensuales</p>
      </a>

      <a href="../usuarios/index.php" class="menu-item reportes">
        <div class="icon">👨‍🔧🛡️</div>
        <h3>Gestion de Usuarios</h3>
        <p>Usuarios del sistema</p>
      </a>

      <a href="../moduloEnConstruccion/index.php" class="menu-item empleados">
        <div class="icon">🤝</div>
        <h3>Colaborativo</h3>
        <p>Actividades de Equipo</p>
      </a>

      <a href="../ganado/index.php" class="menu-item ganado">
        <div class="icon">📊</div>
        <h3>Monitoreo animales</h3>
        <p>Datos en tiempo real</p>
      </a>

      <a href="../moduloEnConstruccion/index.php" class="menu-item empleados">
        <div class="icon">🩺</div>
        <h3>Control Sanitario</h3>
        <p>Cuidados Animales</p>
      </a>

      <a href="../moduloEnConstruccion/index.php" class="menu-item empleados">
        <div class="icon">🌡️</div>
        <h3>Climatico</h3>
        <p>Condiciones Climaticas</p>
      </a>

      <a href="../GestionDeTareas/index.php" class="menu-item empleados">
        <div class="icon">🛠️</div>
        <h3>Tareas</h3>
        <p>Gestión de Actividades</p>
      </a>

      <a href="../moduloEnConstruccion/index.php" class="menu-item empleados">
        <div class="icon">🚨</div>
        <h3>Imprevistos</h3>
        <p>Manejo de Imprevistos</p>
      </a>

      <a href="../monitoreoDeTareas/indexAdmin.php" class="menu-item empleados">
        <div class="icon">📋</div>
        <h3>Asignaciones</h3>
        <p>Revision de las Actividades</p>
      </a>

      <a href="" class="menu-item empleados deshabilitado">
        <div class="icon">🔒🔔</div>
        <h3>Alarmas</h3>
        <p>Recordatorios Utiles</p>
      </a>

    </div>
  </nav>

  <script src="../js/auth.js"></script>

</body>
</html>
