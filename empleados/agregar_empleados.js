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

const form = document.querySelector("form");
const campos = document.querySelectorAll(".campoPersona");

// =============================
// VALIDACION SUBMIT
// =============================
if (form) {
    form.addEventListener("submit", (e) => {

        let valido = true;

        campos.forEach(campo => {

            limpiarError(campo);

            // excluir file
            if (campo.type === "file") return;

            // validar vacíos
            if (!campo.value || !campo.value.trim()) {
                marcarError(campo, "Este campo es obligatorio");
                valido = false;
            }
        });

        if (!valido) {
            e.preventDefault();
            showMessage("Completa los campos obligatorios", "warning");
        }
    });
}

// =============================
// LIMPIAR ERROR AL ESCRIBIR
// =============================
campos.forEach(campo => {
    campo.addEventListener("input", () => {
        if (campo.value.trim()) {
            limpiarError(campo);
        }
    });
});



});

function marcarError(input, mensaje) {
    input.classList.add("inputError");

    // guardar placeholder original
    if (!input.dataset.placeholderOriginal) {
        input.dataset.placeholderOriginal = input.placeholder;
    }

    input.value = "";
    input.placeholder = mensaje;
}
function limpiarError(input) {
    input.classList.remove("inputError");

    if (input.dataset.placeholderOriginal !== undefined) {
        input.placeholder = input.dataset.placeholderOriginal;
    }
}