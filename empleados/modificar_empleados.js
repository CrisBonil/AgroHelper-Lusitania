document.addEventListener("DOMContentLoaded", () => {

const datosEmpleado = document.getElementById("datos_empleado");
const fotoEmpleado = document.getElementById("foto_empleado");
const btnBuscar = document.getElementById("btnBuscarPersona");
const inputBusqueda = document.getElementById("valorBusquedaMostrar");
const formEditar = document.getElementById("formEditar");
const btnModificar = document.getElementById("btnModificar");
const btnGuardar = document.getElementById("btnGuardar");

formEditar.style.display = "none";

let empleadoSeleccionado = null;
let datosActuales = [];


// =============================
// FUNCION BUSCAR EMPLEADO
// =============================
function buscarEmpleado(){

const criterio = document.getElementById("criterioBusquedaMostrar").value;
const valor = document.getElementById("valorBusquedaMostrar").value;

if(valor.trim() === ""){
datosEmpleado.innerHTML = "Ingrese un valor para buscar.";
return;
}

fetch(`../backend/empleados/modificar_empleado.php?criterio=${criterio}&valor=${valor}`)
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
const busqueda = valor.toLowerCase();
// crear lista de resultados
datos.forEach(emp => {

const foto = emp.foto ? emp.foto : "default-user.png";

let nombreCompleto = emp.nombres + " " + emp.Apellidos;

let nombreResaltado = nombreCompleto.replace(
new RegExp(`(${valor})`, "gi"),
"<mark>$1</mark>"
);

datosEmpleado.innerHTML += `
<div class="resultado-nombre" data-id="${emp.id_empleado}" style="display:flex;align-items:center;gap:10px;cursor:pointer;">

<img src="../uploads/empleados/${foto}" 
style="width:40px;height:40px;border-radius:50%;object-fit:cover;">

<span>
ID: ${emp.id_empleado} - ${nombreResaltado}
</span>

</div>
`;

});



activarClicks();

})
.catch(error=>{
console.error("Error en búsqueda:",error);
});

}


