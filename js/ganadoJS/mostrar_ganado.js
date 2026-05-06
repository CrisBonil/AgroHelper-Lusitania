document.addEventListener("DOMContentLoaded", () => {

    const datosAnimal = document.getElementById("datos_animal");
    const btnBuscar = document.getElementById("btnBuscarAnimal");
    const inputBusqueda = document.getElementById("valorBusquedaMostrar");

    let datosActuales = [];



    // =============================
    // FUNCION BUSCAR EMPLEADO
    // =============================
    function buscarAnimal() {

        const criterio = document.getElementById("criterioBusquedaMostrar").value;
        const valor = document.getElementById("valorBusquedaMostrar").value;

        if (valor.trim() === "") {
            datosAnimal.innerHTML = "Ingrese un valor para buscar.";
            return;
        }

        fetch(`../backend/ganadoBack/mostrar_ganados.php?criterio=${criterio}&valor=${valor}`)
            .then(respuesta => respuesta.json())
            .then(datos => {
               
                datosActuales = datos;

                datosAnimal.innerHTML = "";

                if (!Array.isArray(datos)) {
                    datosAnimal.innerHTML = "Error en la respuesta del servidor";
                    return;
                }

                if (datos.length === 0) {
                    datosAnimal.innerHTML = "No se encontró ningún empleado.";
                    return;
                }

                datos.forEach(anim => {

                    let nombreCompleto = anim.nombre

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


        document.getElementById("btnLogout").addEventListener("click", async () => {

    await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/logout.php');

    window.location.href = '/ProyectoAgroHelperLusitania/index.php';
    });
});