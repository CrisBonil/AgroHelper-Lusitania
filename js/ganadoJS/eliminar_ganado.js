document.addEventListener("DOMContentLoaded", () => {

    const datosAnimal = document.getElementById("datos_animal");
    const btnBuscar = document.getElementById("btnBuscarAnimal");
    const inputBusqueda = document.getElementById("valorBusquedaMostrar");
    const btnEliminarAnimal = document.getElementById("btnEliminar");
    const btnReactivarAnimal = document.getElementById("btnActivar");

    let datosActuales = [];
    let idSeleccionado = null;




    // =============================
    // FUNCION BUSCAR  ANIMAL   
    // =============================
    function buscarAnimal() {
        btnEliminarAnimal.style.display = "none";
        btnReactivarAnimal.style.display = "none";
        idSeleccionado = null;

        const criterio = document.getElementById("criterioBusquedaMostrar").value;
        const valor = document.getElementById("valorBusquedaMostrar").value;
        const estado = document.getElementById("estado").value;


        if (valor.trim() === "") {
            datosAnimal.innerHTML = "Ingrese un valor para buscar.";
            return;
        }

        fetch(`../backend/ganadoBack/eliminar_ganados.php?criterio=${criterio}&valor=${valor}&estado=${estado}`)
            .then(respuesta => respuesta.json())
            .then(datos => {
                console.log("respuesta cruda: ", datos);
                
                datosActuales = datos;

                datosAnimal.innerHTML = "";

                if (!Array.isArray(datos)) {
                    datosAnimal.innerHTML = "Error en la respuesta del servidor";
                    return;
                }

                if (datos.length === 0) {
                    datosAnimal.innerHTML = "No se encontró ningún Animal.";
                    btnEliminarAnimal.style.display = "none";
                    btnReactivarAnimal.style.display = "none";
                    idSeleccionado = null;

                    return;
                }

                datos.forEach(anim => {

                    let nombreCompleto = anim.nombre;

                    let nombreResaltado = nombreCompleto.replace(
                        new RegExp(`(${valor})`, "gi"),
                        "<mark>$1</mark>"
                    );

                    datosAnimal.innerHTML += `
<div class="resultado-nombre" data-id="${anim.id_animal}" 
style="display:flex;align-items:center;gap:10px;cursor:pointer;">

<span>
ID: ${anim.id_animal} - ${nombreResaltado}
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

                const animal = datosActuales.find(e => e.id_animal == id);

                idSeleccionado = animal.id_animal;

                datosAnimal.innerHTML = `
            <p><strong>Nombre:</strong> ${animal.nombre}</p>
            <p><strong>Identificación:</strong> ${animal.numero_identificacion}</p>
            <p><strong>sexo:</strong> ${animal.sexo}</p>
            <p><strong>raza:</strong> ${animal.nombre_raza}</p>
            <p><strong>Peso Actual:</strong> ${animal.peso_actual}</p>
            <p><strong>Activo:</strong> ${animal.activo}</p>
            <p><strong>Estado animal:</strong> ${animal.estado_animal}</p>
            <p><strong>Fecha de nacimiento:</strong> ${animal.Fecha_nacimiento}</p>
            <p><strong>Fecha de ingreso:</strong> ${animal.fecha_Ingreso}</p>
            <p><strong>Origen:</strong> ${animal.Origen}</p>
            `;


             if(animal.activo == "Si"){       
                btnEliminarAnimal.style.display = "block";
             }  else {
                btnReactivarAnimal.style.display ="block";
                btnEliminarAnimal.style.display = "none";
             }    
            });

        });

    }


    // =============================
    // BOTON BUSCAR
    // =============================
    btnBuscar.addEventListener("click", (e) => {

        e.preventDefault();
        buscarAnimal();

    });


    // =============================
    // BUSQUEDA AUTOMATICA
    // =============================
    inputBusqueda.addEventListener("input", () => {

        if (inputBusqueda.value.length >= 2) {
            buscarAnimal();
        }

    });

    btnEliminarAnimal.addEventListener("click", () => {
        console.log("CLICK detectado");
        if (!idSeleccionado) {
            alert("Selecciona un animal primero");
            return;
            
        }
        console.log("ANTES DEL CONFIRM");
         if (!confirm("¿Seguro que deseas desactivar este animal?")) {
            return;
        }

        
        const formData = new FormData();
        formData.append("id_animal", String(idSeleccionado));
        formData.append("accion", "desactivar");

        console.log("ID que voy a enviar:", idSeleccionado);
for (let pair of formData.entries()) {
    console.log(pair[0] + ": " + pair[1]);
}
        fetch("../backend/ganadoBack/eliminar_ganados.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                console.log("respuesta cruda:",data);
                 if (data.success) { 
                    alert(data.mensaje);
                     buscarAnimal(); 
                    } else { 
                        alert("Error: " + data.mensaje); 
                    }
                })
            .catch(error => {
                console.error("Error en fetch:", error);
            });

    });
btnReactivarAnimal.addEventListener("click", () => { 

    if (!idSeleccionado) {
        alert("Selecciona un animal primero");
        return;
    }

    if (!confirm("¿Seguro que deseas REACTIVAR este animal?")) {
        return;
    }

    const formData = new FormData();
    formData.append("id_animal", String(idSeleccionado));
    formData.append("accion", "reactivar");

    console.log("ID que voy a enviar:", idSeleccionado);

    fetch("../backend/ganadoBack/eliminar_ganados.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log(data);
        if (data.success) {
            alert(data.mensaje);
            buscarAnimal();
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