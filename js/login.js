document.addEventListener('DOMContentLoaded', () => {
  const btnIngresar = document.getElementById('btingresar');
  const toro = document.getElementById('torosilueta');
  const loginBox = document.getElementById('loginbox');
  const formLogin = loginBox.querySelector('form');
  const inputs = loginBox.querySelectorAll('input');
  
  // 1. ANIMACIÓN INICIAL
  btnIngresar.onclick = () => {
    console.log('🔥 Click inicial');
    btnIngresar.remove();
    
    document.body.classList.add('fade-bg');
    setTimeout(() => toro.classList.add('visible'), 500);
    setTimeout(() => loginBox.classList.add('visible'), 1800);
  };

  // 2. SHAKE + VALIDACIÓN + ROJO 
  formLogin.onsubmit = async (e) => {
    e.preventDefault();
    
    const usuario = inputs[0].value.trim();
    const pass = inputs[1].value.trim();
    
   if(usuario && pass) {

  try {
    const resp = await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        username: usuario,
        password: pass
      })
    });

    const data = await resp.json();

if (data.success) {
  if (data.rol == 6) {
    window.location.href = '/ProyectoAgroHelperLusitania/pantallaPrincipal/indexAdmin.php';
  } else {
    window.location.href = '/ProyectoAgroHelperLusitania/pantallaPrincipal/index.php';
  }
} else {
      mostrarError(data.message);
      console.log("el error es:",  data);
      
    }

  } catch(error){
    console.error("Error en login:", error);
  }

}

  
  // SHAKE
  loginBox.classList.add('login-error');
  setTimeout(() => loginBox.classList.remove('login-error'), 500);
  
  inputs[0].focus();
}

function mostrarError(msg){
  loginBox.classList.add('login-error');

  inputs.forEach(input => {
    input.classList.add('inputError');
    input.value = '';
  });

  setTimeout(() => {
    loginBox.classList.remove('login-error');
  }, 500);

  console.log(msg);
}

  });

