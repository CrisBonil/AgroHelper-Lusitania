<?php
require_once "../helpers/auth.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Generación de informes - AgroHelper</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<script src="modo-tema.js"></script>
<body class="modo-oscuro">
  <header class="app-header">
    <div class="app-header-left">
      <img src="/imgs/homeReal.svg" alt="AgroHelper" class="app-header-logo" />
    </div>
    <nav class="app-header-nav">
      <a href="/pantallaPrincipal/index.php">Inicio</a>
      <a href="/empleados/index.php">Empleados</a>
      <a href="/ganado/index.php">Ganado</a>
      <a href="/Informes/index.php" class="activo">Informes</a>
      <button id="btnToggleModo" class="pestañas" style="padding:6px 10px;">
      Modo claro
     </button>
    </nav>
    <div class="app-header-user">
            <span id="nombreUsuarioHeader">
  <?php echo $_SESSION['nombre'] ?? 'Sin nombre'; ?> <?php echo $_SESSION['apellido'] ?? ''; ?>
</span>
      <button id="btnLogout" class="btn-logout">Cerrar sesión</button>
    </div>
  </header>

  <main class="app-layout">
    <!-- Lateral: secciones del informe -->
    <aside class="panel-lateral">
      <h3>Secciones del informe</h3>

      <button class="btn-seccion activa" data-section="existencias">
        Existencias de inventario
      </button>
      <button class="btn-seccion" data-section="movimientos">
        Movimientos de insumos
      </button>
      <button class="btn-seccion" data-section="categorias">
        Insumos por categoría
      </button>
      <button class="btn-seccion" data-section="uso-actividad">
        Uso por actividad / área
      </button>
      <button class="btn-seccion" data-section="ganado">
        Ganado por lote
      </button>
      <button class="btn-seccion" data-section="tratamientos">
        Tratamientos sanitarios
      </button>
    </aside>

    <!-- Panel principal -->
    <section class="panel-contenido">
      <!-- Filtros -->
      <div class="caja-panel">
        <div class="fila-filtros">
          <div class="filtro-item">
            <label for="fecha-desde">Desde</label>
            <input type="date" id="fecha-desde" class="grupo" />
          </div>
          <div class="filtro-item">
            <label for="fecha-hasta">Hasta</label>
            <input type="date" id="fecha-hasta" class="grupo" />
          </div>
          <div class="filtro-item">
            <label for="filtro-almacen">Almacén</label>
            <select id="filtro-almacen" class="grupo">
              <option value="">Todos</option>
              <option value="herramientas">Herramientas</option>
              <option value="medicamentos">Medicamentos</option>
              <option value="cercas">Cercas</option>
            </select>
          </div>
          <div class="filtro-item">
            <label for="filtro-categoria">Categoría de insumo</label>
            <select id="filtro-categoria" class="grupo">
              <option value="">Todas</option>
              <option value="venenos">Venenos</option>
              <option value="alambres">Alambres</option>
              <option value="vacunas">Vacunas</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Acciones -->
      <div class="caja-panel" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
          <button id="btnGenerar" class="pestañas">
            Generar informe
          </button>
          <button id="btnModificarDisenio" class="pestañas">
            Modificar diseño
          </button>
        </div>
        <div>
          <button class="pestañas" style="padding:8px 16px;">Exportar PDF</button>
          <button class="pestañas" style="padding:8px 16px;">Exportar Excel</button>
        </div>
      </div>

      <!-- Vista previa -->
      <div class="caja-panel">
        <h2 class="titulo-panel">Vista previa del informe</h2>

        <!-- Tabla: existencias de inventario -->
        <section id="seccion-existencias" class="seccion-informe">
          <h3 class="titulos">Existencias de inventario</h3>
          <table class="tabla-informe">
            <thead>
              <tr>
                <th class="clase-th">Producto</th>
                <th class="clase-th">Unidad</th>
                <th class="clase-th">Cantidad</th>
                <th class="clase-th">Almacén</th>
                <th class="clase-th">Stock mínimo</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Alambre de púas</td>
                <td>Rollo</td>
                <td>25</td>
                <td>Cercas</td>
                <td>10</td>
              </tr>
              <tr>
                <td>Vacuna Bovi‑Shield</td>
                <td>Dosis</td>
                <td>120</td>
                <td>Medicamentos</td>
                <td>30</td>
              </tr>
            </tbody>
          </table>
        </section>

        <!-- Más secciones (movimientos, categorías, etc.) las puedes copiar con este mismo patrón -->
      </div>
    </section>
  </main>

  <!-- Aquí luego puedes enganchar tu JS para mostrar/ocultar secciones, generar PDF, etc. -->
</body>
</html>