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
        <a href="../empleados/agregar_empleados.php" class="active">Agregar Empleados</a>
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
  if(isset($_GET["mensaje"])) {
    if($_GET["mensaje"] == "guardado" && isset($_GET["id_empleado"])){
      $id = $_GET["id_empleado"];
      $mensaje = "Empleado #".$id." guardado Correctamente";
    }
    if ($_GET["mensaje"] == "error"){
      $mensaje = "Error al guardar el Empleado";
    } if($_GET["mensaje"] == "duplicado"){
      $mensaje = "Ya existe un empleado con ese Numero de Identificacion";
    }

  }
?>
  
  <?php if($mensaje != "") : ?>

    <div id="mensajeSistema">
      <?php echo $mensaje; ?>
    </div>

    <?php endif; ?>

    <!-- ========================================================= -->
    <!-- SECCION AGREGAR PERSONA -->
    <!-- ========================================================= -->
     <form action="../backend/empleados/guardar_empleado.php" method="POST" enctype="multipart/form-data">
    <section id="seccionAgregar" class="seccion">
      <h2 class="titulos">Registro de Persona</h2>
         

        <div class="fila-formulario">
            <label>Nombres:</label>
            <input type="text" id="nombres" name="nombres" class="grupo campoPersona" >
        </div>

        <div class="fila-formulario">
            <label>Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos" class="grupo campoPersona" >
        </div>

        <div class="fila-formulario" >
          <label>Rol del Empleado</label>
          <select id="" name="tipo_rol" class="grupo campoPersona" >
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Operario</option>
          <option value="2">Cerquero</option> 
          <option value="3">Ordeñador</option> 
          <option value="4">Veterinario</option>  
          <option value="5">Encargado</option>      
          <option value="6">Administrador</option>         
          <option value="8">Operario sin acceso al sistema</option>
          </select>
        </div>

        <div class="fila-formulario">
          <label>Tipo de Documento:</label>
        <select id="number" name="tipo_documento" class="grupo campoPersona">
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Cedula de Ciudadania</option>
          <option value="2">Cedula de Extranjeria</option>
          <option value="3">Pasaporte</option>
          <option value="4">Tarjeta de Identidad</option>
        </select>
        </div>

        <div class="fila-formulario">
            <label>Número de Identificación:</label>
            <input type="" id="Nidentificacion" name="Nidentificacion" class="grupo campoPersona" >
        </div>

        <div class="fila-formulario">
            <label>Fecha de nacimiento:</label>
            <input type="date" id="fechaNacimiento" name="fechaNacimiento" class="grupo campoPersona" >
        </div>

        <div class="fila-formulario">
            <label>Correo Electrónico:</label>
            <input type="email" id="correo" name="correo" class="grupo campoPersona" >
        </div>

        <div class="fila-formulario">
            <label>Ciudad de origen:</label>
            <input type="text" id="ciudadOrigen" name="ciudadOrigen" class="grupo campoPersona">
        </div> 

        <div class="fila-formulario">
            <label>Salario:</label>
            <input type="number" id="salario" name="salario" class="grupo campoPersona">
        </div>

        <div class="fila-formulario">
            <label>Numero de Hijos:</label>
            <input type="number" id="hijos" name="hijos" class="grupo campoPersona">
        </div>

        <div id="fotoActual" name="fotoActual" class="fila-formulario">
    <label>Foto:</label>
    <input 
        type="file"
        id="fotoPersona"
        name="fotoPersona"
        accept="image/*"
        capture="environment"
        class="grupo"
        
        >
     <span id="estadoFoto" style="margin-left:10px; font-style:italic;"></span>
</div>




        <button type="submit" id="btnGuardarPersona" class="pestañas">Guardar Persona</button>
              
    </section>

</form>

    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="agregar_empleados.js"></script> 
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/notifications.js"></script>
    <script src="../js/auth.js"></script>
    
</body>
</html>
