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
  <title>Acceso colaborativo - AgroHelper</title>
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
        <a href="/Informes/index.php">Informes</a>
        <a href="/AccesoColaborativo/index.php" class="active">Acceso colaborativo</a>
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

    <!-- TÍTULO -->
    <div style="margin-top: 12px; display:flex; justify-content:space-between; align-items:center;">
      <h1 class="titulosGenerales" style="margin:0;">
        Acceso colaborativo y tareas
      </h1>

      <div>
        <button id="btnVerMisTareas" class="pestañas-small">
          Ver mis tareas
        </button>
        <button id="btnVerTodas" class="pestañas-small">
          Ver todas las tareas
        </button>
      </div>
    </div>

    <!-- FILTROS GENERALES -->
    <section class="caja-panel" style="margin-top: 12px;">
      <h2 class="titulos">Filtros de tareas</h2>
      <div class="fila-filtros">
        <div class="filtro-item">
          <label for="filtroFrenteTrabajo">Frente de trabajo</label>
          <select id="filtroFrenteTrabajo" class="grupo">
            <option value="">Todos</option>
            <option value="cerqueros">Cerqueros</option>
            <option value="campo">Trabajadores de campo</option>
            <option value="ganado">Manejo de ganado</option>
            <option value="mantenimiento">Mantenimiento general</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroEstadoTarea">Estado</label>
          <select id="filtroEstadoTarea" class="grupo">
            <option value="">Todas</option>
            <option value="pendiente">Pendiente</option>
            <option value="en-proceso">En proceso</option>
            <option value="completada">Completada</option>
          </select>
        </div>

        <div class="filtro-item">
          <label for="filtroFechaDesde">Desde</label>
          <input type="date" id="filtroFechaDesde" class="grupo" />
        </div>

        <div class="filtro-item">
          <label for="filtroFechaHasta">Hasta</label>
          <input type="date" id="filtroFechaHasta" class="grupo" />
        </div>
      </div>
    </section>

    <!-- PANEL DOBLE: ASIGNAR / LISTAR -->
    <section class="caja-panel">
      <div style="display:flex; gap:16px; flex-wrap:wrap;">
        <!-- Columna izquierda: crear / asignar tarea -->
        <div style="flex:1 1 320px;">
          <h2 class="titulos">Crear / asignar tarea</h2>

          <div class="fila-formulario">
            <label>Frente de trabajo:</label>
            <select id="frenteAsignado" class="grupo">
              <option value="cerqueros">Cerqueros</option>
              <option value="campo">Trabajadores de campo</option>
              <option value="ganado">Manejo de ganado</option>
              <option value="mantenimiento">Mantenimiento general</option>
            </select>
          </div>

          <div class="fila-formulario">
            <label>Responsable:</label>
            <input type="text" id="responsableTarea" class="grupo" placeholder="Nombre del operario o equipo">
          </div>

          <div class="fila-formulario">
            <label>Descripción de la tarea:</label>
            <textarea id="descripcionTarea" class="grupo" rows="3"
              placeholder="Ej: Revisar cerca en potrero B, cambiar aisladores caídos..."></textarea>
          </div>

          <div class="fila-formulario">
            <label>Prioridad:</label>
            <select id="prioridadTarea" class="grupo">
              <option value="alta">Alta</option>
              <option value="media">Media</option>
              <option value="baja">Baja</option>
            </select>
          </div>

          <div class="fila-formulario">
            <label>Fecha límite:</label>
            <input type="date" id="fechaLimiteTarea" class="grupo">
          </div>

          <button id="btnCrearTarea" class="pestañas">
            Asignar tarea
          </button>
        </div>

        <!-- Columna derecha: listado de tareas -->
        <div style="flex:1 1 420px;">
          <h2 class="titulos">Tareas registradas</h2>

          <table class="tabla-informe" id="tablaTareas">
            <thead>
              <tr>
                <th class="clase-th">ID</th>
                <th class="clase-th">Frente</th>
                <th class="clase-th">Descripción</th>
                <th class="clase-th">Responsable</th>
                <th class="clase-th">Estado</th>
                <th class="clase-th">Fecha límite</th>
                <th class="clase-th">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <!-- Ejemplo de filas; luego las llenarás con JS -->
              <tr>
                <td>T-001</td>
                <td>Cerqueros</td>
                <td>Reparar cerca caída en potrero 3.</td>
                <td>Juan Pérez</td>
                <td>Pendiente</td>
                <td>2026-02-10</td>
                <td>
                  <button class="pestañas-small">Marcar en progreso</button>
                </td>
              </tr>
              <tr>
                <td>T-002</td>
                <td>Campo</td>
                <td>Fumigar maleza en lote A.</td>
                <td>Equipo campo 1</td>
                <td>En proceso</td>
                <td>2026-02-08</td>
                <td>
                  <button class="pestañas-small">Marcar completada</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- PANEL DE REPORTE / EVIDENCIAS (para operario) -->
    <section class="caja-panel">
      <h2 class="titulos">Reporte de avance y evidencias</h2>

      <div class="fila-formulario">
        <label>ID de tarea:</label>
        <input type="text" id="tareaEvidenciaId" class="grupo" placeholder="Ej: T-001">
      </div>

      <div class="fila-formulario">
        <label>Comentario del operario:</label>
        <textarea id="comentarioEvidencia" class="grupo" rows="3"
          placeholder="Ej: Cerca reparada, se cambiaron 10 aisladores, se retiró maleza..."></textarea>
      </div>

      <div class="fila-formulario">
        <label>Evidencia (foto/video):</label>
        <input type="file" id="archivoEvidencia" class="grupo" accept="image/*,video/*">
      </div>

      <button id="btnEnviarEvidencia" class="pestañas">
        Enviar evidencia
      </button>
    </section>
  </div>

  <div id="mensajesGlobales"></div>
  <script src="/Informes/modo-tema.js"></script>
  <!-- Aquí luego conectarás acceso-colaborativo.js para manejar tareas, estados y evidencias -->
</body>
</html>


$Nidentificacion = $_POST["Nidentificacion"];
$fechaDeNacimiento = $_POST["fechaDeNacimiento"];
$EMail = $_POST["EMail"];
$numeroDeHijos = $_POST["numeroDeHijos"];
$ciudadDeOrigen = $_POST["ciudadDeOrigen"];
$salario = $_POST["salario"];
$foto = $_POST["foto"];
$tipo_rol = $_POST["tipo_rol"];