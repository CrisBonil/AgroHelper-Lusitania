<?php
require_once "../helpers/auth.php";
requireOperario();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/styles.css" />
  <title>Gestión de tareas - AgroHelper</title>
</head>
<body class="modo-oscuro">
  <div class="app-contenedor">
    <!-- HEADER -->
    <header id="topbar">
      <div class="app-header-left">
        <img class="logoImg" id="logoImg" src="../imgs/homeReal.svg" alt="logo">
      </div>

      <nav class="main-nav">
        <a href="../pantallaPrincipal/index.php">Atrás</a>
        <a href="/GestionDeTareas/index.php" class="active">Mis tareas</a>
        <a href="../AccesoColaborativo/index.php">Acceso colaborativo</a>
        <a href="../ganado/index.php">Ganado</a>
        <a href="../Inventario/index.php">Inventario</a>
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
        Gestión de tareas diarias
      </h1>

      <div>
        <button id="btnVerPendientes" class="pestañas-small">
          Solo pendientes
        </button>
        <button id="btnVerTodasTareas" class="pestañas-small">
          Ver todas
        </button>
        <button id="btnToggleHistorial" class="pestañas-small">Ver historial completo</button>
      </div>
    </div>

   <div id="alertasEvidencia" class="alertas-flotantes"></div>

    <!-- RESUMEN RÁPIDO DE ESTADO -->
    <section class="caja-panel" style="margin-top: 12px;">
      <h2 class="titulos">Resumen de mis tareas</h2>
      <div class="fila-filtros">
        <div class="filtro-item">
          <label>Pendientes</label>
          <div id="resumenPendientes" style="font-size:1.1rem; font-weight:700;">
            0
          </div>
        </div>
        <div class="filtro-item">
          <label>En progreso</label>
          <div id="resumenEnProgreso" style="font-size:1.1rem; font-weight:700;">
            0
          </div>
        </div>
        <div class="filtro-item">
          <label>Completadas</label>
          <div id="resumenCompletadas" style="font-size:1.1rem; font-weight:700;">
            0
          </div>
          </div>
          <div class="filtro-item">
          <label>Canceladas</label>
          <div id="resumenCanceladas" style="font-size:1.1rem; font-weight:700;">
            0
          </div>
        </div>
      
    </section>

    <!-- PANEL DOBLE: LISTA + REPORTE -->
    <section class="caja-panel">
      <div class="layout-operario">
        <!-- Columna izquierda: lista de tareas del operario -->
        <div class="col-izquierda">
          <h2 class="titulos">Mis tareas</h2>

          <div class="fila-filtros">
            <div class="filtro-item">
              <label for="filtroEstadoMisTareas">Estado</label>
          <select id="filtroEstadoMisTareas" class="grupo">
              <option value="">Todas</option>
              <option value="Pendiente">Pendiente</option>
              <option value="En Progreso">En progreso</option>
              <option value="Completada">Completada</option>
              <option value="Cancelada">Cancelada</option>
          </select>
            </div>
            <div class="filtro-item">
              <label for="filtroFechaMisTareas">Fecha</label>
              <input type="date" id="filtroFechaMisTareas" class="grupo">
            </div>
          </div>

          <div class="tabla-scroll">
          <table class="tabla-informe" id="tablaMisTareas">
            <thead>
              <tr>
                <th class="clase-th">ID</th>
                <th class="clase-th">Nombre</th>
                <th class="clase-th">Descripción</th>
                <th class="clase-th">Estado</th>
                <th class="clase-th">Fecha límite</th>
                <th class="clase-th">Estado Tiempo</th>
                <th class="clase-th">Prioridad</th>
                <th class="clase-th">Imagen</th>
                <th class="clase-th">Acciones</th>
              </tr>
            </thead>
            <tbody id="tablaMisTareasBody">
              <!-- Ejemplos; luego los llenas con JS -->
              <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                  <button class="pestañas-small">En progreso</button>
                </td>
              </tr>
              <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                  <button class="pestañas-small">Terminar</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
       </div>

        <!-- Columna derecha: reporte de tarea y evidencia -->
        <div class="col-derecha">
           <div id="mensajeAdminOperario" style="display:none;"></div>
          <h2 class="titulos">Reporte de tarea / novedades</h2>

          <div class="fila-formulario">
            <label>ID de Asignacion:</label>
            <input type="text" id="tareaReporteId" class="grupo"
                   placeholder="Ej: T-010">
          </div>

          <div class="fila-formulario">
            <label>Estado actual:</label>
            <select id="estadoReporteTarea" class="grupo" disabled>
              <option value="Pendiente">Pendiente</option>
              <option value="En Progreso">En progreso</option>
              <option value="Completada">Completada</option>
              <option value="Cancelada">Cancelada</option>
            </select>
          </div>

          <div class="fila-formulario">
            <label>Descripción de lo realizado / novedad:</label>
            <textarea id="descripcionReporteTarea" class="grupo" rows="3"
              placeholder="Ej: Se reparó el tramo de 15 m, faltan 5 aisladores..."></textarea>
          </div>

          <div class="fila-formulario input-file-wrapper">
            <label>Evidencia (foto/video):</label>
            <input type="file" id="archivoEvidenciaTarea" class="grupo"
                   accept="image/*,video/*">
          </div>

          <button id="btnEnviarReporteTarea" class="pestañas">
            Enviar reporte
          </button>
        </div>
      </div>
    </section>
  </div>

  <div id="contenedorEvidencias"></div>

  <div id="modalImagen" class="modal-imagen">
    <span class="cerrar-modal" onclick="cerrarModal()">×</span>
    <img id="imagenGrande" class="contenido-modal">
</div>

<div id="modalDescripcion" class="modal-imagen">
  <span class="cerrar-modal" onclick="cerrarModalDescripcion()">×</span>

  <div class="modal-descripcion-contenido">
    <h2>Descripción completa</h2>

    <div id="contenidoDescripcion"></div>
  </div>
</div>



  <div id="mensajesGlobales"></div>

  <audio id="sonidoNotificacion" preload="auto">
    <source src="/ProyectoAgroHelperLusitania/assets/sonidos/notificacion.mp3" type="audio/mpeg">
</audio>
  <script src="../Informes/modo-tema.js"></script>
  <script src="../js/notifications.js"></script>
  <script src="../js/monitoreoDeTareas/monitoreoDeTareas.js"></script>
  <script src="../js/monitoreoDeTareas/solicitudesEvidenciaOperario.js"></script>
  <!-- Luego: gestion-tareas.js para manejar lógica de esta vista -->

  <script src="../js/auth.js"></script>
</body>
</html>
