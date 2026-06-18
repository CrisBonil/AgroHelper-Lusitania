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
        <a href="../empleados/eliminar_empleados.php" class="active">Eliminar Empleados</a>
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

        <h2 class="titulos">Consulta de Persona</h2>
 
        <form method="GET" action="mostrar_empleados.php" >
          <div class="contain">
        <select name="criterio" id="criterioBusquedaMostrar" class="grupo">
        <option value="nombres" class="grupo">Nombre</option>
        <option value="Apellidos" class="grupo">Apellidos</option>
        <option value="NumeroDeIdentidad" class="grupo">Identificación</option>
        <option value="id_empleado" class="grupo">Número de ingreso</option>
        </select>
           <input type="text" name="valor" id="valorBusquedaMostrar" class="grupo">
        <select name="estado" id="estado" class="grupo">
          <option value="activo">Activo</option>
          <option value="inactivo">Inactivo</option>
          <option value="todos">Todos</option>
        </select>
        </div>   
           <button id="btnBuscarPersona" type="submit" class="pestañas">Buscar</button>
        </form>

     

        <div id="resultadoMostrar2">

  <div id= "datos_empleado" class="datos-empleado">

  </div>

  <div id="foto_empleado" class="foto-empleado"></div>
        </div>

    </section>
    </div>
  
            <button type="button" id="btnEliminar" class="pestañas" style="display:none">Eliminar Empleado</button>
            <button type="button" id="btnActivar" class="pestañas" style="display:none">Reactivar Empleado</button>


    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="eliminar_empleados.js"></script>
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/auth.js"></script>
    
</body>
</html>
