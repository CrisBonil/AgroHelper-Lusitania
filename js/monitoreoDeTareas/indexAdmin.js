let zoomActivo = false;
let zoomNivel = 1;
const zoomMin = 1;
const zoomMax = 3;

let imgGrande; // importante
let idAsignacionActual = null;
let tipoAccion = null; // "cancelar" o "reasignar"
let idTareaActual = null;
let modo = "reasignar"; // por defecto
let asignacionesGlobal = []; 


async function cargarAsignacionesAdmin() {
  try {
    const response = await fetch('../backend/asignacionesBack/obtener_todas_asignaciones.php');
    const data = await response.json();

    asignacionesGlobal = data;

    console.log("lo que pasa es:", data);
    

    const tbody = document.getElementById('tablaMisTareasBody');
    tbody.innerHTML = "";

data.forEach(item => {

  let botonAccion = "";
  let pendientes = 0;
let progreso = 0;
let completadas = 0;

data.forEach(item => {
  if (item.Estado_Asignacion === "Pendiente") pendientes++;
  if (item.Estado_Asignacion === "En Progreso") progreso++;
  if (item.Estado_Asignacion === "Completada") completadas++;
});

document.getElementById("resumenPendientes").textContent = pendientes;
document.getElementById("resumenEnProgreso").textContent = progreso;
document.getElementById("resumenCompletadas").textContent = completadas;

  if (item.Estado_Asignacion === "Cancelada") {
    botonAccion = `
      <button class="pestañas-small"
        onclick="event.stopPropagation(); abrirModalAccion(${item.id_Asignacion}, 'reabrir')">
        Reabrir
      </button>
    `;
  } 
else if (item.evidencia) {
botonAccion = `
<button class="pestañas-small btn-reasignar"
  data-id="${item.id_Asignacion}">
  Reasignar
</button>
`;
}
  else {
    botonAccion = `
      <button class="pestañas-small"
        onclick="event.stopPropagation(); abrirModalAccion(${item.id_Asignacion}, 'cancelar')">
        Cancelar
      </button>
    `;
  }
      const fila = `
    <tr onclick="verEvidencias(${item.id_Asignacion})" style="cursor:pointer">
      <td>${item.id_Asignacion}</td>
      <td>${item.nombre_empleado} ${item.apellido_empleado}</td>
      <td>${item.nombre_tarea}</td>
      <td>${item.Descripcion}</td>          
      <td>${item.Estado_Asignacion}</td>
      <td>${item.Fecha_Asignacion}</td>
      <td>${item.Fecha_Limite}</td>
      <td>${item.Prioridad}</td>

      <td>
        ${item.evidencia 
          ? `<img 
                src="/ProyectoAgroHelperLusitania/uploads/evidencias/${item.evidencia}" 
                width="50"
                style="cursor:pointer"
                onclick="event.stopPropagation(); abrirModalImagen('${encodeURIComponent(item.evidencia)}')"
            >` 
          : 'Sin evidencia'}
      </td>

      <td>
        ${botonAccion}
      </td>
    </tr>
  `;

      tbody.innerHTML += fila;
    });

  } catch (error) {
    console.error("Error cargando asignaciones:", error);
  }
}


function seleccionarTarea(idTarea) {

  if (modo === "asignar") {
    idTareaActual = idTarea;

    abrirModalReasignar(null, "Sin asignar", "Tarea seleccionada");
    document.getElementById("labelMotivo").style.display = "none";
    document.getElementById("motivoReasignacion").style.display = "none";
  }

  if (modo === "reasignar") {
    document.getElementById("labelMotivo").style.display = "block";
    document.getElementById("motivoReasignacion").style.display = "block";
  }
}

async function cargarNoAsignadas() {
  const res = await fetch('../backend/tareasBack/obtener_no_asignadas.php');
  const data = await res.json();
  console.log("esto esta pasando", data);
  
  renderNoAsignadas(data);
}

