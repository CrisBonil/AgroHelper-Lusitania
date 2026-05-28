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
        Panel de monitoreo de tareas
      </h1>

      <div>
        <button id="btnVerPendientes" class="pestañas-small">
          Solo pendientes
        </button>
        <button id="btnVerTodasTareas" class="pestañas-small">
          Ver todas
        </button>

      </div>
    </div>

   <div class="top-dashboard">

    <div id="contenedorNotificacionesAdmin"></div>

</div>

    <!-- RESUMEN RÁPIDO DE ESTADO -->
    <section class="caja-panel" style="margin-top: 12px;">
      <h2 class="titulos">Resumen de Todas las tareas</h2>
      <!-- 🟡 BOLSILLO DE TAREAS NO ASIGNADAS -->
<section class="caja-panel">
  <div id="bolsilloNoAsignadas" style="cursor:pointer;">
    📂 Tareas no asignadas (<span id="contadorNoAsignadas">0</span>)
  </div>

  <div id="panelNoAsignadas" style="display:none; margin-top:10px;">
    <div id="contenedorNoAsignadas" style="display:flex; gap:10px; flex-wrap:wrap;">
      <!-- JS llena esto -->
    </div>
  </div>
</section>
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
        </div>
      </div>
    </section>

    <!-- PANEL DOBLE: LISTA + REPORTE -->
    <section class="caja-panel">
      <div class="layout-tareas-admin">
        <!-- Columna izquierda: lista de tareas del operario -->
        <div style="flex:1 1 420px;">
          

          


        <div class="layout-admin">
        <div class="col-izquierda">
          <h2 class="titulos">Mis tareas</h2>
          <div class="fila-filtros">
            <div class="filtro-item">
              <label for="filtroEstadoMisTareas">Estado</label>
          <select id="filtroEstadoMisTareas" class="grupo">
              <option value="">Todas</option>
              <option value="Asignada">Pendiente</option>
              <option value="En Progreso">En progreso</option>
              <option value="Completada">Completada</option>
              <option value="Cancelada">Cancelada</option>
          </select>
            </div>
            <div class="filtro-item">
              <label for="filtroFechaMisTareas">Fecha</label>
              <input type="date" id="filtroFechaMisTareas" class="grupo">
            </div>

            <div class="filtro-item">
            <label for="busquedaNombre">Buscar</label>
            <input 
              type="text" 
              id="busquedaNombre" 
              class="grupo" 
              placeholder="Empleado o tarea..."
            >
          </div>

          <div id="indicadorFiltros" style="margin-top:10px; font-size:14px;"></div>
          </div>

          <div class="tabla-scroll">
          <table class="tabla-informe" id="tablaMisTareas">
            <thead>
              <tr>
                <th class="clase-th">ID Tarea</th>
                <th class="clase-th">Empleado</th>
                <th class="clase-th">Nombre</th>
                <th class="clase-th">Estado</th>
                <th class="clase-th">Fecha de Asignacion</th>
                <th class="clase-th">Fecha límite</th>
                <th class="clase-th">Prioridad</th>
                <th class="clase-th">Evidencia de Entrega</th>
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
                <td>
                  <button class="pestañas-small">Terminar</button>
                </td>
              </tr>
            </tbody>
          </table>
            </div>
        

              <div style="
                display:flex;
                justify-content:center;
                align-items:center;
                gap:15px;
                margin-top:15px;
              ">
                <button class="pestañas-small" onclick="anterior()">⬅</button>
                <span id="numeroPagina" style="font-weight:600; color:#4ED1A5;  text-shadow:
                              -1px -1px 0 #000,
                              1px -1px 0 #000,
                              -1px  1px 0 #000,
                              1px  1px 0 #000;" >Página 1</span>
                <button class="pestañas-small" onclick="siguiente()">➡</button>
              </div>
        </div>

        <div class="col-derecha">
              <section class="caja-panel" style="margin-top: 16px;">
     
         <div style="flex:1 1 320px;">
          <h2 class="titulos">Informacion de tarea / novedades</h2>

          <h2 id="tituloPanel"></h2>

          <div class="fila-formulario">
            <label>ID asignación:</label>
            <input type="text" id="idAsignacion" class="grupo">
          </div>


          <div class="fila-formulario">
            <label>Estado actual:</label>
            <select id="estadoReporteTarea" class="grupo" disabled>
              <option value="Asignada">Asignada, aun sin iniciar</option>
              <option value="En Progreso">En progreso</option>
              <option value="Completada">Completada</option>
              <option value="Cancelada">Cancelada</option>
            </select>
          </div>

          <div class="fila-formulario">
            <label>Descripción: </label>
            <div id="descripcionPanel" class="descripcion-panel"></div>
          </div>

      <div id="panelVacio">Selecciona una tarjeta para ver Detalles</div>

      <div id="panelContenido" style="display:none;">
        <div id="estadoHumano" class="estado-humano"></div>
        <div id="tiempoEstado" class="tiempo-estado"></div>
        <div id="actividadReciente"></div>
              <button id="btnSolicitarEvidencia" class="pestañas-small" style="margin-top:10px;">
      🔈 Solicitar evidencia de avance
      </button>
    <h2 class="titulos">Historial de acciones</h2>

          <div id="contenedorHistorial" class="timeline-historial">
