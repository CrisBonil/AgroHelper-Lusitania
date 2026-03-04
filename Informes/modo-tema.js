document.addEventListener("DOMContentLoaded", () => {
  const body = document.body;
  const btn = document.getElementById("btnToggleModo");
  const salir = document.getElementById("btnLogout");

  if (!btn) return;

  // Texto inicial del botón, según el modo actual
  if (body.classList.contains("modo-oscuro")) {
    btn.textContent = "Modo claro";
  } else if (body.classList.contains("modo-claro")) {
    btn.textContent = "Modo oscuro";
  }

  // cerrar sesion
  salir.addEventListener("click", () => {
    window.location.href = '../index.html';
  })
  


  btn.addEventListener("click", () => {
    if (body.classList.contains("modo-oscuro")) {
      body.classList.remove("modo-oscuro");
      body.classList.add("modo-claro");
      btn.textContent = "Modo oscuro";
    } else {
      body.classList.remove("modo-claro");
      body.classList.add("modo-oscuro");
      btn.textContent = "Modo claro";
    }
    console.log(body.classList);
  });
});