function renderNoAsignadas(tareas) {

  const contenedor = document.getElementById("contenedorNoAsignadas");
  const contador = document.getElementById("contadorNoAsignadas");

  contenedor.innerHTML = "";

  const lista = tareas.data ? tareas.data : tareas;

  if (!Array.isArray(lista)) {
    console.error("NO ES ARRAY:", lista);
    return;
  }

  lista.forEach(t => {

    // ✅ AQUÍ sí existe t
    const clasePrioridad = t.Prioridad?.trim().toLowerCase();

    contenedor.innerHTML += `
      <div class="mini-tarea ${clasePrioridad}"
           onclick="seleccionarTarea(${t.id_Tarea})">
        
        <strong>${t.nombre || "Sin nombre"}</strong>
        <small>${t.Prioridad}</small>
      </div>
    `;
  });

  contador.textContent = lista.length;
}

document.addEventListener("DOMContentLoaded", () => {

    

  imgGrande = document.getElementById("imagenGrande");

  // 🔍 ZOOM CON CLICK
  imgGrande.addEventListener("click", function () {
    if (!zoomActivo) {
      zoomNivel = 2;
      this.style.transform = "scale(2)";
      this.style.cursor = "zoom-out";
      zoomActivo = true;
    } else {
      zoomNivel = 1;
      this.style.transform = "scale(1)";
      this.style.cursor = "zoom-in";
      zoomActivo = false;
    }
  });

  // 🖱️ ZOOM CON SCROLL
  imgGrande.addEventListener("wheel", function (e) {
    e.preventDefault();

    if (e.deltaY < 0) {
      zoomNivel += 0.2;
    } else {
      zoomNivel -= 0.2;
    }

    if (zoomNivel < zoomMin) zoomNivel = zoomMin;
    if (zoomNivel > zoomMax) zoomNivel = zoomMax;

    this.style.transform = `scale(${zoomNivel})`;
  });
cargarAsignacionesAdmin();
cargarNoAsignadas();


document.addEventListener("click", function(e) {
  if (e.target.classList.contains("btn-reasignar")) {

    e.stopPropagation();
    modo = "reasignar";

    const id = e.target.dataset.id;

    // 🔥 buscar la asignación real
    const asignacion = asignacionesGlobal.find(a => a.id_Asignacion == id);

    abrirModalReasignar(
      id,
      asignacion.nombre_empleado,
      asignacion.nombre_tarea
    );
  }
});


const bolsillo = document.getElementById("bolsilloNoAsignadas");
const panel = document.getElementById("panelNoAsignadas");

bolsillo.addEventListener("click", () => {
  panel.style.display = panel.style.display === "none" ? "block" : "none";
});


});

function abrirModalImagen(nombreImagen) {
  nombreImagen = decodeURIComponent(nombreImagen);
  const modal = document.getElementById("modalImagen");

  if (!imgGrande) {
    imgGrande = document.getElementById("imagenGrande");
  }

  imgGrande.src = "/ProyectoAgroHelperLusitania/uploads/evidencias/" + nombreImagen;

  zoomNivel = 1;
  zoomActivo = false;
  imgGrande.style.transform = "scale(1)";
  imgGrande.style.cursor = "zoom-in";

  modal.style.display = "block";
}

function cerrarModal() {
  const modal = document.getElementById("modalImagen");
  modal.style.display = "none";
}

function verEvidencias(idAsignacion) {
  fetch(`/ProyectoAgroHelperLusitania/backend/asignacionesBack/obtener_evidencias.php?id_asignacion=${idAsignacion}`)
    .then(res => res.json())
    .then(data => {
      mostrarEvidencias(data);
    })
    .catch(err => console.error(err));
}

