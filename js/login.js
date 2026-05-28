document.addEventListener('DOMContentLoaded', () => {
  console.log("🔥 LOGIN JS CARGADO");
  const btnIngresar = document.getElementById('btingresar');
  const toro = document.getElementById('torosilueta');
  const loginBox = document.getElementById('loginbox');
  const formLogin = document.querySelector('form');
  const inputs = loginBox.querySelectorAll('input');
  const errorMsg = document.getElementById("noAcceso");

  // ANIMACIÓN INICIAL
btnIngresar.onclick = () => {
  btnIngresar.remove();

  document.body.classList.add('fade-bg');

  setTimeout(() => {
    toro.classList.add('visible');
  },  20);

  setTimeout(() => {
    loginBox.classList.add('visible');
  }, 80);
};

  // LOGIN
formLogin.addEventListener("submit", async (e) => {
  e.preventDefault();

  console.log("🟢 SUBMIT CAPTURADO");

  try {

    const resp = await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        username: inputs[0].value.trim(),
        password: inputs[1].value.trim()
      })
    });

const data = await resp.json();

console.log("LOGIN DATA:", data);

if (data.success) {

  console.log("LOGIN DATA:", data);

  setTimeout(() => {
    window.location.href =
      data.rol == 6
        ? "/ProyectoAgroHelperLusitania/pantallaPrincipal/indexAdmin.php"
        : "/ProyectoAgroHelperLusitania/pantallaPrincipal/index.php";
  }
);

}

else {
      mostrarError(data.message);
    }

  } catch (error) {
    console.error("Error en login:", error);
    mostrarError("Error de conexión");
  }

});

  function mostrarError(msg) {
    loginBox.classList.add('login-error');

    inputs.forEach(input => {
      input.classList.add('inputError');
      input.value = '';
    });

    errorMsg.style.display = "block";
    errorMsg.textContent = msg;

    setTimeout(() => {
      loginBox.classList.remove('login-error');
    }, 500);
  }

 
});