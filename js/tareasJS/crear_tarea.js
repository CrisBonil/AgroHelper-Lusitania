// Esperar a que el DOM cargue
document.addEventListener("DOMContentLoaded", () => {

 
    // Botones
    const tabAgregar = document.getElementById("tabAgregar");
    const tabModificar = document.getElementById("tabModificar");
    const tabMostrar = document.getElementById("tabMostrar");
    const tabEliminar = document.getElementById("tabEliminar");
    const mensaje = document.getElementById("mensajeSistema");
    const inputFoto = document.getElementById("fotoTarea");
    const estadoFoto = document.getElementById("estadoFoto");

    const form = document.querySelector("form");

if (form) {
    form.addEventListener("submit", (e) => {

        let valido = true;

        const campos = document.querySelectorAll(".campoPersona");

        campos.forEach(campo => {

            limpiarError(campo);

            // 🔴 EXCLUIR FILE INPUT DE VALIDACIÓN OBLIGATORIA
            if (campo.type === "file") return;

            // 🔴 EXCLUIR SELECT SIN VALOR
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


if (mensaje) {
    showMessage(mensaje.textContent, "success");
    mensaje.remove();
}

if(inputFoto && estadoFoto){
    inputFoto.addEventListener("change", () => {

        if (inputFoto.files.length > 0) {
            estadoFoto.textContent = "Foto cargada ✔️";
            showMessage("Imagen cargada correctamente", "success");
        } else {
            estadoFoto.textContent = "";
        }

    });
}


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