function mostrarEvidencias(evidencias) {

  const contenedor = document.getElementById("contenedorEvidencias");
  contenedor.innerHTML = "";

  evidencias.forEach(ev => {

    const div = document.createElement("div");

    div.innerHTML = `
      <div class="card-evidencia">
        <img 
          src="/ProyectoAgroHelperLusitania/uploads/evidencias/${ev.Ruta_Archivo}" 
          class="img-evidencia"
          onclick="abrirModalImagen('${ev.Ruta_Archivo}')"
        >

        <div class="info-evidencia">
          <p>${ev.Descripcion}</p>
          <small>${ev.Fecha_Subida}</small>
        </div>
      </div>
    `;

    contenedor.appendChild(div);
  });
}
function abrirModalAccion(idAsignacion, accion) {
  idAsignacionActual = idAsignacion;
  tipoAccion = accion;

  const modal = document.getElementById("modalAccion");
  const titulo = document.getElementById("tituloAccion");

  titulo.innerText = accion === "cancelar" ? "Cancelar tarea" : "Reasignar tarea";

  document.getElementById("motivoAccion").value = "";

  modal.style.display = "block";
}

function cerrarModalAccion() {
  document.getElementById("modalAccion").style.display = "none";
}

function confirmarAccion() {
  const motivo = document.getElementById("motivoAccion").value;

  if (!motivo) {
    alert("Debes escribir un motivo");
    return;
  }

  fetch('/ProyectoAgroHelperLusitania/backend/asignacionesBack/accion_admin.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      id_asignacion: idAsignacionActual,
      accion: tipoAccion,
      motivo: motivo
    })
  })
  .then(res => res.text())
  .then(data => {
    console.log(data);

    cerrarModalAccion();
    cargarAsignacionesAdmin(); // refresca tabla
    cargarNoAsignadas();
  })
  .catch(err => console.error(err));
}

function abrirModalReasignar(idAsignacion, nombreEmpleado, nombreTarea) {
  console.log("MODO ACTUAL:", modo);
  idAsignacionActual = idAsignacion;

  document.getElementById("modalReasignar").style.display = "block";

document.getElementById("tituloModalAsignacion").innerText =
  modo === "asignar"
    ? "Asignar nueva tarea"
    : "Reasignar tarea";

document.getElementById("infoActual").innerText =
  modo === "asignar"
    ? "Selecciona un operario para asignar esta tarea"
    : `Empleado actual: ${nombreEmpleado} | Tarea: ${nombreTarea}`;

  cargarOperarios();
}
function cargarOperarios() {

  console.log("🔥 cargando operarios...");

  fetch('../backend/empleados/obtener_operarios.php')
    .then(res => res.json())
    .then(data => {

      console.log("DATA:", data);

      const select = document.getElementById("selectEmpleado");
      select.innerHTML = "";

      data.forEach(emp => {
        const option = document.createElement("option");
        option.value = emp.id_empleado;
        option.textContent = emp.nombres + " " + emp.Apellidos;
        select.appendChild(option);
      });

    })
    .catch(err => console.error(err));
}

function confirmarReasignacion() {

  const nuevoEmpleado = document.getElementById("selectEmpleado").value;
  const motivo = document.getElementById("motivoReasignacion").value;

  const url = modo === "asignar"
    ? '../backend/asignacionesBack/asignar_tarea.php'
    : '../backend/asignacionesBack/reasignar_tarea.php';

if (!nuevoEmpleado || (modo === "reasignar" && !motivo)) {
  alert("Completa los campos necesarios");
  return;
}

fetch(url, {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    id_tarea: idTareaActual,
    id_asignacion: idAsignacionActual,
    nuevo_empleado: nuevoEmpleado,
    motivo: motivo
  })
})
.then(res => res.json())
.then(data => {
  console.log("RESPUESTA:", data);

  if (!data.success) {
    alert(data.mensaje || "Error");
    return;
  }

  cerrarModalReasignar();
  cargarAsignacionesAdmin();
  cargarNoAsignadas();
})
.catch(err => console.error("ERROR:", err));
}

function cerrarModalReasignar() {
  document.getElementById("modalReasignar").style.display = "none";
}