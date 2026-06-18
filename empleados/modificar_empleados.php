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
        <a href="../empleados/modificar_empleados.php" class="active">Modificar O Eliminar Empleados</a>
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
        </div>   
           <button id="btnBuscarPersona" type="submit" class="pestañas">Buscar</button>
        </form>

     

        <div id="resultadoMostrar2">

  <div id= "datos_empleado" class="datos-empleado"></div>



  <form id="formEditar">
    <section id="seccionEditar" class="seccion">
      <h2 class="titulos">Registro de Persona</h2>
         
          <p id="idEmpleadoMostrado"></p>

        <div class="fila-formulario">
            <label>Nombres:</label>
            <input id="nombres" name="nombres" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario">
            <label>Apellidos:</label>
            <input id="apellidos" name="apellidos" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario" >
          <label>Rol del Empleado</label>
          <select id="tipo_rol" name="tipo_rol" class="grupo campoPersona" required disabled>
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

        <div class="fila-formulario" required>
          <label>Tipo de Documento:</label>
        <select id="number" name="tipo_documento" class="grupo campoPersona" disabled>
          <option value="" disabled selected>Seleccione</option>
          <option value="1">Cedula de Ciudadania</option>
          <option value="2">Cedula de Extranjeria</option>
          <option value="3">Pasaporte</option>
          <option value="4">Tarjeta de Identidad</option>
        </select>
        </div>

        <div class="fila-formulario">
            <label>Número de Identificación:</label>
            <input id="Nidentificacion" name="Nidentificacion" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario">
            <label>Fecha de nacimiento:</label>
            <input id="fechaNacimiento" name="fechaNacimiento" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario">
            <label>Correo Electrónico:</label>
            <input id="correo" name="correo" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario">
            <label>Ciudad de origen:</label>
            <input id="ciudadOrigen" name="ciudadOrigen" class="grupo campoPersona" disabled>
        </div> 

        <div class="fila-formulario">
            <label>Salario:</label>
            <input id="salario" name="salario" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario">
            <label>Numero de Hijos:</label>
            <input id="hijos" name="hijos" class="grupo campoPersona" disabled>
        </div>

        <div id="fotoActual" name="fotoActual" class="fila-formulario">
    <label>Foto:</label>
    <input 
        type="file"
        id="fotoPersona"
        name="fotoPersona"
        accept="image/*"
        capture="environment"
        class="grupo campoPersona"
         disabled
        >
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
    <script src="modificar_empleados.js"></script>
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/notifications.js"></script>
    <script src="../js/auth.js"></script>
</body>
</html>