// =============================
// ACTIVAR CLIC EN RESULTADOS
// =============================
function activarClicks(){

document.querySelectorAll(".resultado-nombre").forEach(nombre => {

nombre.addEventListener("click", () => {

datosEmpleado.innerHTML = "";

const id = nombre.dataset.id;
empleadoSeleccionado = id;

formEditar.style.display = "block";

const empleado = datosActuales.find(e => e.id_empleado == id);

document.getElementById("idEmpleadoMostrado").textContent =
"Empleado ID: " + empleado.id_empleado;

document.getElementById("nombres").value = empleado.nombres;
document.getElementById("apellidos").value = empleado.Apellidos;
document.getElementById("tipo_rol").value = empleado.id_rol1;
document.getElementById("number").value = empleado.tipo_documento;
document.getElementById("Nidentificacion").value = empleado.NumeroDeIdentidad;
document.getElementById("fechaNacimiento").value = empleado.fechaDeNacimiento;
document.getElementById("correo").value = empleado.EMail;
document.getElementById("ciudadOrigen").value = empleado.ciudadDeOrigen;
document.getElementById("salario").value =
Number(empleado.salario).toLocaleString("es-CO", {
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
});
document.getElementById("hijos").value = empleado.NumeroDeHijos;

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

// limpiar estado anterior
datosEmpleado.innerHTML = "";
formEditar.style.display = "none";
fotoEmpleado.innerHTML = "";
fotoEmpleado.style.display = "none";
empleadoSeleccionado = null;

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
// BOTON MODIFICAR
// =============================
btnModificar.addEventListener("click", () => {

document.querySelectorAll(".campoPersona").forEach(campo => {
campo.disabled = false;
});

btnGuardar.style.display = "inline-block";

});


function validarFormulario(){

const nombres = document.getElementById("nombres").value.trim();
const apellidos = document.getElementById("apellidos").value.trim();
const cedula = document.getElementById("Nidentificacion").value.trim();
const salarioInput = document.getElementById("salario");
const salario = salarioInput.value.trim();
const salarioLimpio = salario.replace(/[.,]/g, "");
const hijos = document.getElementById("hijos").value.trim();
const correo = document.getElementById("correo").value.trim();

// ✅ SOLO LETRAS
const soloLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;

// ✅ SOLO NUMEROS
const soloNumeros = /^[0-9]+$/;

// SALARIO (números + punto + coma)
const salarioRegex = /^[0-9.,]+$/;

// ✅ EMAIL BASICO
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;


// VALIDACIONES
if(!soloLetras.test(nombres)){
showMessage("El nombre solo debe contener letras", "warning");
return false;
}

if(!soloLetras.test(apellidos)){
showMessage("Los apellidos solo deben contener letras", "warning");
return false;
}

if(!soloNumeros.test(cedula)){
showMessage("La identificación solo debe contener números", "warning");
return false;
}

if (!salarioRegex.test(salario) || !/^\d+$/.test(salarioLimpio)) {
    marcarError(salarioInput, "Solo números");
    showMessage(
        "El salario solo debe contener números y separadores (punto o coma)",
        "warning"
    );
    return false;
}

if(!soloNumeros.test(hijos)){
showMessage("El número de hijos solo debe contener números", "warning");
return false;
}

if(!emailRegex.test(correo)){
showMessage("Correo electrónico no válido", "warning");
return false;
}

return true;
}

// =============================
// BOTON GUARDAR
// =============================
btnGuardar.addEventListener("click", (e) => {

    e.preventDefault();

    if (!empleadoSeleccionado) {
       showMessage("No hay empleado seleccionado", "warning");
        return;
    }

    // =============================
    // VALIDACION VISUAL
    // =============================
    const campos = document.querySelectorAll(".campoPersona");
    let valido = true;

    campos.forEach(campo => {

        if (campo.type === "file") return;

        limpiarError(campo);

        if (!campo.value.trim()) {
            marcarError(campo, "Este campo es obligatorio");
            valido = false;
        }
    });

    if (!valido) {
        showMessage("Completa los campos obligatorios", "warning");
        return; // DETIENE TODO
    }

    // =============================
    // VALIDACION FORMATO
    // =============================
    if (!validarFormulario()) {
        return;
    }

    // =============================
    // CONFIRMACION
    // =============================
    const confirmar = confirm("¿Estás seguro de que deseas modificar este empleado?");
    if (!confirmar) {
        return;
    }

    // =============================
    // FORM DATA
    // =============================
    const formData = new FormData();

    formData.append("id_empleado", empleadoSeleccionado);
    formData.append("nombres", document.getElementById("nombres").value);
    formData.append("apellidos", document.getElementById("apellidos").value);
    formData.append("tipo_rol", document.getElementById("tipo_rol").value);
    formData.append("tipo_documento", document.getElementById("number").value);
    formData.append("NumeroDeIdentidad", document.getElementById("Nidentificacion").value);
    formData.append("fechaDeNacimiento", document.getElementById("fechaNacimiento").value);
    formData.append("EMail", document.getElementById("correo").value);
    formData.append("ciudadDeOrigen", document.getElementById("ciudadOrigen").value);

// limpiar formato del salario
const salarioFinal = document
    .getElementById("salario")
    .value
    .replace(/[.,]/g, "");

formData.append("salario", salarioFinal);

formData.append("NumeroDeHijos", document.getElementById("hijos").value);

    const foto = document.getElementById("fotoPersona").files[0];

    if (foto) {
        formData.append("foto", foto);
    }

    fetch("../backend/empleados/modificar_empleado.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {
            showMessage(data.mensaje, "success");
        } else {
            showMessage(data.mensaje, "error");
        }

    })
    .catch(error => {
        console.error("Error en fetch:", error);
        showMessage("Error al modificar empleado", "error");
    });

});



});