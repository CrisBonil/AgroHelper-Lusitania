<?php
require_once "../helpers/auth.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Plantilla de Empleados AgroHelper</title>
</head>
<body class="modo-oscuro">
  <div class="app-contenedor">

    <!-- BARRA SUPERIOR / HEADER -->
    <header id="topbar">
      <div class="app-header-left">
        <img class="logoImg" id="logoImg" src="../imgs/homeReal.svg" alt="logo">
      </div>

      <nav class="main-nav">
        <a href="index.php">Atrás</a>
        <a href="../Inventario/index.php">Inventario</a>
        <a href="mostrar_tarea.php" class="active">Mostrar Tareas</a>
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

    <!-- TÍTULO Y TABS DE ESTA PÁGINA -->
    <div style="margin-top: 12px; display:flex; justify-content:space-between; align-items:left;">


    <!-- ========================================================= -->
    <!-- SECCION MOSTRAR PERSONA -->
    <!-- ========================================================= -->
    <section id="seccionConsulta" class="seccion form">

        <h2 class="titulos">Consulta de Tarea</h2>
 
        <form method="GET" action="mostrar_tarea.php" >
          <div class="contain">
        <select name="criterio" id="criterioBusquedaMostrar" class="grupo">
        <option value="nombre" class="grupo">Nombre</option>
        <option value="Prioridad" class="grupo">Prioridad</option>
        <option value="Estado" class="grupo">Estado</option>
        <option value="id_tarea" class="grupo">Número de ingreso</option>
        </select>
           <input type="text" name="valor" id="valorBusquedaMostrar" class="grupo">
        </div>   
           <button id="btnBuscarTarea" type="submit" class="pestañas">Buscar</button>
        </form>

     

        <div id="resultadoMostrar2">

  <div id= "datos_tarea" class="datos-tarea">

  </div>

  <div id="foto_tarea" class="foto-tarea"></div>
        </div>

    </section>
    </div>
  

    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="../js/tareasJS/mostrar_tarea.js"></script>
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/auth.js"></script>
    
</body>
</html>
