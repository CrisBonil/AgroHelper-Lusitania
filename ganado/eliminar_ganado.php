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
    <title>Eliminar Animales AgroHelper</title>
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
        <a href="../Gestion DeTareas/index.php">Gestion de Tareas</a>
        <a href="eliminar_ganado.php" class="active">Eliminar Animal</a>
        <a href="../AccesoColaborativo/index.php">Acceso Colaborativo</a>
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

        <h2 class="titulos">Consulta de Animal a eliminar</h2>
 
        <form id="formBuscarAnimal" >
        <div class="contain">
        <select name="criterio" id="criterioBusquedaMostrar" class="grupo">
        <option value="nombre" class="grupo">Nombre</option>
        <option value="numero_identificacion" class="grupo">Numero de Identificacion</option>
        <option value="id_animal" class="grupo">Número de ingreso</option>
        </select>
           <input type="text" name="valor" id="valorBusquedaMostrar" class="grupo">
        <select name="estado" id="estado" class="grupo">
          <option value="activo">Activo</option>
          <option value="inactivo">Inactivo</option>
          <option value="todos">Todos</option>
        </select>
        </div>   
           <button id="btnBuscarAnimal" type="submit" class="pestañas">Buscar</button>
        </form>

     

        <div id="resultadoMostrar2">

  <div id= "datos_animal" class="datos-animal"></div>
    </section>
    </div>
  
            <button type="button" id="btnEliminar" class="pestañas" style="display:none">Eliminar Animal</button>
            <button type="button" id="btnActivar" class="pestañas" style="display:none">Reactivar Animal</button>


    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="../js/ganadoJS/eliminar_ganado.js"></script>
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/notifications.js"></script>
    <script src="../js/auth.js"></script>
</body>
</html>
