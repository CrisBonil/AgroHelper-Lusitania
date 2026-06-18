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
        <a href="../empleados/agregar_empleados.php" class="active">Agregar Animal</a>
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
    if($_GET["mensaje"] == "guardado" && isset($_GET["id_animal"])){
      $id = $_GET["id_animal"];
      $mensaje = "Animal #".$id." guardado Correctamente";
    }
    if ($_GET["mensaje"] == "error"){
      $mensaje = "Error al guardar el Animal";
    } if($_GET["mensaje"] == "duplicado"){
      $mensaje = "Ya existe un Animal con ese Numero de Identificacion";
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
     <form action="../backend/ganadoBack/guardar_ganados.php" method="POST" >
    <section id="seccionAgregar" class="seccion">
      <h2 class="titulos">Registro de Animal</h2>
         

        <div class="fila-formulario">
            <label>Nombre:</label>
            <input type="text" id="nombres" name="nombres" class="grupo campoPersona">
        </div>

        <div class="fila-formulario">
            <label>Número de Identificación:</label>
            <input type="number" id="Nidentificacion" name="Nidentificacion" class="grupo campoPersona">
        </div>

        <div class="fila-formulario" >
          <label>Sexo:</label>
          <select id="sexo" name="sexo" class="grupo campoPersona">
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Hembra</option>
          <option value="2">Macho</option>
          </select>
        </div>

        <div class="fila-formulario">
          <label>Raza:</label>
        <select id="raza" name="raza" class="grupo campoPersona">
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Brahman</option>
          <option value="2">Gyr</option>
          <option value="3">Holstein</option>
          <option value="4">Normando</option> 
          <option value="5">Brangus</option>
          <option value="6">Simmental</option>
          <option value="7">Angus</option>
          <option value="8">Jersey</option>
          <option value="9">Romosinuano</option>
          <option value="10">Blanco Orejinegro</option>
        </select>
        </div>

        <div class="fila-formulario">
            <label>Peso Actual:</label>
            <input type="number" id="peso_actual" name="peso_actual" step="0.1" min="0" placeholder="Ej.: 450.5 Kg" class="grupo campoPersona">
        </div>

        <div class="fila-formulario" >
          <label>Activo:</label>
          <select id="activo" name="activo" class="grupo campoPersona">
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Sí</option>
          <option value="2">No</option>
          </select>
        </div>     
        
        <div class="fila-formulario" >
          <label>Estado:</label>
          <select id="estado" name="estado" class="grupo campoPersona">
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Sano</option>
          <option value="2">Enfermo</option>
          <option value="3">Vendido</option>
          <option value="4">Muerto</option>
          <option value="5">Cedido</option>
          </select>
        </div>   

        <div class="fila-formulario">
            <label>Fecha de Nacimiento:</label>
            <input type="date" id="fechaNacimiento" name="fechaNacimiento" class="grupo campoPersona">
        </div>

        <div class="fila-formulario">
            <label>Fecha de Ingreso:</label>
            <input type="date" id="fechaIngreso" name="fechaIngreso" class="grupo campoPersona">
        </div>

        <div class="fila-formulario" >
          <label>Origen:</label>
          <select id="origen" name="origen" class="grupo campoPersona">
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Nacido Aquí</option>
          <option value="2">Cedido</option>
          <option value="3">Comprado</option>
          </select>
        </div>   



        <button type="submit" id="btnGuardarAnimal" class="pestañas">Guardar Animal</button>
              
    </section>

</form>

    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="../js/ganadoJS/guardar_ganado.js"></script> 
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/notifications.js"></script>
    <script src="../js/auth.js"></script>
    
</body>
</html>
