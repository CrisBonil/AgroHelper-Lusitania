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
let asignacionesFiltradas = [];
let paginaActual = 1;
let ultimaPagina = false; // 🔥 NUEVO
let idSeleccionado = null;

async function cargarResumenDashboard() {
  const res = await fetch("../backend/asignacionesBack/dashboard_resumen.php");
  const data = await res.json();

  document.getElementById("resumenPendientes").textContent = data.Pendiente || 0;
  document.getElementById("resumenEnProgreso").textContent = data["En Progreso"] || 0;
  document.getElementById("resumenCompletadas").textContent = data.Completada || 0;
  document.getElementById("resumenCanceladas").textContent = data.Cancelada || 0;
}

function obtenerPagina(data, pagina, porPagina = 25) {

    const inicio = (pagina - 1) * porPagina;

    return data.slice(inicio, inicio + porPagina);
}

function renderTabla(data) {
  const tbody = document.getElementById("tablaMisTareasBody");
  tbody.innerHTML = "";

  data.forEach(item => {
let botonAccion = "";

// 🔓 CANCELADA → solo REABRIR
if (item.Estado_Asignacion === "Cancelada") {
  botonAccion += `
    <button class="pestañas-small btn-accion"
      data-id="${item.id_Asignacion}"
      data-accion="reabrir">Reabrir</button>
  `;
}

// 🟢 COMPLETADA → solo REASIGNAR
if (item.Estado_Asignacion === "Completada") {
  botonAccion += `
    <button class="pestañas-small btn-reasignar"
      data-id="${item.id_Asignacion}">
      Reasignar
    </button>
  `;
}

// 🟡 PENDIENTE o 🔵 EN PROGRESO → CANCELAR + REASIGNAR
if (
  item.Estado_Asignacion === "Asignada" ||
  item.Estado_Asignacion === "Pendiente" ||
  item.Estado_Asignacion === "En Progreso"
) {
  // CANCELAR
  botonAccion += `
    <button class="pestañas-small btn-accion"
      data-id="${item.id_Asignacion}"
      data-accion="cancelar">
      Cancelar
    </button>
  `;

  // REASIGNAR
  botonAccion += `
    <button class="pestañas-small btn-reasignar"
      data-id="${item.id_Asignacion}">
      Reasignar
    </button>
  `;
}
    tbody.innerHTML += `
       <tr data-id="${item.id_Asignacion}" 
      class="${item.id_Asignacion == idSeleccionado ? 'fila-activa' : ''}">
        <td>${item.id_Tarea}</td>
        <td>${item.nombre_empleado} ${item.apellido_empleado}</td>
        <td>${item.nombre_tarea}</td>
        <td>${item.Estado_Asignacion}</td>
        <td>${item.Fecha_Asignacion}</td>
        <td>${item.Fecha_Limite}</td>
        <td>${item.Prioridad}</td>
        <td>
          ${item.evidencia
            ? `<img src="/ProyectoAgroHelperLusitania/uploads/evidencias/${item.evidencia}"
                 style="width:50px;height:50px;object-fit:cover;cursor:pointer"
                 data-img="${item.evidencia}">`
            : "Sin evidencia"}
        </td>
        <td>${botonAccion}</td>
      </tr>
    `;
  });
}

