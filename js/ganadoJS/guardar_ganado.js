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
        window.location.href = "agregar_ganado.php";
       
        
    });
    }

    if (tabModificar) {
        tabModificar.addEventListener("click", () => {
            window.location.href = "modificar_ganado.php";
        })
    }

    if (tabMostrar) {
        tabMostrar.addEventListener("click", () => {
            window.location.href = "mostrar_ganado.php";
        })
    }

        if (tabEliminar) {
        tabEliminar.addEventListener("click", () => {
            window.location.href = "eliminar_ganado.php";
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