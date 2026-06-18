<?php
require_once "../helpers/auth.php";
requireAdmin();
?>

<!DOCTYPE html>
<html lang="es" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/stylesFromUsers.css">
    <title>Modulo Usuarios AgroHelper</title>
</head>
<body  class="modo-oscuro">
     <div class="app-contenedor">

    <!-- BARRA SUPERIOR / HEADER -->
    <header id="topbar">
      <div class="app-header-left">
        <img class="logoImg" id="logoImg" src="../imgs/homeReal.svg" alt="logo">
      </div>

      <nav class="main-nav">
        <a href="../pantallaPrincipal/index.php">Atrás</a>
        <a href="../Inventario/index.php">Inventario</a>
        <a href="../empleados/agregar_empleados.php" class="active">Agregar Ususarios</a>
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
    </div>
   
<section id="seccionUsuarios" class="seccion form">

    <h2 class="titulos">Gestión de Usuarios</h2>

    <!-- FORMULARIO -->
    <form id="formUsuarios">

        <div class="contain1">

            <div class="fila-formulario1">
                <label>Empleado:</label>
                <select id="empleadoSeleccionado" name="empleadoSeleccionado" class="grupo">
                    <option value="">Seleccione</option>
                </select>
            </div>

            <div class="fila-formulario1">
                <label>Username:</label>
                <input type="text" id="usernameUsuario" class="grupo">
            </div>

            <div class="fila-formulario1">
                <label>Password:</label>
                <input type="password" id="passwordUsuario" class="grupo">
            </div>

            <div class="fila-formulario1">
                <label>Estado:</label>
                <select id="estadoUsuario" class="grupo">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                </select>
            </div>

        </div>

        <button type="submit" class="pestañas usuarios-btn usuarios-editar" id="btnGuardarUsuario">Guardar Usuario</button>
        <button type="button" class="pestañas" id="btnCancelar">Cancelar Edicion</button>

    </form>

    <!-- MENSAJES -->
    <div id="mensajesUsuarios"></div>

    <!-- TABLA -->
    <div class="usuarios-tabla-contenedor">

        <table id="tablaUsuarios" class="usuarios-tabla">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Empleado</th>
                    <th>Username</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody id="cuerpoTablaUsuarios">
                <!-- JS llena esto -->
            </tbody>

        </table>

    </div>

</section>
</section>
<div id="modalConfirmacion" class="modal-confirmacion">
    <div class="modal-contenido">
        <p id="textoConfirmacion">¿Seguro que deseas realizar esta acción?</p>
        
        <div class="modal-botones">
            <button id="btnCancelarModal" class="btn-cancelar">Cancelar</button>
            <button id="btnConfirmarModal" class="btn-confirmar">Confirmar</button>
        </div>
    </div>
</div>


<script src="../js/global.js"></script>
<script src="../js/usuariosJS/index.js"></script>
<script src="../Informes/modo-tema.js"></script>
<script src="../js/auth.js"></script>

</body>
</html>