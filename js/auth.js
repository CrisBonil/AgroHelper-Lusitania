document.addEventListener("DOMContentLoaded", () => {

  const btnLogout = document.getElementById("btnLogout");

  if (btnLogout) {
    btnLogout.addEventListener("click", async () => {

      await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/logout.php');

      window.location.href = '/ProyectoAgroHelperLusitania/index.php';
    });
  }

});