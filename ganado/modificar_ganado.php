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
    <title>Modificar ganado AgroHelper</title>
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
        <a href="../empleados/index.php">Gestion de Empleados</a>
        <a href="modificar_ganado.php" class="active">Modificar Animal</a>
        <a href="../GestionDeTareas/index.php">Gestion de Tareas</a>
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

        <h2 class="titulos">Consulta de Animales para Modificar</h2>
 
        <form id="formBuscarAnimal" >
          <div class="contain">
        <select name="criterio" id="criterioBusquedaMostrar" class="grupo">
        <option value="nombre" class="grupo">Nombre</option>
        <option value="numero_identificacion" class="grupo">Numero de Identificacion</option>
        <option value="id_animal" class="grupo">Número de ingreso</option>
        </select>
           <input type="text" name="valor" id="valorBusquedaMostrar" class="grupo">
        </div>   
           <button id="btnBuscarAnimal" type="submit" class="pestañas">Buscar</button>
        </form>

     

        <div id="resultadoMostrar2">

  <div id= "datos_animal" class="datos-animal"></div>



  <form id="formEditar">
    <section id="seccionEditar" class="seccion">
      <h2 class="titulos">Registro de Animal</h2>
         
          <p id="idAnimalMostrado"></p>

        <div class="fila-formulario">
            <label>Nombre:</label>
            <input type="text" id="nombres" name="nombres" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario">
            <label>Número de Identificación:</label>
            <input type="number" id="Nidentificacion" name="Nidentificacion" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario" >
          <label>Sexo:</label>
          <select id="sexo" name="sexo" class="grupo campoPersona" required disabled>
          <option value="" disabled selected>Seleccione</option>
          <option value="Hembra">Hembra</option>
          <option value="Macho">Macho</option>
          </select>
        </div>

        <div class="fila-formulario" required>
          <label>Raza:</label>
        <select id="raza" name="raza" class="grupo campoPersona" disabled>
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
            <input type="number" id="peso_actual" name="peso_actual" step="0.1" min="0" placeholder="Ej.: 450.5 Kg" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario" >
          <label>Activo:</label>
          <select id="activo" name="activo" class="grupo campoPersona" required disabled>
          <option value="" disabled selected>Seleccione</option>
          <option value="Si">Sí</option>
          <option value="No">No</option>
          </select>
        </div>     
        
        <div class="fila-formulario" >
          <label>Estado:</label>
          <select id="estado" name="estado" class="grupo campoPersona" required disabled>
          <option value="" disabled selected>Seleccione</option>
          <option value="Sano">Sano</option>
          <option value="Enfermo">Enfermo</option>
          <option value="Vendido">Vendido</option>
          <option value="Muerto">Muerto</option>
          <option value="Cedido">Cedido</option>
          </select>
        </div>   

        <div class="fila-formulario">
            <label>Fecha de Nacimiento:</label>
            <input type="date" id="fechaNacimiento" name="fechaNacimiento" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario">
            <label>Fecha de Ingreso:</label>
            <input type="date" id="fechaIngreso" name="fechaIngreso" class="grupo campoPersona" disabled>
        </div>

        <div class="fila-formulario" >
          <label>Origen:</label>
          <select id="Origen" name="Origen" class="grupo campoPersona" required disabled>
          <option value="" disabled selected>Seleccione</option>
          <option value="Nacido Aqui">Nacido Aquí</option>
          <option value="Cedido">Cedido</option>
          <option value="Comprado">Comprado</option>
          </select>
        </div> 


        <button type="button" id="btnModificar" class="pestañas">Modificar</button>
        <button type="button" id="btnGuardar" class="pestañas" style="display:none;">Guardar Cambios</button>
              
    </section>

</form>
    </section> 
    </div>
  

    <!-- Mensajes globales opcionales -->
    <div id="mensajesGlobales"></div>
    <script src="../js/ganadoJS/modificar_ganado.js"></script>
    <script src="../Informes/modo-tema.js"></script>
    <script src="../js/notifications.js"></script>
    <script src="../js/auth.js"></script>
</body>
</html>