function renderHistorial(data) {
  const contenedor = document.getElementById("contenedorHistorial");
  const actividad = document.getElementById("actividadReciente");
  console.log(data);

  contenedor.innerHTML = "";
  actividad.innerHTML = "";

  if (data.length === 0) {
    contenedor.innerHTML = "<p>No hay historial</p>";
    return;
  }

  // 🔥 ÚLTIMO MOVIMIENTO (primer elemento del array)
  const ultimo = data[0];

  let textoUltimo = "";

  if (ultimo.accion === "Reasignada") {
    textoUltimo = `🔁 Reasignada a nuevo operario`;
  } 
  else if (ultimo.accion === "Cancelar") {
    textoUltimo = `🛑 Cancelada`;
  } 
  else if (ultimo.accion === "Reabrir") {
    textoUltimo = `🔓 Reabierta`;
  } 
  else if (ultimo.accion === "Evidencia") {
    textoUltimo = `📎 Evidencia subida por operario`;
  }else if (ultimo.accion === "SOLICITUD_EVIDENCIA") {
  textoUltimo = `📢 Evidencia solicitada`;
}else if (ultimo.accion === "ACCESO_MODULO_CON_PENDIENTES") {
  textoUltimo = `👁️ Operario entró con pendientes`;
}
else if (ultimo.accion === "ENVIO_EVIDENCIA") {
  textoUltimo = `📤 Evidencia enviada por operario`;
}


  actividad.innerHTML = `
    ${textoUltimo}
    <br>
    <small>${ultimo.fecha}</small>
  `;



  // 🔥 TIMELINE COMPLETO
  data.forEach(item => {

    let texto = "";

      if (item.accion === "Reasignada") {

  const anterior = `${item.empleado_anterior_nombre || ""} ${item.empleado_anterior_apellido || ""}`.trim();
  const nuevo = `${item.empleado_nuevo_nombre || ""} ${item.empleado_nuevo_apellido || ""}`.trim();

  texto = `🔁 Reasignada de ${anterior} → ${nuevo}`;
    }  else if (item.accion === "Cancelar") {
      texto = `🛑 Cancelada`;
    } 
    else if (item.accion === "Reabrir") {
      texto = `🔓 Reabierta`;
    } 
    else if (item.accion === "Evidencia") {
      texto = `📎 Evidencia subida: ${item.motivo || "sin descripción"}`;
    } else if (item.accion === "Inicio") {
  texto = `🚀 Inicio de tarea`;
}else if (item.accion === "SOLICITUD_EVIDENCIA") {
  texto = `📢 Solicitud de evidencia enviada al operario`;
}else if (item.accion === "ACCESO_MODULO_CON_PENDIENTES") {
  texto = `👁️ El mesaje fue visto`;
}else if (item.accion === "ENVIO_EVIDENCIA") {
  texto = `📤 El operario envió evidencia`;
}

contenedor.innerHTML += `
  <div class="item-historial">
      <div>
        ${texto}
        <br>
        <small>${item.fecha} - ${item.Username || "Sistema"}</small>
      </div>

    ${item.motivo ? `<div style="margin-top:4px; font-style:italic; opacity:0.8;">
      "${item.motivo}"
    </div>` : ""}

    <small>
      ${item.fecha} 
      (<span class="tiempo-relativo" data-fecha="${item.fecha}">
        ${tiempoRelativo(item.fecha)}
      </span>)
    </small>
  </div>
`;
  });
}


// ✅ AQUÍ (zona global)
function normalizarEstado(estado) {
  if (!estado) return "";

  estado = estado.trim();

  if (estado === "Asignada") return "Pendiente";
  return estado;
}
async function cargarAsignacionesAdmin() {
  try {
   const res = await fetch(`../backend/asignacionesBack/obtener_todas_asignaciones_full.php`);
    const texto = await res.text();

console.log("RESPUESTA RAW:");
console.log(texto);

const data = JSON.parse(texto);

    console.log("📦 DATA COMPLETA:", data);

    console.log("RAW ESTADOS:", data.map(x => ({
  asignacion: x.Estado_Asignacion,
  tarea: x.Estado_Tarea
})));

    // 🔥 Ver estados individuales
    console.log("📌 ESTADOS:", data.map(x => x.Estado_Asignacion));

    // 🔥 Conteo exacto
    const pendientes = data.filter(x => x.Estado_Asignacion === "Pendiente").length;
    const progreso = data.filter(x => normalizarEstado(x.Estado_Asignacion) === "En Progreso").length;
    const completadas = data.filter(x => x.Estado_Asignacion === "Completada").length;
    const canceladas = data.filter(x => x.Estado_Asignacion === "Cancelada").length;

    console.log("📊 RESUMEN REAL:");
    console.log("Pendientes:", pendientes);
    console.log("En Progreso:", progreso);
    console.log("Completadas:", completadas);
    console.log("Canceladas:", canceladas);

     console.log("📡 RESPUESTA BACKEND:", data);
    console.log("📌 ESTADOS RAW:", data.map(x => x.Estado_Asignacion));

    asignacionesGlobal = data;
    asignacionesFiltradas = [...data];


    console.log("🚀 antes de actualizarResumen");
    cargarResumenDashboard();
    console.log("🚀 despues de actualizarResumen");
const paginaData = obtenerPagina(
    asignacionesFiltradas,
    paginaActual
);

renderTabla(paginaData);

  } catch (error) {
    console.error("Error cargando asignaciones:", error);
  }
}

