// Esperar a que el DOM cargue
document.addEventListener("DOMContentLoaded", () => {

 
    // Botones
    const tabAgregar = document.getElementById("tabAgregar");
    const tabModificar = document.getElementById("tabModificar");
    const tabMostrar = document.getElementById("tabMostrar");
    const tabEliminar = document.getElementById("tabEliminar");
    const mensaje = document.getElementById("mensajeSistema");
        // Agregar evento click a cada botón
       
    if (tabAgregar) { 
        tabAgregar.addEventListener("click", () => {
        window.location.href = "agregar_empleados.php";
    });
    }

    if (tabModificar) {
        tabModificar.addEventListener("click", () => {
            window.location.href = "modificar_empleados.php";
        })
    }

    if (tabMostrar) {
        tabMostrar.addEventListener("click", () => {
            window.location.href = "mostrar_empleados.php";
        })
    }

        if (tabEliminar) {
        tabEliminar.addEventListener("click", () => {
            window.location.href = "eliminar_empleados.php";
        })
    }


    if(mensaje){
        setTimeout(()=>{
            mensaje.style.display = "none";
        }, 3000);
    }


    document.getElementById("btnLogout").addEventListener("click", async () => {

    await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/logout.php');

    window.location.href = '/ProyectoAgroHelperLusitania/index.php';
    });

});