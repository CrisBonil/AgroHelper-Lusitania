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


    function validarGanado() {

    let valido = true;

    const campos = document.querySelectorAll(".campoGanado");

    campos.forEach(campo => {

        limpiarError(campo);

        if (campo.type === "file") return;

        if (!campo.value || !campo.value.trim()) {
            marcarError(campo, "Este campo es obligatorio");
            valido = false;
        }
    });

    return valido;
}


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
                    showMessage("Error en la respuesta del servidor", "error");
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
                showMessage("No se pudo realizar la búsqueda", "error");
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
        showMessage("No hay animal seleccionado", "warning");
        return;
    }

    let valido = true;

    const campos = [
        "nombres",
        "Nidentificacion",
        "sexo",
        "raza",
        "peso_actual",
        "activo",
        "estado",
        "fechaNacimiento",
        "fechaIngreso",
        "Origen"
    ];

    campos.forEach(id => {

        const campo = document.getElementById(id);

        limpiarError(campo);

        if (!campo.value || !campo.value.trim()) {
            marcarError(campo, "Este campo es obligatorio");
            valido = false;
        }
    });

    if (!valido) {
        showMessage("Completa los campos obligatorios", "warning");
        return; // 🚫 bloquea fetch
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
    .then(res => res.text())
    .then(data => {

        console.log("RAW PHP RESPONSE:", data);

        try {
            const json = JSON.parse(data);

            if (json.success) {
                showMessage(json.mensaje, "success");
            } else {
                showMessage(json.mensaje, "error");
            }

        } catch (e) {
            console.error("Error parseando JSON:", e);
        }
    })
    .catch(error => {
        console.error("Error en fetch:", error);
        showMessage("No se pudo guardar la modificacion", "error");
    });
});

 

});