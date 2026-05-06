document.addEventListener("DOMContentLoaded", () => {

    // 🔐 LOGOUT GLOBAL
    const btnLogout = document.getElementById("btnLogout");

    if(btnLogout){
        btnLogout.addEventListener("click", async () => {
            await fetch('/ProyectoAgroHelperLusitania/backend/login/logout.php');
            window.location.href = '/ProyectoAgroHelperLusitania/index.php';
        });
    }

});