<?php
require_once "../helpers/auth.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/styles.css" />
  <title>Gestión de imprevistos - AgroHelper</title>
</head>
<body class="modo-oscuro">
  <div class="app-contenedor">
    <!-- HEADER -->
    <header id="topbar">
      <div class="app-header-left">
        <img class="logoImg" id="logoImg" src="../imgs/homeReal.svg" alt="logo">
      </div>

      <nav class="main-nav">
        <a href="/pantallaPrincipal/index.php">Atrás</a>
        <a href="/Inventario/index.php">Inventario</a>
        <a href="/ganado/index.php">Ganado</a>
        <a href="/controlSanitario/index.php">Control sanitario</a>
        <a href="/GestionDeImprevistos/index.php" class="active">Imprevistos</a>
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

    <!-- TÍTULO Y RESUMEN -->
    <div style="margin-top: 12px; display:flex; justify-content:space-between; align-items:center;">
      <h1 class="titulosGenerales" style="margin:0;">
        Gestión de imprevistos y alertas
      </h1>

      <div>
        <button id="btnVerCriticos" class="pestañas-small">
          Solo críticos
        </button>
        <button id="btnVerTodosImprevistos" class="pestañas-small">
          Ver todos
        </button>
      </div>
    </div>

    <!-- RESUMEN RÁPIDO -->
    <section class="caja-panel" style="margin-top: 12px;">
      <h2 class="titulos">Resumen de imprevistos</h2>
      <div class="fila-filtros">
        <div class="filtro-item">
          <label>Críticos</label>
          <div id="impCriticos" style="font-size:1.1rem; font-weight:700; color:#E8EEEE;">
            0
          </div>
        </div>
        <div class="filtro-item">
          <label>Medios</label>
          <div id="impMedios" style="font-size:1.1rem; font-weight:700; color:#E8EEEE;">
            0
          </div>
        </div>
        <div class="filtro-item">
          <label>Bajos</label>
          <div id="impBajos" style="font-size:1.1rem; font-weight:700; color:#E8EEEE;">
            0
          </div>
        </div>
      </div>
    </section>

    <!-- FILTROS DE LISTA -->
    <section class="caja-panel">
      <h2 class="titulos">Filtros de imprevistos</h2>
      <div class="fila-filtros">
        <div class="filtro-item">
          <label for="filtroTipoImprevisto">Tipo</label>
          <select id="filtroTipoImprevisto" class="grupo">
            <option value="">Todos</option>
            <option value="salud">Salud animal</option>
            <option value="clima">Clima</option>
            <option value="infraestructura">Cercas / infraestructura</option>
            <option value="insumos">Falta de insumos</option>
            <option value="otro">Otro</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroSeveridad">Severidad</label>
          <select id="filtroSeveridad" class="grupo">
            <option value="">Todas</option>
            <option value="critico">Crítico</option>
            <option value="medio">Medio</option>
            <option value="bajo">Bajo</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroEstadoImprevisto">Estado</label>
          <select id="filtroEstadoImprevisto" class="grupo">
            <option value="">Todos</option>
            <option value="nuevo">Nuevo</option>
            <option value="en-atencion">En atención</option>
            <option value="resuelto">Resuelto</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroFechaImprevisto">Fecha</label>
          <input type="date" id="filtroFechaImprevisto" class="grupo">
        </div>
      </div>
    </section>

    <!-- LISTA DE IMPREVISTOS -->
    <section class="caja-panel">
      <h2 class="titulos">Imprevistos registrados</h2>

      <table class="tabla-informe" id="tablaImprevistos">
        <thead>
          <tr>
            <th class="clase-th">ID</th>
            <th class="clase-th">Fecha</th>
            <th class="clase-th">Tipo</th>
            <th class="clase-th">Descripción</th>
            <th class="clase-th">Reportado por</th>
            <th class="clase-th">Severidad</th>
            <th class="clase-th">Estado</th>
            <th class="clase-th">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <!-- Ejemplos; luego se llenan con JS / backend -->
          <tr>
            <td>I-001</td>
            <td>2026-02-06</td>
            <td>Cercas</td>
            <td>Caída de corriente en cerca eléctrica del potrero B.</td>
            <td>Cerquero Juan</td>
            <td>Crítico</td>
            <td>Nuevo</td>
            <td>
              <button class="pestañas-small">Marcar en atención</button>
              <button class="pestañas-small">Crear tarea</button>
            </td>
          </tr>
          <tr>
            <td>I-002</td>
            <td>2026-02-05</td>
            <td>Salud</td>
            <td>Vaca 034 con cojera y fiebre.</td>
            <td>Operario campo 1</td>
            <td>Medio</td>
            <td>En atención</td>
            <td>
              <button class="pestañas-small">Marcar resuelto</button>
            </td>
          </tr>
        </tbody>
      </table>
    </section>

    <!-- PANEL: DETALLE / RESPUESTA DEL ADMIN -->
    <section class="caja-panel">
      <h2 class="titulos">Detalle de imprevisto y respuesta</h2>

      <div class="fila-formulario">
        <label>ID imprevisto:</label>
        <input type="text" id="impDetalleId" class="grupo" placeholder="Ej: I-001">
      </div>

      <div class="fila-formulario">
        <label>Estado:</label>
        <select id="impDetalleEstado" class="grupo">
          <option value="nuevo">Nuevo</option>
          <option value="en-atencion">En atención</option>
          <option value="resuelto">Resuelto</option>
        </select>
      </div>

      <div class="fila-formulario">
        <label>Acción tomada / instrucciones:</label>
        <textarea id="impDetalleAccion" class="grupo" rows="3"
          placeholder="Ej: Enviar cerqueros a reparar cerca, notificar a veterinario..."></textarea>
      </div>

      <div class="fila-formulario">
        <label>Asignar como tarea a:</label>
        <input type="text" id="impResponsableTarea" class="grupo"
               placeholder="Nombre del operario o frente de trabajo">
      </div>

      <button id="btnGuardarAccionImprevisto" class="pestañas">
        Guardar acción / crear tarea
      </button>
    </section>
  </div>

  <div id="mensajesGlobales"></div>
  <script src="/Informes/modo-tema.js"></script>
  <script src="../js/auth.js"></script>
  <!-- Luego: gestion-imprevistos.js para manejar lógica y conexión con tareas -->
</body>
</html> 
