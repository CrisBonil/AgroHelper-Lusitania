<!DOCTYPE html>
<html lang="es">
<head>
  <title>AgroHelper Login</title>
<link rel="stylesheet" href="/ProyectoAgroHelperLusitania/css/login.css">
</head>
<body>
  <main class="login-container">
    <!-- BOTÓN CENTRADO -->
    <button id="btingresar" class="btn-ingresar-inicial">Ingresar</button> 
    
    <!-- Toro silueta -->
    <img src="/ProyectoAgroHelperLusitania/imgs/ToroAgroHelperaMARILLO.png"  id="torosilueta" alt="Toro">

    <!-- Login -->
    <section id="loginbox">
      <h1><img src="imgs/LetrasHomeAmarillo.svg" alt="" style="width: auto; height: 50px;"></h1>
      <p><br>
      <br></p>
      <form>
        <input class="campoPersona" type="text" placeholder="Usuario">
        <input class="campoPersona" type="password" placeholder="Contraseña" >
        <div id="noAcceso" style="display:none;">El Usuario o la Contraseña son incorrectos</div>
        <button type="submit">🚀 Acceder</button>
        <p style="color: white;">¿Olvidaste tu Contraseña?</p>
      </form>
    </section>
  </main>
  <script src="/ProyectoAgroHelperLusitania/js/login.js"></script>
</body>
</html>
