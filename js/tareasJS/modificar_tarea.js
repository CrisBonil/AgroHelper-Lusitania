document.addEventListener("DOMContentLoaded", () => {

const datosTarea = document.getElementById("datos_tarea");
const fotoTarea = document.getElementById("fotoTarea");
const btnBuscar = document.getElementById("btnBuscarTarea");
const inputBusqueda = document.getElementById("valorBusquedaMostrar");
const formEditar = document.getElementById("formEditar");
const btnModificar = document.getElementById("btnModificar");
const btnGuardar = document.getElementById("btnGuardar");

formEditar.style.display = "none";

let tareaSeleccionada = null;
let datosActuales = [];
let idBusquedaActual = 0;
let timeoutBusqueda;



// =============================
// FUNCION BUSCAR TAREA
// =============================
function buscarTarea(){

    const idBusqueda = ++idBusquedaActual;

    datosTarea.innerHTML = "";
    fotoTarea.innerHTML = "";
    fotoTarea.style.display = "none";

const criterio = document.getElementById("criterioBusquedaMostrar").value;
const valor = document.getElementById("valorBusquedaMostrar").value;

if(valor.trim() === ""){
datosTarea.innerHTML = "Ingrese un valor para buscar.";
return;
}

fetch(`../backend/tareasBack/modificar_tareas.php?criterio=${criterio}&valor=${valor}`)
.then(respuesta => respuesta.json())
.then(datos => {
console.log(datos);

datosActuales = datos;

    if(idBusqueda !== idBusquedaActual) return;

datosTarea.innerHTML = "";

if(!Array.isArray(datos)){
    showMessage("Error en la respuesta del servidor", "error");
    return;
}

if(datos.length === 0){
datosTarea.innerHTML = "No se encontró ninguna Tarea.";
return;
}
const busqueda = valor.toLowerCase();
// crear lista de resultados
datos.forEach(emp => {

const foto = emp.imagen ? emp.imagen : "uploads/peticionTareas/tareaSinImagenes.png";

let nombreCompleto = emp.nombre;

let nombreResaltado = nombreCompleto.replace(
new RegExp(`(${valor})`, "gi"),
"<mark>$1</mark>"
);

datosTarea.innerHTML += `
<div class="resultado-nombre" data-id="${emp.id_Tarea}" style="display:flex;align-items:center;gap:10px;cursor:pointer;">



<span>
ID: ${emp.id_Tarea} - ${nombreResaltado}
</span>

</div>
`;

});



activarClicks();

})
.catch(error=>{
    console.error("Error en búsqueda:", error);
    showMessage("No se pudo realizar la búsqueda", "error");
});

}


// =============================
// ACTIVAR CLIC EN RESULTADOS
// =============================
function activarClicks(){

document.querySelectorAll(".resultado-nombre").forEach(nombre => {

nombre.addEventListener("click", () => {

datosTarea.innerHTML = "";

const id = nombre.dataset.id;
tareaSeleccionada = id;

formEditar.style.display = "block";

const tarea = datosActuales.find(e => e.id_Tarea == id);

document.getElementById("idTareaMostrada").textContent =
"Tarea ID: " + tarea.id_Tarea;

document.getElementById("tipoTarea").value = tarea.id_tipo;
document.getElementById("nombre").value = tarea.nombre;
document.getElementById("descripcion").value = tarea.Descripcion;
document.getElementById("fechaLimite").value = tarea.Fecha_Limite;
document.getElementById("prioridad").value = tarea.Prioridad;

const rutaBase = "/ProyectoAgroHelperLusitania/";

console.log("Imagen que llega:", tarea.imagen);

let foto = "uploads/peticionTareas/tareaSinImagenes.png";

if(
    tarea.imagen &&
    typeof tarea.imagen === "string" &&
    tarea.imagen.trim() !== "" &&
    tarea.imagen !== "null"
){

    // 🔥 Compatibilidad con imágenes viejas y nuevas
    if(tarea.imagen.includes("uploads/")){
        foto = tarea.imagen;
    } else {
        foto = "uploads/peticionTareas/" + tarea.imagen;
    }
}

fotoTarea.innerHTML = `
    <img 
        src="${rutaBase + foto}" 
        width="250"
        onerror="this.src='${rutaBase}uploads/peticionTareas/tareaSinImagenes.png'"
    >
`;

fotoTarea.style.display = "block";
});

});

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
// BOTON BUSCAR
// =============================
btnBuscar.addEventListener("click", (e) => {

e.preventDefault();

// limpiar estado anterior
datosTarea.innerHTML = "";
formEditar.style.display = "none";
fotoTarea.innerHTML = "";
fotoTarea.style.display = "none";
tareaSeleccionada = null;

buscarTarea();

});


// =============================
// BUSQUEDA AUTOMATICA
// =============================


inputBusqueda.addEventListener("input", () => {

clearTimeout(timeoutBusqueda);

timeoutBusqueda = setTimeout(() => {

    if(inputBusqueda.value.length >= 2){

        // 🔥 LIMPIEZA COMPLETA (AQUÍ ESTÁ LA CLAVE)
        datosTarea.innerHTML = "";
        formEditar.style.display = "none";
        fotoTarea.innerHTML = "";
        fotoTarea.style.display = "none";
        tareaSeleccionada = null;

        buscarTarea();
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


function validarTarea() {

    let valido = true;

    const campos = document.querySelectorAll(".campoPersona");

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

// =============================
// BOTON GUARDAR
// =============================
btnGuardar.addEventListener("click", (e) => {

if (!validarTarea()) {
    showMessage("Completa los campos obligatorios", "warning");
    return;
}

    const formData = new FormData();

    formData.append("id_Tarea", tareaSeleccionada);
    formData.append("id_tipo", document.getElementById("tipoTarea").value);
    formData.append("nombre", document.getElementById("nombre").value);
    formData.append("Descripcion", document.getElementById("descripcion").value);
    formData.append("Fecha_Limite", document.getElementById("fechaLimite").value);
    formData.append("Prioridad", document.getElementById("prioridad").value);

    const foto = document.getElementById("inputFoto").files[0];

    if (foto) {
        formData.append("imagen", foto);
    }

    fetch("../backend/tareasBack/modificar_tareas.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        console.log(data);
            
    if (data.success) {
        showMessage(data.mensaje, "success");
    } else {
        showMessage(data.mensaje, "error");
    }
    })
    .catch(error => {
        console.error("Error en fetch:", error);
        showMessage("No se pudo guardar la tarea", "error");
    });
});


});