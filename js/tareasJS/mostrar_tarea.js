document.addEventListener("DOMContentLoaded", () => {

const datosTarea = document.getElementById("datos_tarea");
const fotoTarea = document.getElementById("foto_tarea");
const btnBuscar = document.getElementById("btnBuscarTarea");
const inputBusqueda = document.getElementById("valorBusquedaMostrar");

let datosActuales = [];

fotoTarea.style.display = "none";


// =============================
// FUNCION BUSCAR EMPLEADO
// =============================
function buscarTarea(){

const criterio = document.getElementById("criterioBusquedaMostrar").value;
const valor = document.getElementById("valorBusquedaMostrar").value;

if(valor.trim() === ""){
datosTarea.innerHTML = "Ingrese un valor para buscar.";
fotoTarea.style.display = "none";
return;
}

fetch(`../backend/tareasBack/mostrar_tareas.php?criterio=${criterio}&valor=${valor}`)
.then(respuesta => respuesta.json())
.then(datos => {

datosActuales = datos;

datosTarea.innerHTML = "";

if(!Array.isArray(datos)){
datosTarea.innerHTML = "Error en la respuesta del servidor";
return;
}

if(datos.length === 0){
datosTarea.innerHTML = "No se encontró ninguna Tarea.";
return;
}

datos.forEach(tar => {

const foto = tar.imagen ? tar.imagen : "uploads/peticionTareas/tareaSinImagenes.png";

let nombre = tar.nombre;

let nombreResaltado = nombre.replace(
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
function activarClicks(){

document.querySelectorAll(".resultado-nombre").forEach(nombre => {

nombre.addEventListener("click", () => {

const id = nombre.dataset.id;

const tarea = datosActuales.find(e => e.id_Tarea == id);

datosTarea.innerHTML = `
<p><strong>Tipo de Tarea:</strong> ${tarea.id_tipo}</p>
<p><strong>Nombre:</strong> ${tarea.nombre}</p>
<p><strong>Descripcion:</strong> ${tarea.Descripcion}</p>
<p><strong>Estado:</strong> ${tarea.Estado}</p>
<p><strong>Fecha de Creacion:</strong> ${tarea.Fecha_de_Creacion}</p>
<p><strong>Fecha Limite:</strong> ${tarea.Fecha_Limite}</p>
<p><strong>Prioridad:</strong> ${tarea.Prioridad}</p>
<p><strong>Foto explicativa:</strong> ${tarea.imagen}</p>
`;

const rutaBase = "/ProyectoAgroHelperLusitania/";

console.log("Imagen que llega:", tarea.imagen);

let foto = "uploads/peticionTareas/tareaSinImagenes.png";

if (
    tarea.imagen &&
    typeof tarea.imagen === "string" &&
    tarea.imagen.trim() !== "" &&
    tarea.imagen !== "null"
){
    foto = "uploads/peticionTareas/" + tarea.imagen;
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

if(inputBusqueda.value.length >= 2){
buscarTarea();
}

});


    document.getElementById("btnLogout").addEventListener("click", async () => {

    await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/logout.php');

    window.location.href = '/ProyectoAgroHelperLusitania/index.php';
    });
});