document.addEventListener("DOMContentLoaded", () => {

const datosEmpleado = document.getElementById("datos_empleado");
const fotoEmpleado = document.getElementById("foto_empleado");
const btnBuscar = document.getElementById("btnBuscarPersona");
const inputBusqueda = document.getElementById("valorBusquedaMostrar");

let datosActuales = [];

fotoEmpleado.style.display = "none";


// =============================
// FUNCION BUSCAR EMPLEADO
// =============================
function buscarEmpleado(){

const criterio = document.getElementById("criterioBusquedaMostrar").value;
const valor = document.getElementById("valorBusquedaMostrar").value;

if(valor.trim() === ""){
datosEmpleado.innerHTML = "Ingrese un valor para buscar.";
fotoEmpleado.style.display = "none";
return;
}

fetch(`../backend/empleados/obtener_empleados.php?criterio=${criterio}&valor=${valor}`)
.then(respuesta => respuesta.json())
.then(datos => {

datosActuales = datos;

datosEmpleado.innerHTML = "";

if(!Array.isArray(datos)){
datosEmpleado.innerHTML = "Error en la respuesta del servidor";
return;
}

if(datos.length === 0){
datosEmpleado.innerHTML = "No se encontró ningún empleado.";
return;
}

datos.forEach(emp => {

const foto = emp.foto ? emp.foto : "default-user.png";

let nombreCompleto = emp.nombres + " " + emp.Apellidos;

let nombreResaltado = nombreCompleto.replace(
new RegExp(`(${valor})`, "gi"),
"<mark>$1</mark>"
);

datosEmpleado.innerHTML += `
<div class="resultado-nombre" data-id="${emp.id_empleado}" 
style="display:flex;align-items:center;gap:10px;cursor:pointer;">

<img src="../uploads/empleados/${foto}" 
style="width:40px;height:40px;border-radius:50%;object-fit:cover;">

<span>
ID: ${emp.id_empleado} - ${nombreResaltado}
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

const empleado = datosActuales.find(e => e.id_empleado == id);

datosEmpleado.innerHTML = `
<p><strong>Nombre:</strong> ${empleado.nombres}</p>
<p><strong>Apellidos:</strong> ${empleado.Apellidos}</p>
<p><strong>Identificación:</strong> ${empleado.NumeroDeIdentidad}</p>
<p><strong>Fecha de Nacimiento:</strong> ${empleado.fechaDeNacimiento}</p>
<p><strong>Correo:</strong> ${empleado.EMail}</p>
<p><strong>Hijos:</strong> ${empleado.NumeroDeHijos}</p>
<p><strong>Ciudad:</strong> ${empleado.ciudadDeOrigen}</p>
<p><strong>Salario:</strong> ${empleado.salario}</p>
<p><strong>Rol:</strong> ${empleado.nombre_rol}</p>
`;

const foto = empleado.foto ? empleado.foto : "default-user.png";

fotoEmpleado.innerHTML = `
<img src="../uploads/empleados/${foto}" width="250">
`;

fotoEmpleado.style.display = "block";

});

});

}


// =============================
// BOTON BUSCAR
// =============================
btnBuscar.addEventListener("click", (e) => {

e.preventDefault();
buscarEmpleado();

});


// =============================
// BUSQUEDA AUTOMATICA
// =============================
inputBusqueda.addEventListener("input", () => {

if(inputBusqueda.value.length >= 2){
buscarEmpleado();
}

});


    document.getElementById("btnLogout").addEventListener("click", async () => {

    await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/logout.php');

    window.location.href = '/ProyectoAgroHelperLusitania/index.php';
    });
});