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
  <title>Adaptabilidad climática - AgroHelper</title>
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
        <a href="/controlSanitario/index.php">Control sanitario</a>
        <a href="/adaptabilidadClimatica/index.php" class="active">Clima y dron</a>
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
        Adaptabilidad climática y monitoreo con dron
      </h1>

      <div>
        <button id="btnActualizarClima" class="pestañas-small">
          Actualizar clima
        </button>
        <button id="btnNuevaMisionDron" class="pestañas-small">
          Programar misión de dron
        </button>
      </div>
    </div>

    <!-- PANEL 1: CLIMA ACTUAL Y PRONÓSTICO -->
    <section class="caja-panel" style="margin-top: 12px;">
      <h2 class="titulos">Clima actual en Hacienda Lusitania</h2>

      <div class="fila-filtros">
        <div class="filtro-item">
          <label>Ubicación</label>
          <input type="text" class="grupo" id="ubicacionClima"
                 value="Hacienda Lusitania, Puerto Boyacá" />
        </div>

        <div class="filtro-item">
          <label>Fuente de datos</label>
          <select id="fuenteClima" class="grupo">
            <option value="api">API meteorológica</option>
            <option value="manual">Ingreso manual</option>
          </select>
        </div>
      </div>

      <div style="display:flex; gap:16px; flex-wrap:wrap; margin-top:12px;">
        <!-- Resumen clima actual -->
        <div style="flex:1 1 260px;">
          <h3 class="titulos">Resumen actual</h3>
          <table class="tabla-informe">
            <tbody>
              <tr>
                <th>Temperatura</th>
                <td id="climaTemp">-- °C</td>
              </tr>
              <tr>
                <th>Humedad</th>
                <td id="climaHumedad">-- %</td>
              </tr>
              <tr>
                <th>Precipitación</th>
                <td id="climaLluvia">-- mm</td>
              </tr>
              <tr>
                <th>Viento</th>
                <td id="climaViento">-- km/h</td>
              </tr>
              <tr>
                <th>Condición</th>
                <td id="climaCondicion">--</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pronóstico simple -->
        <div style="flex:1 1 320px;">
          <h3 class="titulos">Pronóstico próximos días</h3>
          <table class="tabla-informe" id="tablaPronostico">
            <thead>
              <tr>
                <th class="clase-th">Día</th>
                <th class="clase-th">Condición</th>
                <th class="clase-th">Temp. min/max</th>
                <th class="clase-th">Lluvia</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Hoy</td>
                <td>--</td>
                <td>-- / -- °C</td>
                <td>-- mm</td>
              </tr>
              <tr>
                <td>Mañana</td>
                <td>--</td>
                <td>-- / -- °C</td>
                <td>-- mm</td>
              </tr>
              <tr>
                <td>+2 días</td>
                <td>--</td>
                <td>-- / -- °C</td>
                <td>-- mm</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- PANEL 2: RECOMENDACIONES OPERATIVAS -->
    <section class="caja-panel">
      <h2 class="titulos">Recomendaciones operativas según clima</h2>

      <div style="display:flex; gap:16px; flex-wrap:wrap;">
        <!-- Recomendaciones para potreros y ganado -->
        <div style="flex:1 1 320px;">
          <h3 class="titulos">Pastoreo y potreros</h3>
          <ul style="color:#E8EEEE; font-size:14px; padding-left:18px;">
            <li id="recPastoreo1">Sin recomendaciones cargadas.</li>
            <li id="recPastoreo2"></li>
          </ul>
        </div>

        <!-- Recomendaciones para insumos y labores -->
        <div style="flex:1 1 320px;">
          <h3 class="titulos">Insumos y actividades</h3>
          <ul style="color:#E8EEEE; font-size:14px; padding-left:18px;">
            <li id="recInsumos1">Sin recomendaciones cargadas.</li>
            <li id="recInsumos2"></li>
          </ul>
        </div>

        <!-- Recomendaciones de riesgo -->
        <div style="flex:1 1 320px;">
          <h3 class="titulos">Riesgos y alertas</h3>
          <ul style="color:#E8EEEE; font-size:14px; padding-left:18px;">
            <li id="recRiesgos1">Sin alertas.</li>
            <li id="recRiesgos2"></li>
          </ul>
        </div>
      </div>
    </section>

    <!-- PANEL 3: MONITOREO Y MISIONES DEL DRON -->
    <section class="caja-panel">
      <h2 class="titulos">Monitoreo con dron</h2>

      <div style="display:flex; gap:16px; flex-wrap:wrap;">
        <!-- Formulario de misión de dron -->
        <div style="flex:1 1 320px;">
          <h3 class="titulos">Programar misión</h3>

          <div class="fila-formulario">
            <label>Tipo de misión:</label>
            <select id="tipoMisionDron" class="grupo">
              <option value="inspeccion-potreros">Inspección de potreros</option>
              <option value="conteo-ganado">Conteo visual de ganado</option>
              <option value="supervision-operarios">Supervisión de operarios</option>
              <option value="otra">Otra</option>
            </select>
          </div>

          <div class="fila-formulario">
            <label>Área / potrero objetivo:</label>
            <input type="text" id="areaMisionDron" class="grupo"
                   placeholder="Ej: Potrero A, Lote B, zona río...">
          </div>

          <div class="fila-formulario">
            <label>Fecha y hora:</label>
            <input type="datetime-local" id="fechaHoraMisionDron" class="grupo">
          </div>

          <div class="fila-formulario">
            <label>Objetivo de la misión:</label>
            <textarea id="objetivoMisionDron" class="grupo" rows="3"
              placeholder="Ej: Verificar estado de cercas, evaluar calidad de pasto..."></textarea>
          </div>

          <button id="btnGuardarMisionDron" class="pestañas">
            Guardar misión de dron
          </button>
        </div>

        <!-- Lista de misiones registradas -->
        <div style="flex:1 1 420px;">
          <h3 class="titulos">Misiones programadas / historial</h3>

          <table class="tabla-informe" id="tablaMisionesDron">
            <thead>
              <tr>
                <th class="clase-th">ID</th>
                <th class="clase-th">Tipo</th>
                <th class="clase-th">Área</th>
                <th class="clase-th">Fecha y hora</th>
                <th class="clase-th">Estado</th>
                <th class="clase-th">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <!-- Ejemplo; luego lo llenas con JS -->
              <tr>
                <td>D-001</td>
                <td>Inspección de potreros</td>
                <td>Potrero A</td>
                <td>2026-02-10 06:30</td>
                <td>Pendiente</td>
                <td>
                  <button class="pestañas-small">Marcar en vuelo</button>
                </td>
              </tr>
              <tr>
                <td>D-002</td>
                <td>Conteo ganado</td>
                <td>Lote B</td>
                <td>2026-02-05 17:00</td>
                <td>Completada</td>
                <td>
                  <button class="pestañas-small">Ver reporte</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>

  <div id="mensajesGlobales"></div>
  <script src="/Informes/modo-tema.js"></script>
  <script src="../js/auth.js"></script>
  <!-- Más adelante: adaptabilidad-climatica.js para conectar API clima y dron -->
</body>
</html>
