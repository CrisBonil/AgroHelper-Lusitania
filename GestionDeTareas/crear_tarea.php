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
    <title>Agregar Tareas AgroHelper</title>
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
        <a href="crear_tarea.php" class="active">Agregar Tareas</a>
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

    <?php
$mensaje = "";

if(isset($_GET["mensaje"])){

    if($_GET["mensaje"] == "guardado" && isset($_GET["id_Tarea"])){
        $id = $_GET["id_Tarea"];
        $mensaje = "Tarea #".$id." creada correctamente";
    }

    if($_GET["mensaje"] == "error"){
        $mensaje = "Error al crear la tarea";
    }
}
?>

<?php if($mensaje != ""): ?>
    <div id="mensajeSistema">
        <?php echo $mensaje; ?>
    </div>
<?php endif; ?>

    <!-- ========================================================= -->
    <!-- SECCION AGREGAR PERSONA -->
    <!-- ========================================================= -->
     <form action="../backend/tareasBack/crear_tareas.php" method="POST" enctype="multipart/form-data">
    <section id="seccionAgregar" class="seccion">
      <h2 class="titulos">Crear Tarea</h2>
         

        <div class="fila-formulario">
        <label>Tipo de tarea:</label>
        <select id="tipoTarea" name="tipoTarea" class="grupo campoPersona">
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
            <input id="nombre" name="nombre" class="grupo campoPersona" rows="3"></input>
        </div> 

        <div class="fila-formulario">
            <label>Descripcion:</label>
            <textarea id="descripcion" name="descripcion" class="grupo campoPersona" rows="3"></textarea>
        </div> 

        <div class="fila-formulario">
            <label>Fecha Limite:</label>
            <input type="date" id="fechaLimite" name="fechaLimite" class="grupo campoPersona">
        </div>

        <div class="fila-formulario" >
          <label>Prioridad:</label>
          <select id="prioridad" name="prioridad" class="grupo campoPersona">
          <option value="" disabled selected>Seleccione</option>
          <option value="Baja">Baja</option>
          <option value="Media">Media</option> 
          <option value="Alta">Alta</option> 
          <option value="Urgente">Urgente</option>
          </select>
        </div>

        <div id="fotoActual" name="fotoActual" class="fila-formulario">
    <label>Foto:</label>
    <input 
        type="file"
        id="fotoTarea"
        name="fotoTarea"
        accept="image/*"
        capture="environment"
        class="grupo"
        
        >
     <span id="estadoFoto" style="margin-left:10px; font-style:italic;"></span>
</div>



        <input type="hidden" name="estado" value="pendiente">
        <button type="submit" id="btnGuardarTarea" class="pestañas">Guardar Tarea</button>
              
    </section>

</form>

    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="../js/tareasJS/crear_tarea.js"></script> 
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/notifications.js"></script>
    <script src="../js/auth.js"></script>
</body>
</html>