function cargarPagina(pagina) {

    const paginaData = obtenerPagina(
        asignacionesFiltradas,
        pagina
    );

    renderTabla(paginaData);

    document.getElementById("numeroPagina")
        .textContent = `Página ${pagina}`;

    const totalPaginas =
        Math.ceil(asignacionesFiltradas.length / 25);

    ultimaPagina = pagina >= totalPaginas;

    document.querySelector(
        "button[onclick='siguiente()']"
    ).disabled = ultimaPagina;

    document.querySelector(
        "button[onclick='anterior()']"
    ).disabled = pagina === 1;
}


function siguiente() {

  // 🚫 Evita avanzar si ya estás en la última
  if (ultimaPagina) {
    mostrarMensaje("Ya estás en la última página");
    return;
  }

  paginaActual++;
  cargarPagina(paginaActual);
}
function anterior() {
  if (paginaActual > 1) {
    paginaActual--;
    cargarPagina(paginaActual);
  }
}

function seleccionarTarea(tarea) {

  // ==============================
  // 🔵 MODO ASIGNAR
  // ==============================
  if (modo === "asignar") {
    idTareaActual = tarea.id_Asignacion;

   abrirModalReasignar(null, "Sin asignar", nombre);

    document.getElementById("labelMotivo").style.display = "none";
    document.getElementById("motivoReasignacion").style.display = "none";
  }

  // ==============================
  // 🔁 MODO REASIGNAR
  // ==============================
  if (modo === "reasignar") {
    document.getElementById("labelMotivo").style.display = "block";
    document.getElementById("motivoReasignacion").style.display = "block";
  }

  // ==============================
  // 📌 PANEL DERECHO (OPERARIO / DETALLE TAREA)
  // ==============================
  const idAsignacion = tarea.id_Asignacion;

 document.getElementById("estadoReporteTarea").value = tarea.Estado_Asignacion;

  // ==============================
  // 🔥 ACTIVIDAD RECIENTE
  // ==============================
  renderActividadReciente(tarea);

  // ==============================
  // 📎 EVIDENCIAS
  // ==============================
  cargarEvidencias();

  // ==============================
  // 🔄 SINCRONIZAR GLOBAL (IMPORTANTE)
  // ==============================
  if (typeof tareasGlobal !== "undefined") {
    const idx = tareasGlobal.findIndex(t => t.id_Asignacion == idAsignacion);
    if (idx !== -1) {
      tareasGlobal[idx] = tarea;
    }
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
          data-id="${t.id_Tarea}">
        
        <strong>${t.nombre || "Sin nombre"}</strong>
        <small>${t.Prioridad}</small>
      </div>
    `;
  });

  contador.textContent = lista.length;
}


function renderActividadReciente(tarea) {

  const cont = document.getElementById("actividadReciente");

  if (!cont) return;

  if (!tarea.ultima_accion) {
    cont.innerHTML = "Sin actividad reciente";
    return;
  }

  cont.innerHTML = `
    <div>
      🔁 ${tarea.ultima_accion}
      <br>
      👤 ${tarea.ultimo_autor || "Sistema"}
      <br>
      <small>
        ${tarea.ultimo_cambio}
        (${tiempoRelativo(tarea.ultimo_cambio)})
      </small>
    </div>
  `;
}

function mostrarMensaje(texto, tipo = "ok") {
  const div = document.createElement("div");

  div.className = `toast ${tipo}`;
  div.textContent = texto;

  document.body.appendChild(div);

  setTimeout(() => {
    div.classList.add("show");
  }, 10);

  setTimeout(() => {
    div.classList.remove("show");

    setTimeout(() => {
      div.remove();
    }, 300);
  }, 3000);
}


document.addEventListener("DOMContentLoaded", () => {

  document.addEventListener("click", function (e) {

    // BOTONES ACCION
    if (e.target.classList.contains("btn-accion")) {
      e.stopPropagation();

      const id = e.target.dataset.id;
      const accion = e.target.dataset.accion;

      abrirModalAccion(id, accion);
    }

    // BTN REASIGNAR (UNIFICADO AQUÍ)
    if (e.target.classList.contains("btn-reasignar")) {

      e.stopPropagation();
      modo = "reasignar";

      const id = e.target.dataset.id;

      const asignacion = asignacionesGlobal.find(a => a.id_Asignacion == id);

      if (!asignacion) return;

        abrirModalReasignar(
          id,
          asignacion.nombre_empleado + " " + asignacion.apellido_empleado,
          asignacion.nombre_tarea
        );
    }

    // MINI TAREAS
if (e.target.classList.contains("mini-tarea")) {

  modo = "asignar";

  const id = e.target.dataset.id;
  const nombre = e.target.querySelector("strong")?.textContent;

  idTareaActual = id;

  abrirModalReasignar(null, "Sin asignar", nombre);
}

    // IMAGENES
    if (e.target.classList.contains("img-evidencia")) {
      abrirModalImagen(e.target.dataset.img);
    }

    // FILA TABLA
const fila = e.target.closest("tr[data-id]");

if (fila && fila.dataset.id) {

  const id = fila.dataset.id;

  const asignacion = asignacionesGlobal.find(a => a.id_Asignacion == id);
  if (!asignacion) return;

  // 🔥 GUARDAR SELECCIÓN (IMPORTANTE)
  idSeleccionado = id;

  // 🔥 LIMPIAR SELECCIÓN ANTERIOR
  document.querySelectorAll("#tablaMisTareasBody tr").forEach(tr => {
    tr.classList.remove("fila-activa");
  });

  // 🔥 MARCAR ACTUAL
  fila.classList.add("fila-activa");

  // 🔥 PANEL
  console.log("ASIGNACION CLICKEADA:", asignacion);
  llenarPanelTarea(asignacion);

  document.getElementById("panelVacio").style.display = "none";
  document.getElementById("panelContenido").style.display = "block";

  // 🔥 DATOS RELACIONADOS
  verEvidencias(id);
  cargarHistorial(id);
}

  });

function llenarPanelTarea(asignacion) {

    console.log(asignacion);
  const titulo = document.getElementById("tituloPanel");
  if (titulo) {
    titulo.textContent = asignacion.nombre_tarea;
  }

  const idAsignacionInput = document.getElementById("idAsignacion");
  if (idAsignacionInput) {
    idAsignacionInput.value = asignacion.id_Asignacion;
  }
console.log("Input idAsignacion cargado:", idAsignacionInput?.value);
  const estado = document.getElementById("estadoReporteTarea");
  if (estado) {
    estado.value = asignacion.Estado_Asignacion;
  }

  const desc = document.getElementById("descripcionPanel");
  if (desc) {
    desc.textContent = asignacion.Descripcion || "Sin descripción";
  }

  const estadoHumano = document.getElementById("estadoHumano");

if (estadoHumano) {
  let texto = "";

  switch (asignacion.Estado_Asignacion) {
    case "Asignada":
      texto = "🟡 Pendiente de inicio";
      break;
    case "En Progreso":
      texto = "🔵 En progreso";
      break;
    case "Completada":
      texto = "🟢 Completada";
      break;
    case "Cancelada":
      texto = "🔴 Cancelada";
      break;
  }

  estadoHumano.textContent = texto;
}

const btnEvidencia = document.getElementById("btnSolicitarEvidencia");

if (btnEvidencia) {
  const puedeSolicitarEvidencia =
    asignacion.Estado_Asignacion?.trim() === "En Progreso";

  btnEvidencia.style.display =
    puedeSolicitarEvidencia ? "block" : "none";
}

};

function calcularTiempo(fecha) {
  const horas = calcularHoras(fecha);

  if (horas < 24) return `${horas}h`;

  const dias = Math.floor(horas / 24);
  return `${dias}d ${horas % 24}h`;
}


  document.getElementById("btnCerrarImagen")
    ?.addEventListener("click", cerrarModal);

  document.getElementById("btnCerrarReasignar")
    ?.addEventListener("click", cerrarModalReasignar);

  imgGrande = document.getElementById("imagenGrande");

  // 🔍 ZOOM CLICK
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

  // 🖱️ ZOOM SCROLL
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


  const bolsillo = document.getElementById("bolsilloNoAsignadas");
  const panel = document.getElementById("panelNoAsignadas");

  bolsillo.addEventListener("click", () => {
    panel.style.display = panel.style.display === "none" ? "block" : "none";
  });


  cargarAsignacionesAdmin();
  cargarNoAsignadas();


document.getElementById("btnConfirmarAccion")
  ?.addEventListener("click", confirmarAccion);

document.getElementById("btnCancelarAccion")
  ?.addEventListener("click", cerrarModalAccion);

  document.getElementById("btnConfirmarReasignacion")
  ?.addEventListener("click", confirmarReasignacion);

fetch('../backend/asignacionesBack/obtener_historial.php')
  .then(res => res.json())
  .then(data => {
    console.log("HISTORIAL:", data);
    renderHistorial(data);
  })
  .catch(err => console.error(err));

setInterval(() => {
  const elementos = document.querySelectorAll(".tiempo-relativo");

  elementos.forEach(el => {
    const fecha = el.dataset.fecha;
    if (!fecha) return;

    el.textContent = tiempoRelativo(fecha);
  });

  // 🔥 mantener tu contador original intacto
  const cont = document.getElementById("tiempoEstado");
  if (cont && cont.dataset.fecha) {
    actualizarTiempo(cont.dataset.fecha);
  }

}, 60000);

 document.getElementById("btnVerPendientes")
    ?.addEventListener("click", () => {

      resetFiltros();
      document.getElementById("filtroEstadoMisTareas").value = "Asignada";

      aplicarFiltros();
    });

  document.getElementById("btnVerTodasTareas")
    ?.addEventListener("click", () => {
      resetFiltros();
    });

  document.getElementById("btnLimpiarFiltros")
    ?.addEventListener("click", () => {
      resetFiltros();
    });

// 🔍 FILTROS
document.getElementById("filtroEstadoMisTareas")
  ?.addEventListener("change", aplicarFiltros);

document.getElementById("busqueda")
  ?.addEventListener("input", aplicarFiltros);

document.getElementById("filtroFechaMisTareas")
  ?.addEventListener("change", aplicarFiltros);

document.getElementById("busquedaNombre")
  ?.addEventListener("input", aplicarFiltros);

}); ///fin del dom


function aplicarFiltros() {
  let data = [...asignacionesGlobal];

  const estado = document.getElementById("filtroEstadoMisTareas")?.value;
  const texto = document.getElementById("busquedaNombre")?.value?.toLowerCase();
  const fecha = document.getElementById("filtroFechaMisTareas")?.value;

  // 🔵 FILTRO ESTADO
  if (estado) {
    data = data.filter(t => t.Estado_Asignacion === estado);
  }

  // 🔵 FILTRO TEXTO (si lo usas)
if (texto) {

  data = data.filter(t => {

    const nombreCompleto =
      `${t.nombre_empleado} ${t.apellido_empleado}`.toLowerCase();

    return (
      t.nombre_tarea.toLowerCase().includes(texto) ||
      nombreCompleto.includes(texto)
    );
  });
}

  // 🔥 FILTRO FECHA (nuevo)
  if (fecha) {
    data = data.filter(t => {
      if (!t.Fecha_Asignacion) return false;

      // convertir "2026-04-25 16:47:00" → "2026-04-25"
      const fechaTarea = t.Fecha_Asignacion.split(" ")[0];

      return fechaTarea === fecha;
    });
  }

const indicador = document.getElementById("indicadorFiltros");

let filtrosActivos = [];

if (estado) filtrosActivos.push(`Estado: ${estado}`);
if (fecha) filtrosActivos.push(`Fecha: ${fecha}`);
if (texto) filtrosActivos.push(`Buscar: "${texto}"`);

if (indicador) {
  if (filtrosActivos.length > 0) {
    indicador.innerHTML = `
      Filtros activos: ${filtrosActivos.join(" | ")}
      <button id="btnLimpiarInline" class="pestañas-small" style="margin-left:10px;">Limpiar Filtros</button>
    `;
  } else {
    indicador.textContent = "Sin filtros activos";
  }
}

const btnInline = document.getElementById("btnLimpiarInline");

if (btnInline) {
  btnInline.addEventListener("click", () => {
    resetFiltros();
  });
}

asignacionesFiltradas = [...data];

paginaActual = 1;

cargarPagina(paginaActual);

cargarResumenDashboard();
}


function resetFiltros() {
  document.getElementById("filtroEstadoMisTareas").value = "";
  document.getElementById("filtroFechaMisTareas").value = "";
  document.getElementById("busquedaNombre").value = "";

  paginaActual = 1;

  aplicarFiltros();
}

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

function cargarHistorial(id) {
  fetch(`../backend/asignacionesBack/obtener_historial.php?id_asignacion=${id}`)
    .then(res => res.json())
    .then(historial => {

  console.log("👉 HISTORIAL RAW:", historial);
  console.log("👉 ES ARRAY?:", Array.isArray(historial));
      renderHistorial(historial);
      renderActividadReciente(historial);
      
        // 🔥 DEBUG opcional
  historial.forEach(item => {
    console.log(`${item.accion} -> ${item.fecha}`);
  });

   if (historial.length > 1) {

    for (let i = 0; i < historial.length - 1; i++) {

      const actual = historial[i];
      const siguiente = historial[i + 1];

      const inicio = new Date(actual.fecha);
      const fin = new Date(siguiente.fecha);

      const diff = fin - inicio;
      const horas = Math.floor(diff / (1000 * 60 * 60));

      console.log(
        `${actual.accion} duró ${horas} horas`
      );
    }
  }
      if (historial.length > 0) {

        // 🔥 ORDENAR Y TOMAR EL ÚLTIMO
        const ultimo = historial.sort(
          (a, b) => new Date(b.fecha) - new Date(a.fecha)
        )[0];

        const fechaUltimoCambio = ultimo.fecha;

        // 🔥 GUARDAR FECHA EN EL DOM
        const cont = document.getElementById("tiempoEstado");
        if (cont) {
          cont.dataset.fecha = fechaUltimoCambio;

          console.log("FECHA USADA PARA CONTADOR:", cont.dataset.fecha);
        }
       // 🔥 ACTUALIZAR TIEMPO
        actualizarTiempo(fechaUltimoCambio);

      } else {
        actualizarTiempo(null);
      }
    });
}

function tiempoRelativo(fecha) {
  if (!fecha) return "";

  const ahora = new Date();
  const inicio = new Date(fecha.replace(" ", "T"));

  const diffMs = ahora - inicio;

  const minutos = Math.floor(diffMs / (1000 * 60));
  const horas = Math.floor(diffMs / (1000 * 60 * 60));
  const dias = Math.floor(diffMs / (1000 * 60 * 60 * 24));

  if (minutos < 1) return "hace unos segundos";
  if (minutos < 60) return `hace ${minutos} min`;
  if (horas < 24) return `hace ${horas} h`;

  return `hace ${dias} d`;
}

function calcularHoras(fecha) {
  if (!fecha) return 0;

  const ahora = new Date();
  const inicio = new Date(fecha.replace(" ", "T")); // importante

  const diffMs = ahora - inicio;
  return Math.floor(diffMs / (1000 * 60 * 60));
}

function actualizarTiempo(fecha) {
  const cont = document.getElementById("tiempoEstado");
  if (!cont) return;

  if (!fecha) {
    cont.textContent = "⏱ Sin datos";
    return;
  }

  const ahora = new Date();
  const inicio = new Date(fecha.replace(" ", "T"));
  const diffMs = ahora - inicio;

  const minutos = Math.floor(diffMs / (1000 * 60));
  const horas = Math.floor(diffMs / (1000 * 60 * 60));
  const dias = Math.floor(diffMs / (1000 * 60 * 60 * 24));

  // 🔥 NUEVO COMPORTAMIENTO
  if (minutos < 1) {
    cont.textContent = "⏱ hace unos segundos";
  } 
  else if (minutos < 60) {
    cont.textContent = `⏱ hace ${minutos} min`;
  } 
  else if (horas < 24) {
    cont.textContent = `⏱ hace ${horas} h`;
  } 
  else {
    cont.textContent = `⏱ hace ${dias} d`;
  }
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
          class="img-evidencia"
          data-img="${ev.Ruta_Archivo}"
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
  console.log("CLICK CONFIRMAR FUNCIONANDO");

  if (!motivo) {
    mostrarMensaje("Debes escribir un motivo", "error");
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
  .then(async res => {
    const text = await res.text();
    console.log("📡 RESPUESTA CANCELAR:", text);

    try {
      return JSON.parse(text);
    } catch (e) {
      console.error("❌ JSON roto del backend:", text);
      throw new Error("Respuesta inválida del servidor");
    }
  })
  .then(data => {
if (data.success) {

  let mensaje = "";

  switch (tipoAccion) {
    case "cancelar":
      mensaje = "Tarea cancelada correctamente";
      break;

    case "reasignar":
      mensaje = "Tarea reasignada correctamente";
      break;

    case "reabrir":
      mensaje = "Tarea reabierta correctamente";
      break;

    default:
      mensaje = "Acción realizada correctamente";
  }

  mostrarMensaje(mensaje, "ok");

} else {
  mostrarMensaje(data.mensaje || "No se pudo realizar la acción", "error");
}

    cerrarModalAccion();
    cargarAsignacionesAdmin();
    cargarNoAsignadas();
  })
  .catch(err => {
    console.error("❌ Error en confirmarAccion:", err);
    mostrarMensaje("Error del servidor", "error");
  });
}

function abrirModalReasignar(idAsignacion, nombreEmpleado, nombreTarea) {

  console.log("MODO ACTUAL:", modo);

  idAsignacionActual = idAsignacion;

  document.getElementById("modalReasignar").style.display = "block";

  // 1. TÍTULO
  document.getElementById("tituloModalAsignacion").innerText =
    modo === "asignar"
      ? "Asignar nueva tarea"
      : "Reasignar tarea";

  // 2. INFO VISUAL
  document.getElementById("infoActual").innerHTML =
    modo === "asignar"
      ? `
        <div class="titulo">📋 Gestión de Tarea</div>
        <div class="tarea">📌 Tarea: ${nombreTarea}</div>
        <div class="accion">Selecciona un operario y confirma la asignación</div>
      `
      : `
        <div class="titulo">🔄 Reasignación de Tarea</div>
        <div class="tarea">📌 Tarea: ${nombreTarea}</div>
        <div class="accion">Selecciona un nuevo operario</div>
      `;

  // 3. 🔥 AQUÍ VA LO TUYO
  document.getElementById("labelMotivo").innerText =
    modo === "asignar"
      ? "Motivo de asignación:"
      : "Motivo de reasignación:";

  // 4. CARGA OPERARIOS
  cargarOperarios(nombreEmpleado);
}

function cargarOperarios(nombreActual = null) {

  fetch('../backend/empleados/obtener_operarios.php')
    .then(res => res.json())
    .then(data => {

      console.log("📦 data empleados:", data);
      console.log("🎯 nombreActual recibido:", nombreActual);

      const select = document.getElementById("selectEmpleado");
      select.innerHTML = "";

      data.forEach(emp => {

        const nombreCompleto = emp.nombres + " " + emp.Apellidos;

        const option = document.createElement("option");
        option.value = emp.id_empleado;
        option.textContent = nombreCompleto;

          console.log("Comparando:", {
            nombreActual,
            nombreCompleto
          });
        // ✅ SI ES EL MISMO EMPLEADO → LO SELECCIONA
        if (
          nombreActual &&
          nombreCompleto.trim().toLowerCase() === nombreActual.trim().toLowerCase()
        ) {
          option.selected = true;
        }

        select.appendChild(option);
      });

    })
    .catch(err => console.error(err));
}
document.getElementById("buscarEmpleado")?.addEventListener("input", function () {

  const filtro = this.value.toLowerCase();
  const select = document.getElementById("selectEmpleado");

  Array.from(select.options).forEach(option => {

    const texto = option.textContent.toLowerCase();

    if (texto.includes(filtro)) {
      option.style.display = "";
    } else {
      option.style.display = "none";
    }
  });
});

function confirmarReasignacion() {

  const nuevoEmpleado = document.getElementById("selectEmpleado").value;
  const motivo = document.getElementById("motivoReasignacion").value;

  const url = modo === "asignar"
    ? '../backend/asignacionesBack/asignar_tarea.php'
    : '../backend/asignacionesBack/reasignar_tarea.php';

if (modo === "reasignar" && (!nuevoEmpleado || !motivo)) {
  mostrarMensaje("Completa los campos");
  return;
}

if (modo === "asignar" && !nuevoEmpleado) {
  mostrarMensaje("Selecciona un empleado");
  return;
}

fetch(url, {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
   body: JSON.stringify(
modo === "asignar"
  ? {
      id_tarea: idTareaActual,
      nuevo_empleado: nuevoEmpleado,
      motivo: motivo // 🔥 AQUÍ
    }
  : {
      id_asignacion: idAsignacionActual,
      nuevo_empleado: nuevoEmpleado,
      motivo: motivo
    }
)
})
.then(res => res.json())
.then(data => {
  console.log("RESPUESTA:", data);

if (!data.success) {
  mostrarMensaje("❌ Error al asignar", "error");
  console.error(data);
  return;
}

mostrarMensaje(
  modo === "asignar"
    ? "✅ Tarea asignada correctamente"
    : "✅ Tarea reasignada correctamente"
);

  cerrarModalReasignar();
  cargarAsignacionesAdmin();
  cargarNoAsignadas();
})
.catch(err => console.error("ERROR:", err));
}

function cerrarModalReasignar() {
  document.getElementById("modalReasignar").style.display = "none";
}

