document.addEventListener("DOMContentLoaded", () => {

    const datosAnimal = document.getElementById("datos_animal");
    const btnBuscar = document.getElementById("btnBuscarAnimal");
    const inputBusqueda = document.getElementById("valorBusquedaMostrar");
    const formEditar = document.getElementById("formEditar");
    const btnModificar = document.getElementById("btnModificar");
    const btnGuardar = document.getElementById("btnGuardar");

    formEditar.style.display = "none";

    let animalSeleccionado = null;
    let datosActuales = [];
    let idBusquedaActual = 0;
    let timeoutBusqueda;

    // =============================
    // FUNCION BUSCAR ANIMAL
    // =============================
    function buscarAnimal() {

        const idBusqueda = ++idBusquedaActual;

            datosAnimal.innerHTML = "";

        const criterio = document.getElementById("criterioBusquedaMostrar").value;
        const valor = document.getElementById("valorBusquedaMostrar").value;

        if (valor.trim() === "") {
            datosAnimal.innerHTML = "Ingrese un valor para buscar.";
            return;
        }

        fetch(`../backend/ganadoBack/modificar_ganados.php?criterio=${criterio}&valor=${valor}`)
            .then(respuesta => respuesta.json())
            .then(datos => {

                datosActuales = datos;

                 if(idBusqueda !== idBusquedaActual) return;

                datosAnimal.innerHTML = "";

                if (!Array.isArray(datos)) {
                    datosAnimal.innerHTML = "Error en la respuesta del servidor";
                    return;
                }

                if (datos.length === 0) {
                    datosAnimal.innerHTML = "No se encontró ningún animal.";
                    return;
                }
                const busqueda = valor.toLowerCase();
                // crear lista de resultados
                datos.forEach(anim => {

                    let nombreCompleto = anim.nombre;

                    let nombreResaltado = nombreCompleto.replace(
                        new RegExp(`(${valor})`, "gi"),
                        "<mark>$1</mark>"
                    );

                    datosAnimal.innerHTML += `
<div class="resultado-nombre" data-id="${anim.id_animal}" style="display:flex;align-items:center;gap:10px;cursor:pointer;">


<span>
ID: ${anim.id_animal} - ${nombreResaltado}
</span>

</div>
`;

                });



                activarClicks();

            })
            .catch(error => {
                console.error("Error en búsqueda:", error);
            });

    }


    // =============================
    // ACTIVAR CLIC EN RESULTADOS
    // =============================
    function activarClicks() {

        document.querySelectorAll(".resultado-nombre").forEach(nombre => {

            nombre.addEventListener("click", () => {

                datosAnimal.innerHTML = "";

                const id = nombre.dataset.id;
                animalSeleccionado = id;

                formEditar.style.display = "block";

                const animal = datosActuales.find(e => e.id_animal == id);

                document.getElementById("idAnimalMostrado").textContent =
                    "Animal ID: " + animal.id_animal;

                document.getElementById("nombres").value = animal.nombre;
                document.getElementById("Nidentificacion").value = animal.numero_identificacion;
                document.getElementById("sexo").value = animal.sexo;
                document.getElementById("raza").value = animal.id_raza1;
                document.getElementById("peso_actual").value = animal.peso_actual;
                document.getElementById("activo").value = animal.activo;
                document.getElementById("estado").value = animal.estado_animal;
                document.getElementById("fechaNacimiento").value = animal.Fecha_nacimiento;
                document.getElementById("fechaIngreso").value = animal.fecha_Ingreso;
                document.getElementById("Origen").value = animal.Origen;


            });

        });

    }


    // =============================
    // BOTON BUSCAR
    // =============================
    btnBuscar.addEventListener("click", (e) => {

        e.preventDefault();

        // limpiar estado anterior
        datosAnimal.innerHTML = "";
        formEditar.style.display = "none";
        animalSeleccionado = null;

        buscarAnimal();

    });


    // =============================
    // BUSQUEDA AUTOMATICA
    // =============================
inputBusqueda.addEventListener("input", () => {

    clearTimeout(timeoutBusqueda);

    timeoutBusqueda = setTimeout(() => {

        if (inputBusqueda.value.length >= 2) {

            // 🔥 LIMPIEZA COMPLETA
            datosAnimal.innerHTML = "";
            formEditar.style.display = "none";
            animalSeleccionado = null;

            buscarAnimal();
        }

    }, 300);

});


    // =============================
    // BOTON MODIFICAR
    // =============================
    btnModificar.addEventListener("click", () => {

        document.querySelectorAll(".campoPersona").forEach(campo => {
            campo.disabled = false;
        });

        btnGuardar.style.display = "inline-block";

    });


    // =============================
    // BOTON GUARDAR
    // =============================
   btnGuardar.addEventListener("click", () => {

    if (!animalSeleccionado) {
        alert("No hay animal seleccionado");
        return;
    }

    const formData = new FormData();

    formData.append("id_animal", animalSeleccionado);
    formData.append("nombre", document.getElementById("nombres").value);
    formData.append("numero_identificacion", document.getElementById("Nidentificacion").value);
    formData.append("sexo", document.getElementById("sexo").value);
    formData.append("id_raza1", document.getElementById("raza").value);
    formData.append("peso_actual", document.getElementById("peso_actual").value);
    formData.append("activo", document.getElementById("activo").value);
    formData.append("estado_animal", document.getElementById("estado").value);
    formData.append("Fecha_nacimiento", document.getElementById("fechaNacimiento").value);
    formData.append("fecha_Ingreso", document.getElementById("fechaIngreso").value);
    formData.append("Origen", document.getElementById("Origen").value);

    fetch("../backend/ganadoBack/modificar_ganados.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text()) // primero texto crudo
    .then(data => {
        console.log("RAW PHP RESPONSE:", data); // ver qué está imprimiendo PHP
        try {
            const json = JSON.parse(data); // parsear JSON
            if (json.success) {
                alert(json.mensaje);
            } else {
                alert("Error: " + json.mensaje);
            }
        } catch (e) {
            console.error("Error parseando JSON:", e);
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