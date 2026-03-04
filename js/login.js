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
  formLogin.onsubmit = (e) => {
    e.preventDefault();
    
    const usuario = inputs[0].value.trim();
    const pass = inputs[1].value.trim();
    
    if(usuario && pass) {
      // ✅ OK
      console.log('✅ Login OK');
      setTimeout(() => {
        window.location.href = 'pantallaPrincipal/index.html';
      }, 800);
    } else {
  // ❌ ROJO + PLACEHOLDER + SHAKE
  inputs.forEach(input => {
    if(input.value.trim() === "") {
      input.value = ''; // ← LIMPIA valor
      input.classList.add('inputError');
      input.placeholder = 'Este Campo es Obligatorio'; // ← AHORA SÍ cambia
    } else {
      input.classList.remove('inputError');
    }
  });
  
  // SHAKE
  loginBox.classList.add('login-error');
  setTimeout(() => loginBox.classList.remove('login-error'), 500);
  
  inputs[0].focus();
}

  };
});

