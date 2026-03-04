// Esperar a que el DOM cargue
document.addEventListener("DOMContentLoaded", () => {

    // Secciones
    const seccionAgregar = document.getElementById("seccionAgregar");
    const seccionMostrar = document.getElementById("seccionMostrar");
    const seccionModificar = document.getElementById("seccionModificar")
    // Botones
    const tabAgregar = document.getElementById("tabAgregar");
    const tabMostrar = document.getElementById("tabMostrar");
    const tabModificar = document.getElementById("btnModificarPersona");
    const btnGuardar = document.getElementById("btnGuardarPersona");
    const btnBuscar = document.getElementById("btnBuscarPersona");
    const accionModificar = document.getElementById("accionModificarPersona");
    const eliminarPersona = document.getElementById("EliminarPersona");
    const selectCriterio = document.getElementById("criterioBusqueda");
    const inputValorBusqueda = document.getElementById("valorBusqueda");
    const inputFoto = document.getElementById("fotoPersona");
    

    // Inputs del formulario
    const inputs = document.querySelectorAll(".campoPersona");

    // Contenedor principal de personas
    let personas = [];
    let estadoFormulario = "agregar";
    let personaEnEdicion = null;
    let criterioBusqueda = null;   // "nombre", "identificacion", etc.
    let valorBusqueda = "";


    // Mostrar solo una sección
  function mostrarSolo(seccion) {
    // Ocultar todas las secciones
    seccionAgregar.style.display = "none";
    seccionMostrar.style.display = "none";
    seccionModificar.style.display = "none";

    // Limpiar resultados de cualquier sección
    document.getElementById("resultadoMostrar").innerHTML = "";
    document.getElementById("resultadoMostrar2").innerHTML = "";

    // Mostrar la sección solicitada
    if (seccion === "agregar") seccionAgregar.style.display = "block";

    if (seccion === "mostrar") {
        seccionMostrar.style.display = "block";
        // Aquí puedes limpiar input de búsqueda si quieres
        document.getElementById("valorBusquedaMostrar").value = "";
    }

    if (seccion === "modificar") {
        seccionModificar.style.display = "block";
        // ¡Aquí limpiamos TODO el formulario!
        inputs.forEach(input => input.value = ""); // borra todo
        personaEnEdicion = null; // resetea la persona en edición
        estadoFormulario = "agregar"; // resetea el estado
        // opcional: limpiar input de búsqueda también si quieres
        document.getElementById("valorBusquedaModificar").value = "";
    }
}


    // Ocultar todo al inicio
    mostrarSolo("nada");

    // Navegación
    tabAgregar.addEventListener("click", () => {
        estadoFormulario = "agregar";
        mostrarSolo("agregar")
        eliminarPersona.style.display = "none";
    });
    tabMostrar.addEventListener("click", () => mostrarSolo("mostrar"));
    tabModificar.addEventListener("click", () => {
    estadoFormulario = "modificar";
    mostrarSolo("modificar");
    eliminarPersona.style.display = "block";
    tabModificar.style.display = "block";
});

    // Validación
    function validarInputs() {
        let ok = true;

        inputs.forEach(input => {
            if (input.value.trim() === "") {
                input.classList.add("inputError");
                input.placeholder = "Este Campo es Obligatorio";
                ok = false;
            } else {
                input.classList.remove("inputError");
            }
        });

        return ok;
    }

    // Limpiar inputs
    function limpiarInputs() {
        inputs.forEach(i => {
            i.value = "";
            i.classList.remove("inputError");
            inputFoto.value = "";
        });
    }

    function buscarPersonas(criterio, valor) {
    return personas.filter(p => 
        String(p[criterio]).toLowerCase().includes(
            String(valor).toLowerCase()
        )
    );
}

function ejecutarBusqueda(modo) {

    let criterio, valor;

    if (modo === "modificar") {
        criterio = document.getElementById("criterioBusquedaModificar").value;
        valor = document.getElementById("valorBusquedaModificar").value;
    } else {
        criterio = document.getElementById("criterioBusquedaMostrar").value;
        valor = document.getElementById("valorBusquedaMostrar").value;
    }

    const resultados = buscarPersonas(criterio, valor);

    mostrarListaResultados(resultados, modo);

    console.log("Modo:", modo);
    console.log("Resultados:", resultados);
}


function mostrarListaResultados(resultados, modo) {
    let contenedor;

    // Elegir contenedor según el modo
    if (modo === "mostrar") {
        contenedor = document.getElementById("resultadoMostrar2");
    } else {
        contenedor = document.getElementById("resultadoMostrar"); // para modificar o eliminar
    }

    // Limpiar antes
    contenedor.innerHTML = "";

    // Si no hay resultados, mostrar mensaje
    if (resultados.length === 0) {
        contenedor.innerHTML = "<p style='color:red'>No se encontraron resultados</p>";
        return; // salir de la función
    }

    const ul = document.createElement("ul");

    resultados.forEach(persona => {
        const li = document.createElement("li");
        li.textContent = `${persona.nombre} ${persona.apellidos}`;
        li.style.cursor = "pointer";

        li.addEventListener("click", () => {
            if (modo === "mostrar") {
                mostrarPerfil(persona);
            } else if (modo === "modificar") {
                cargarFormulario(persona);
            } else if (modo === "eliminar") {
                personaEnEdicion = personas.indexOf(persona); // guardamos índice
                mostrarPerfil(persona); // ver datos antes de eliminar
                eliminarPersona.style.display = "inline-block"; // habilitar botón
            }
        });

        ul.appendChild(li);
    });

    contenedor.appendChild(ul);
}


function mostrarPerfil(p) {

    const contenedor = document.getElementById("resultadoMostrar2");

    // Si no existe la estructura, la creamos
    if (!contenedor.querySelector(".datos-empleado")) {
        contenedor.innerHTML = `
            <div class="datos-empleado"></div>
            <div class="foto-empleado">
                <img id="fotoPreview" alt="Foto del empleado">
            </div>
        `;
    }

    // Cargar datos
    contenedor.querySelector(".datos-empleado").innerHTML = `
        <div class="perfil">
            <h3>${p.nombre} ${p.apellidos}</h3>
            <p><strong>Número de ingreso:</strong> ${p.numeroIngreso}</p>
            <p><strong>Identificación:</strong> ${p.identificacion}</p>
            <p><strong>Fecha nacimiento:</strong> ${p.fechaNacimiento}</p>
            <p><strong>Correo:</strong> ${p.correo}</p>
            <p><strong>Ciudad:</strong> ${p.ciudadOrigen}</p>
            <p><strong>Salario:</strong> ${p.salario}</p>
            <p><strong>Hijos:</strong> ${p.hijos}</p>
        </div>
    `;    

    // Foto
    const img = contenedor.querySelector("#fotoPreview");

    if (p.foto) {
        img.src = p.foto;
        img.style.display = "block";
    } else {
        img.style.display = "none";
    }

}
function cargarFormulario(persona) {
    // 1. Obtener el índice real
    personaEnEdicion = personas.indexOf(persona);

    // 2. Cambiar el estado
    estadoFormulario = "modificar";

    // 3. Mostrar el formulario de agregar/modificar
    mostrarSolo("agregar");

    // 4. Cargar los datos en los inputs
    document.getElementById("NIngreso").value = persona.numeroIngreso;
    document.getElementById("nombres").value = persona.nombre;
    document.getElementById("apellidos").value = persona.apellidos;
    document.getElementById("identificacion").value = persona.identificacion;
    document.getElementById("fechaNacimiento").value = persona.fechaNacimiento;
    document.getElementById("correo").value = persona.correo;
    document.getElementById("ciudadOrigen").value = persona.ciudadOrigen;
    document.getElementById("salario").value = persona.salario;
    document.getElementById("hijos").value = persona.hijos;

    // 5. Input file de la foto se mantiene limpio para poder agregar una nueva foto
    const inputFoto = document.getElementById("fotopersona");
    if (inputFoto) {
        inputFoto.value = "";
    }

    // 6. Mostrar solo un texto indicando si la persona tiene foto o no
    const estadoFoto = document.getElementById("estadoFoto");
if (persona.foto) {
    estadoFoto.textContent = "Este empleado ya tiene foto";
} else {
    estadoFoto.textContent = "Este empleado No tiene foto";
}
}




    // Guardar persona
    btnGuardar.addEventListener("click", () => {

        if (!validarInputs()) {
            return; // No continuar si hay errores
        }

       let fotoURL = null;
const inputFoto = document.getElementById("fotoPersona");

if (inputFoto.files.length > 0) {
    fotoURL = URL.createObjectURL(inputFoto.files[0]);
} else if (estadoFormulario === "modificar") {
    fotoURL = personas[personaEnEdicion].foto;
}


        // Crear objeto persona
        let nuevaPersona = {
            numeroIngreso: document.getElementById("NIngreso").value,
            nombre: document.getElementById("nombres").value,
            apellidos: document.getElementById("apellidos").value,
            identificacion: document.getElementById("identificacion").value,
            fechaNacimiento: document.getElementById("fechaNacimiento").value,
            correo: document.getElementById("correo").value,
            ciudadOrigen: document.getElementById("ciudadOrigen").value,
            salario: document.getElementById("salario").value,
            hijos: document.getElementById("hijos").value,
            foto: fotoURL
        };

        // Agregar al vector
        if (estadoFormulario === "agregar") {
        personas.push(nuevaPersona);
        } else if (estadoFormulario === "modificar") {
        personas[personaEnEdicion] = nuevaPersona;
        estadoFormulario = "agregar";
        personaEnEdicion = null;
        }


        console.log("Personas registradas:", personas);

        limpiarInputs();
        alert("Persona Ingresada Con exito");
    })

    // Buscar persona 
    btnBuscar.addEventListener("click", () => {
         ejecutarBusqueda("mostrar");
    });

    accionModificar.addEventListener("click", () => {
    ejecutarBusqueda("modificar");
    });


eliminarPersona.addEventListener("click", () => {
    if (personaEnEdicion !== null) {
        const confirmar = confirm(`¿Seguro deseas eliminar a ${personas[personaEnEdicion].nombre} ${personas[personaEnEdicion].apellidos}?`);
        if (confirmar) {
            personas.splice(personaEnEdicion, 1);
            personaEnEdicion = null;
            eliminarPersona.style.display = "none";
            limpiarInputs();
            // refrescar lista de resultados
            const criterio = document.getElementById("criterioBusquedaModificar").value;
            const valor = document.getElementById("valorBusquedaModificar").value;
            const resultados = buscarPersonas(criterio, valor);
            mostrarListaResultados(resultados, "eliminar");
            alert("Empleado eliminado correctamente");
        }
    }
});



    
       
});