</div>

<div class="bloque-actividad-reciente caja-panel">
  <h2 class="titulos">Actividad reciente</h2>

  <div id="actividadReciente" class="actividad-reciente">
    <!-- JS lo llena -->
  </div>
</div>

      </div>
          
        </section>
      </div>
      </div>
    </section>
  </div>
</div>
</div>



  <div id="contenedorEvidencias"></div>


<!-- Modal para ver imagen/video en grande -->
    <div id="modalImagen" class="modal-imagen">
      <span class="cerrar-modal" id="btnCerrarImagen">×</span>
      <img id="imagenGrande" class="contenido-modal">
  </div>


  <!--Modal para confirmar acción (cancelar, reasignar, reabrir) -->
<div id="modalAccion" class="modal-imagen">
  <div class="modal-accion-box">

    <h3 id="tituloAccion">Acción</h3>

    <textarea id="motivoAccion" class="grupo" placeholder="Escribe el motivo..."></textarea>

    <div class="acciones-modal">
      <button id="btnConfirmarAccion" class="pestañas-small">Confirmar</button>
      <button id="btnCancelarAccion" class="pestañas-small">Cancelar</button>
    </div>

  </div>
</div>


<!-- Modal para reasignar tarea -->
<div id="modalReasignar" class="modal-imagen">
  <div class="contenido-modal" style="background:white; padding:20px; max-width:500px; margin:auto;">

    <span class="cerrar-modal" id="btnCerrarReasignar">×</span>

<h3 id="tituloModalAsignacion"></h3>
<div id="infoActual" class="info-panel"></div>
<div class="form-asignacion">

  <label>👷 Empleado:</label>
  <input type="text" id="buscarEmpleado" placeholder="Buscar empleado..." />
  <select id="selectEmpleado"></select>

  <br><br>

  <label id="labelMotivo">Motivo:</label>
  <textarea id="motivoReasignacion" rows="3" style="width:100%;"></textarea>

  <br><br>

  <button id="btnConfirmarReasignacion" class="pestañas-small">
    Confirmar
  </button>
</div> 

  <div id="mensajesGlobales"></div>

  <audio id="audioNotificacionAdmin" preload="auto">
    <source src="/ProyectoAgroHelperLusitania/assets/sonidos/notificacion.mp3" type="audio/mpeg">
</audio>

  <script src="../Informes/modo-tema.js"></script>
  <script src="../js/notifications.js"></script>
  <script src="../js/monitoreoDeTareas/indexAdmin.refactor.js"></script>
  <script src="../js/monitoreoDeTareas/notificacionesAdminEvidencia.js"></script>
  <script src="../js/monitoreoDeTareas/solicitarEvidenciasAdmin.js"></script>
  
  <script src="../js/auth.js"></script>
  <!-- Luego: gestion-tareas.js para manejar lógica de esta vista -->
</body>
</html>
