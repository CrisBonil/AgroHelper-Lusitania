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
        <a href="modificar_tarea.php" class="active">Modificar tareas</a>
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
 
        <form method="GET" action="modificar_tarea.php" >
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

  <div id= "datos_tarea" class="datos-tarea"></div>



  <form id="formEditar">
    <section id="seccionEditar" class="seccion">
      <h2 class="titulos">Modificar Tarea</h2>
         
          <p id="idTareaMostrada"></p>

<div class="fila-formulario">
        <label>Tipo de tarea:</label>
        <select id="tipoTarea" name="tipoTarea" class="grupo campoPersona" required disabled>
            <option value="" disabled selected>Seleccione</option>
            <option value="1">Mantenimiento</option>
            <option value="2">Sanitario</option>
            <option value="3">Revisión</option>
            <option value="4">Emergencia</option>
            <option value="5">Seguridad</option>
            <option value="6">Limpieza</option>
            <option value="7">Traslado</option>
            <option value="8">Climatico</option>
        </select>
        </div>

        <div class="fila-formulario">
            <label>Nombre:</label>
            <input id="nombre" name="nombre" class="grupo campoPersona" rows="3" required disabled></input>
        </div> 

        <div class="fila-formulario">
            <label>Descripcion:</label>
            <textarea id="descripcion" name="descripcion" class="grupo campoPersona" rows="3" required disabled></textarea>
        </div> 

        <div class="fila-formulario">
            <label>Fecha Limite:</label>
            <input type="date" id="fechaLimite" name="fechaLimite" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario" >
          <label>Prioridad:</label>
          <select id="prioridad" name="prioridad" class="grupo campoPersona" required disabled>
          <option value="" disabled selected>Seleccione</option>
          <option value="Baja">Baja</option>
          <option value="Media">Media</option> 
          <option value="Alta">Alta</option> 
          <option value="Urgente">Urgente</option>
          </select>
        </div>

        <div id="fotoActual" name="fotoActual" class="fila-formulario" >
    <label>Foto:</label>
    <input 
        type="file"
        id="inputFoto"
        name="inputFoto"
        accept="image/*"
        capture="environment"
        class="grupo campoPersona"
        disabled
      >
      <div id="fotoTarea"></div>
     <span id="estadoFoto" style="margin-left:10px; font-style:italic;"></span>
</div>




        <button type="button" id="btnModificar" class="pestañas">Modificar</button>
        <button type="button" id="btnGuardar" class="pestañas" style="display:none;">Guardar Cambios</button>
              
    </section>

</form>

  <div id="foto_empleado" class="foto-empleado"></div>
        </div>

    </section>
    </div>
  

    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="../js/tareasJS/modificar_tarea.js"></script>
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/notifications.js"></script>
    <script src="../js/auth.js"></script>
    
</body>
</html>
