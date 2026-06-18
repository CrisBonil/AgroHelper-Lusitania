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
  <title>Gestión de Inventario - AgroHelper</title>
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
        <a href="/Inventario/index.php" class="active">Inventario</a>
        <a href="/ganado/index.php">Ganado</a>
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

    <!-- TÍTULO Y ACCIONES PRINCIPALES -->
    <div style="margin-top: 12px; display:flex; justify-content:space-between; align-items:center;">
      <h1 class="titulosGenerales" style="margin:0;">
        Gestión de Inventario de Insumos
      </h1>

      <div>
        <button id="btnNuevoInsumo" class="pestañas-small">
          Registrar nuevo insumo
        </button>
        <button id="btnInformeInventario" class="pestañas-small">
          Generar informe de inventario
        </button>
      </div>
    </div>

    <!-- PANEL DE FILTROS -->
    <section class="caja-panel" style="margin-top: 12px;">
      <h2 class="titulos">Filtros de inventario</h2>
      <div class="fila-filtros">
        <div class="filtro-item">
          <label for="busquedaNombre">Buscar por nombre</label>
          <input type="text" id="busquedaNombre" class="grupo" placeholder="Ej: Alambre, Vacuna..." />
        </div>

        <div class="filtro-item">
          <label for="filtroCategoriaInsumo">Categoría</label>
          <select id="filtroCategoriaInsumo" class="grupo">
            <option value="">Todas</option>
            <option value="herramientas">Herramientas / cercas</option>
            <option value="venenos">Venenos / herbicidas</option>
            <option value="medicamentos">Medicamentos / vacunas</option>
            <option value="otros">Otros</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroAlmacenInsumo">Almacén / bodega</label>
          <select id="filtroAlmacenInsumo" class="grupo">
            <option value="">Todos</option>
            <option value="herramientas">Almacén herramientas</option>
            <option value="medicamentos">Almacén medicamentos</option>
            <option value="cercas">Almacén cercas</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroEstadoStock">Estado de stock</label>
          <select id="filtroEstadoStock" class="grupo">
            <option value="">Todos</option>
            <option value="normal">Stock suficiente</option>
            <option value="bajo">Por debajo del mínimo</option>
            <option value="agotado">Agotado</option>
          </select>
        </div>
      </div>
    </section>

    <!-- TABLA DE INVENTARIO -->
    <section class="caja-panel">
      <h2 class="titulos">Inventario actual de insumos</h2>

      <table class="tabla-informe" id="tablaInventario">
        <thead>
          <tr>
            <th class="clase-th">Código</th>
            <th class="clase-th">Nombre del insumo</th>
            <th class="clase-th">Categoría</th>
            <th class="clase-th">Unidad</th>
            <th class="clase-th">Cantidad</th>
            <th class="clase-th">Stock mínimo</th>
            <th class="clase-th">Almacén</th>
          </tr>
        </thead>
        <tbody>
          <!-- Ejemplo de filas quemadas, luego las llenas con JS -->
          <tr>
            <td>INS-001</td>
            <td>Alambre de púas</td>
            <td>Herramientas / cercas</td>
            <td>Rollo</td>
            <td>25</td>
            <td>10</td>
            <td>Almacén cercas</td>
          </tr>
          <tr>
            <td>INS-002</td>
            <td>Vacuna Bovi‑Shield</td>
            <td>Medicamentos</td>
            <td>Dosis</td>
            <td>120</td>
            <td>30</td>
            <td>Almacén medicamentos</td>
          </tr>
        </tbody>
      </table>
    </section>

    <!-- PANEL PARA FORMULARIO (opcional, para más adelante) -->
    <!--
    <section class="caja-panel" id="panelFormularioInsumo" style="display:none;">
      Aquí puedes poner el formulario de registrar / editar insumo
    </section>
    -->

  </div>

  <div id="mensajesGlobales"></div>
  <script src="/Informes/modo-tema.js"></script>
  <script src="../js/auth.js"></script>
  <!-- Aquí luego conectas inventario.js para filtros, CRUD, etc. -->
</body>
</html>
