document.addEventListener("DOMContentLoaded", () => {

    const datosTarea = document.getElementById("datos_tarea");
    const btnBuscar = document.getElementById("btnBuscarTarea");
    const inputBusqueda = document.getElementById("valorBusquedaMostrar");
    const btnEliminarTarea = document.getElementById("btnEliminar");
    const btnReactivarTarea = document.getElementById("btnActivar");

    let datosActuales = [];
    let idSeleccionado = null;




    // =============================
    // FUNCION BUSCAR  ANIMAL   
    // =============================
    function buscarTarea() {
        btnEliminarTarea.style.display = "none";
        btnReactivarTarea.style.display = "none";
        idSeleccionado = null;

        const criterio = document.getElementById("criterioBusquedaMostrar").value;
        const valor = document.getElementById("valorBusquedaMostrar").value;
        const estado = document.getElementById("estado").value;


        if (valor.trim() === "") {
            datosTarea.innerHTML = "Ingrese un valor para buscar.";
            return;
        }

        fetch(`../backend/tareasBack/eliminar_tareas.php?criterio=${criterio}&valor=${valor}&estado=${estado}`)
            .then(respuesta => respuesta.json())
            .then(datos => {
    console.log("respuesta cruda: ", datos);

    datosTarea.innerHTML = "";

    // 🔴 VALIDAR RESPUESTA
    if (!datos.success) {
        datosTarea.innerHTML = "Error: " + datos.mensaje;
        return;
    }

    const tareas = datos.data;
    datosActuales = tareas;

    // 🔴 VALIDAR ARRAY
    if (!Array.isArray(tareas)) {
        datosTarea.innerHTML = "Error en formato de datos";
        return;
    }

    if (tareas.length === 0) {
        datosTarea.innerHTML = "No se encontró ninguna tarea.";
        btnEliminarTarea.style.display = "none";
        btnReactivarTarea.style.display = "none";
        idSeleccionado = null;
        return;
    }

                tareas.forEach(tar => {

                    let nombreCompleto = tar.nombre;

                    let nombreResaltado = nombreCompleto.replace(
                        new RegExp(`(${valor})`, "gi"),
                        "<mark>$1</mark>"
                    );

                datosTarea.innerHTML += `
                <div class="resultado-nombre" data-id="${tar.id_Tarea}" 
                style="display:flex;align-items:center;gap:10px;cursor:pointer;">

                <span>
                ID: ${tar.id_Tarea} - ${nombreResaltado}
                </span>

                </div>
                `;

                });

                activarClicks();

            });

    }


    // =============================
    // ACTIVAR CLICK EN RESULTADOS
    // =============================
    function activarClicks() {

        document.querySelectorAll(".resultado-nombre").forEach(nombre => {

            nombre.addEventListener("click", () => {

                const id = nombre.dataset.id;

                const tarea = datosActuales.find(e => e.id_Tarea == id);

                idSeleccionado = tarea.id_Tarea;

               const imagenDefault = "../uploads/peticionTareas/tareaSinImagenes.png";

                    let rutaImagen = (tarea.imagen && tarea.imagen.trim() !== "")
                    ? `../${tarea.imagen}`
                    : imagenDefault;


                    

                datosTarea.innerHTML = `
                <p><strong>Tipo de Tarea:</strong> ${tarea.nombre_tipo}</p>
                <p><strong>Nombre:</strong> ${tarea.nombre}</p>
                <p><strong>Descripcion:</strong> ${tarea.Descripcion}</p>
                <p><strong>Estado:</strong> ${tarea.Estado}</p>
                <p><strong>Fecha de Creacion:</strong> ${tarea.Fecha_de_Creacion}</p>
                <p><strong>Fecha Limite:</strong> ${tarea.Fecha_Limite}</p>
                <p><strong>Prioridad:</strong> ${tarea.Prioridad}</p>

                <div style="margin-top:10px;">
                    <strong>Foto explicativa:</strong><br>
                    <img src="${rutaImagen}" 
                   onerror="this.src='${imagenDefault}'"
                    style="max-width:600px; border-radius:8px; margin-top:5px;"">
                </div>
                `;

             if(tarea.Estado == "Pendiente"){       
                btnEliminarTarea.style.display = "block";
             }  else {
                btnReactivarTarea.style.display ="block";
                btnEliminarTarea.style.display = "none";
             }    
            });

        });

    }


    // =============================
    // BOTON BUSCAR
    // =============================
    btnBuscar.addEventListener("click", (e) => {

        e.preventDefault();
        buscarTarea();

    });


    // =============================
    // BUSQUEDA AUTOMATICA
    // =============================
    inputBusqueda.addEventListener("input", () => {

        if (inputBusqueda.value.length >= 2) {
            buscarTarea();
        }

    });

    btnEliminarTarea.addEventListener("click", () => {
        console.log("CLICK detectado");
        if (!idSeleccionado) {
            alert("Selecciona una Tarea primero");
            return;
            
        }
        console.log("ANTES DEL CONFIRM");
         if (!confirm("¿Seguro que deseas desactivar esta Tarea?")) {
            return;
        }

        
        const formData = new FormData();
        formData.append("id_Tarea", String(idSeleccionado));
        formData.append("accion", "desactivar");

        console.log("ID que voy a enviar:", idSeleccionado);
for (let pair of formData.entries()) {
    console.log(pair[0] + ": " + pair[1]);
}
        fetch("../backend/tareasBack/eliminar_tareas.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                console.log("respuesta cruda:",data);
                 if (data.success) { 
                    alert(data.mensaje);
                     buscarTarea(); 
                    } else { 
                        alert("Error: " + data.mensaje); 
                    }
                })
            .catch(error => {
                console.error("Error en fetch:", error);
            });

    });
btnReactivarTarea.addEventListener("click", () => { 

    if (!idSeleccionado) {
        alert("Selecciona una tarea primero");
        return;
    }

    if (!confirm("¿Seguro que deseas REACTIVAR esta tarea?")) {
        return;
    }

    const formData = new FormData();
    formData.append("id_Tarea", String(idSeleccionado));
    formData.append("accion", "reactivar");

    console.log("ID que voy a enviar:", idSeleccionado);

    fetch("../backend/tareasBack/eliminar_tareas.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log(data);
        if (data.success) {
            alert(data.mensaje);
            buscarTarea();
        } else {
            alert("Error: " + data.mensaje);
        }
    })
    .catch(error => {
        console.error("Error en fetch:", error);
    });

});


    document.getElementById("btnLogout").addEventListener("click", async () => {

    await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/logout.php');

    window.location.href = '/ProyectoAgroHelperLusitania/index.php';
    });
});