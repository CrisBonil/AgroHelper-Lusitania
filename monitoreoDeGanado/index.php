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
    <a href="../Inventario/index.php">Inventario</a>
    <a href="../ganado/index.php" class="active">Ganado</a>
    <a href="../Informes/index.php">Informes</a>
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

    <!-- Layout principal: filtros a la izquierda + contenido a la derecha -->
    <main class="app-layout">
      <!-- Columna izquierda: filtros de ganado -->
      <aside class="panel-lateral">
        <h3>Filtros de ganado</h3>

        <div class="filter-group" style="margin-bottom: 0.75rem;">
          <label for="filter-lot">Lote / Potrero</label>
          <select id="filter-lot" class="grupo">
            <option value="">Todos</option>
            <option value="lote-a">Lote A</option>
            <option value="lote-b">Lote B</option>
            <option value="lote-c">Lote C</option>
          </select>
        </div>

        <div class="filter-group" style="margin-bottom: 0.75rem;">
          <label for="filter-status">Estado de salud</label>
          <select id="filter-status" class="grupo">
            <option value="">Todos</option>
            <option value="sano">Sano</option>
            <option value="observacion">En observación</option>
            <option value="enfermo">Enfermo</option>
          </select>
        </div>

        <div class="filter-group" style="margin-bottom: 0.75rem;">
          <label for="filter-sex">Sexo</label>
          <select id="filter-sex" class="grupo">
            <option value="">Todos</option>
            <option value="hembra">Hembra</option>
            <option value="macho">Macho</option>
          </select>
        </div>

        <div class="filter-group" style="margin-bottom: 0.75rem;">
          <label for="filter-date-from">Desde (fecha registro)</label>
          <input type="date" id="filter-date-from" class="grupo" />
        </div>

        <div class="filter-group" style="margin-bottom: 1rem;">
          <label for="filter-date-to">Hasta</label>
          <input type="date" id="filter-date-to" class="grupo"/>
        </div>

        <button class="pestañas-small" style="width: 100%; margin-bottom: 0.5rem;">
          Aplicar filtros
        </button>

        <button class="pestañas-small" style="width: 100%;">
          Limpiar filtros
        </button>
      </aside>

      <!-- Zona central / derecha: dashboard de ganado -->
      <section class="panel-contenido">
        <!-- Tarjetas de resumen -->
        <div id="report-filters" class="caja-panel">
          <div class="filter-group">
            <label>Total de animales</label>
            <div style="font-size: 1.1rem; font-weight: 700;">
              400
            </div>
          </div>

          <div class="filter-group">
            <label>Promedio de peso (kg)</label>
            <div style="font-size: 1.1rem; font-weight: 700;">
              380
            </div>
          </div>

          <div class="filter-group">
            <label>Animales enfermos</label>
            <div style="font-size: 1.1rem; font-weight: 700; color: #b91c1c;">
              5
            </div>
          </div>

          <div class="filter-group">
            <label>Lotes activos</label>
            <div style="font-size: 1.1rem; font-weight: 700;">
              3
            </div>
          </div>
        </div>

        <!-- Barra de acciones -->
        <div id="report-actions" class="caja-panel" style="display:flex; justify-content:space-between; align-items:center;">
          <div id="report-actions-left">
            <button class="pestañas-small">
              Registrar animal
            </button>

            <button class="pestañas-small">
              Generar informe de ganado
            </button>
          </div>

          <div id="report-actions-right" class="export-buttons">
            <button class="pestañas-small">Exportar PDF</button>
            <button class="pestañas-small">Exportar Excel</button>
          </div>
        </div>

        <!-- Panel de tablas y detalle -->
        <div id="report-preview" class="caja-panel">
          <h2 class="specialCase">Monitoreo de ganado</h2>

          <!-- Tabla de animales -->
          <section class="report-section">
            <h3 class="specialCase">Listado de animales</h3>
            <table class="report-table">
              <thead>
                <tr>
                  <th class="clase-th">ID</th>
                  <th class="clase-th">Nombre</th>
                  <th class="clase-th">Sexo</th>
                  <th class="clase-th">Raza</th>
                  <th class="clase-th">Peso actual (kg)</th>
                  <th class="clase-th">Estado</th>
                  <th class="clase-th">Lote / Potrero</th>
                  <th class="clase-th">Último control</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>001</td>
                  <td>Vaca 001</td>
                  <td>Hembra</td>
                  <td>Brahman</td>
                  <td>420</td>
                  <td>Sano</td>
                  <td>Lote A</td>
                  <td>01/02/2026</td>
                </tr>
                <tr>
                  <td>002</td>
                  <td>Toro 002</td>
                  <td>Macho</td>
                  <td>Brangus</td>
                  <td>510</td>
                  <td>En observación</td>
                  <td>Lote B</td>
                  <td>28/01/2026</td>
                </tr>
                <tr>
                  <td>003</td>
                  <td>Vaca 003</td>
                  <td>Hembra</td>
                  <td>Normando</td>
                  <td>360</td>
                  <td>Enfermo</td>
                  <td>Lote C</td>
                  <td>30/01/2026</td>
                </tr>
              </tbody>
            </table>
          </section>

          <!-- Detalle de un animal (para cuando haces clic en la tabla en el futuro) -->
          <section class="report-section">
            <h3 class="specialCase">Detalle del animal seleccionado</h3>

            <table class="report-table">
              <tbody>
                <tr>
                  <th class="clase-th">ID</th>
                  <td>001</td>
                  <th class="clase-th">Nombre</th>
                  <td>Vaca 001</td>
                </tr>
                <tr>
                  <th class="clase-th">Fecha de nacimiento</th>
                  <td>15/03/2022</td>
                  <th class="clase-th">Raza</th>
                  <td>Brahman</td>
                </tr>
                <tr>
                  <th class="clase-th">Peso actual</th>
                  <td>420 kg</td>
                  <th class="clase-th">Estado de salud</th>
                  <td>Sano</td>
                </tr>
                <tr>
                  <th class="clase-th">Lote actual</th>
                  <td>Lote A</td>
                  <th class="clase-th">Último tratamiento</th>
                  <td>Desparasitación - 10/01/2026</td>
                </tr>
              </tbody>
            </table>
          </section>
        </div>
      </section>
    </main>
  </div>
  <script src="../Informes/modo-tema.js"></script>
  <script src="../js/auth.js"></script>
</body>
</html>
