<?php
require_once "../helpers/auth.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="/css/styles.css" />
  <title>Control Sanitario - AgroHelper</title>
</head>
<body class="modo-oscuro">
  <div class="app-contenedor">
    <!-- HEADER -->
    <header id="topbar">
      <div class="app-header-left">
        <img class="logoImg" id="logoImg" src="/imgs/homeReal.svg" alt="logo">
      </div>

      <nav class="main-nav">
        <a href="/pantallaPrincipal/index.php">Atrás</a>
        <a href="/Inventario/index.php">Inventario</a>
        <a href="/ganado/index.php">Ganado</a>
        <a href="/controlSanitario/index.php" class="active">Control sanitario</a>
        <a href="/Informes/index.php">Informes</a>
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

    <!-- TÍTULO PRINCIPAL -->
    <div style="margin-top: 12px; display:flex; justify-content:space-between; align-items:center;">
      <h1 class="titulosGenerales" style="margin:0;">
        Control sanitario del ganado
      </h1>

      <div>
        <button id="btnNuevoTratamiento" class="pestañas-small">
          Registrar tratamiento
        </button>
        <button id="btnProgramarControl" class="pestañas-small">
          Programar próximo control
        </button>
      </div>
    </div>

    <!-- PANEL DE BÚSQUEDA / SELECCIÓN DE ANIMAL -->
    <section class="caja-panel" style="margin-top: 12px;">
      <h2 class="titulos">Seleccionar animal o lote</h2>

      <div class="fila-filtros">
        <div class="filtro-item">
          <label for="buscarAnimalId">ID del animal</label>
          <input type="text" id="buscarAnimalId" class="grupo" placeholder="Ej: 001, 150-A...">
        </div>

        <div class="filtro-item">
          <label for="buscarLote">Lote / potrero</label>
          <select id="buscarLote" class="grupo">
            <option value="">Todos</option>
            <option value="lote-a">Lote A</option>
            <option value="lote-b">Lote B</option>
            <option value="lote-c">Lote C</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroEstadoSalud">Estado de salud</label>
          <select id="filtroEstadoSalud" class="grupo">
            <option value="">Todos</option>
            <option value="sano">Sano</option>
            <option value="observacion">En observación</option>
            <option value="enfermo">Enfermo</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroFechaEvento">Fecha de evento</label>
          <input type="date" id="filtroFechaEvento" class="grupo">
        </div>
      </div>
<script src="/js/principal.js"></script>
<Script src="/Informes/modo-tema.js"></Script>
<script src="../js/auth.js"></script>
</body>