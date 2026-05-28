function obtenerFechaHoy() {
  const d = new Date();
  return `${d.getFullYear()}-${
    String(d.getMonth() + 1).padStart(2, '0')
  }-${
    String(d.getDate()).padStart(2, '0')
  }`;
}

function estadoFecha(fechaLimite) {
  const hoy = obtenerFechaHoy();

  if (fechaLimite < hoy) return "🔴 Ya Vencida";
  if (fechaLimite === hoy) return "🟡 Vence Hoy";
  return "🟢 Próxima a Vencer";
}

function normalizarEstado(tarea) {
    let estado = tarea.Estado_Asignacion || tarea.Estado;

    if (estado === "Asignada") {
        return "Pendiente";
    }

    return estado;
}

document.addEventListener("DOMContentLoaded", () => {
    cargarTareas();
    


function formatearFecha(fechaSQL) {
  if (!fechaSQL) return "";

  const fecha = new Date(fechaSQL.replace(" ", "T"));

  return fecha.toLocaleString("es-CO", {
    dateStyle: "medium",
    timeStyle: "short"
  });
}

function compararFechas(fecha1, fecha2) {
  // ambas en formato YYYY-MM-DD
  return fecha1 === fecha2;
}

    const btnHistorial = document.getElementById("btnToggleHistorial");
    const inputFecha = document.getElementById("filtroFechaMisTareas");


    btnHistorial.addEventListener("click", () => {
        mostrarHistorial = !mostrarHistorial;

        btnHistorial.textContent = mostrarHistorial 
            ? "Ver solo hoy" 
            : "Ver historial completo";

        cargarTareas();
    });

    // 🔥 AQUÍ VA ESTE BOTON VER PENDIENTES
    document.getElementById("btnVerPendientes").addEventListener("click", () => {
        filtroEstado = "Pendiente";
        document.getElementById("filtroEstadoMisTareas").value = "Pendiente";
        cargarTareas();
    });

document.getElementById("btnVerTodasTareas").addEventListener("click",() => {
    
    filtroEstado = "";
    filtroFecha = "";
    mostrarHistorial = true;

    document.getElementById("filtroEstadoMisTareas").value = "";
    document.getElementById("filtroFechaMisTareas").value = "";

    cargarTareas();
});
    // 🔥 Y EL SELECT TAMBIÉN
    const selectEstado = document.getElementById("filtroEstadoMisTareas");

    selectEstado.addEventListener("change", () => {
        filtroEstado = selectEstado.value;
         console.log("Nuevo filtro:", filtroEstado);
        cargarTareas();
    });

    
inputFecha.addEventListener("change", () => {
    filtroFecha = inputFecha.value;
    cargarTareas();
});
});


let mostrarHistorial = false;
let filtroEstado = "";
let filtroFecha = "";

function cargarTareas() {

    const url = mostrarHistorial
        ? "http://localhost/ProyectoAgroHelperLusitania/backend/asignacionesBack/obtener_tareas_operario.php?historial=1"
        : "http://localhost/ProyectoAgroHelperLusitania/backend/asignacionesBack/obtener_tareas_operario.php";

    fetch(url)
        .then(response => response.json())
        .then(data => {

            console.log("Tareas:", data);

            let tareasFiltradas = data;

            // 🔥 SOLO ACTIVAS (vista normal)
            if (!mostrarHistorial && filtroFecha === "") {
                tareasFiltradas = tareasFiltradas.filter(t => {
                    const estado = normalizarEstado(t);

                    return estado === "Pendiente" ||
                           estado === "En Progreso";
                });
            }

            // 🔥 FECHA
            if (filtroFecha !== "") {
                tareasFiltradas = tareasFiltradas.filter(
                    t => t.Fecha_Limite === filtroFecha
                );
            }

            // 🔥 ESTADO
            if (filtroEstado !== "") {
                tareasFiltradas = tareasFiltradas.filter(t => {
                    const estado = normalizarEstado(t);
                    return estado === filtroEstado;
                });
            }

            console.log("Después de filtrar:", tareasFiltradas);

            renderizarTareas(tareasFiltradas);
            actualizarContadores(tareasFiltradas);
        })
        .catch(error => {
            console.error("Error:", error);
        });


function renderizarTareas(tareas) {

    const tbody = document.getElementById("tablaMisTareasBody");
    tbody.innerHTML = "";
    


    tareas.forEach(tarea => {
        const estadoReal = tarea.Estado_Asignacion || tarea.Estado;

        const fila = `
      <tr class="fila-tarea" onclick="seleccionarTarea(${tarea.id_Asignacion}, '${estadoReal}', this)">
            
            <td>${tarea.id_Tarea}</td>
            
            <td>
                <strong>${tarea.nombre_tarea}</strong><br>
            </td>

                <td>
                <div class="descripcion-corta">
                    ${tarea.Descripcion}
                </div>

                <button 
                    class="pestañas-small"
                    onclick="verDescripcion('${tarea.Descripcion.replace(/'/g, "\\'")}')"
                >
                    Ver
                </button>
                </td>
                            
            <td>
            <span class="estado estado-${estadoReal.replace(" ", "-")}">
                ${estadoReal}
            </span>
            </td>
                
            <td>${tarea.Fecha_Limite}</td>

            <td>${estadoFecha(tarea.Fecha_Limite)}</td>

            <td>
                <span class="prioridad prioridad-${tarea.Prioridad?.toLowerCase()}">
                    ${tarea.Prioridad || 'Media'}
                </span>
            </td>

            <td>
                ${tarea.imagen 
                    ? `<img 
                        src="/ProyectoAgroHelperLusitania/uploads/peticionTareas/${tarea.imagen}"
                        width="60"
                        onclick="verImagenGrande('${tarea.imagen}')"
                        onerror="this.src='/ProyectoAgroHelperLusitania/uploads/peticionTareas/tareaSinImagenes.png'"
                    >`
                    : 'Sin imagen'}
            </td>

            <td>
                ${obtenerBotonEstado(tarea)}
            </td>
        </tr>
        `;

        tbody.innerHTML += fila;
    })
    if (tareas.length === 0) {
    tbody.innerHTML = `
        <tr>
            <td colspan="8" style="text-align:center;">
                No hay tareas con este filtro
            </td>
        </tr>
    `;
    return;
}
}
function obtenerBotonEstado(tarea) {
    const estadoReal = normalizarEstado(tarea);

    // tarea recién asignada
    if (estadoReal === "Pendiente") {
        return `<button onclick="cambiarEstado(${tarea.id_Asignacion}, 'En Progreso')" class="pestañas-small">Iniciar</button>`;
    }

    // tarea iniciada
    if (estadoReal === "En Progreso") {
        return `<button onclick="cambiarEstado(${tarea.id_Asignacion}, 'Completada')" class="pestañas-small">Completar</button>`;
    }

    // completada
    if (estadoReal === "Completada") {
        return `<span>✔</span>`;
    }

    // cancelada
    if (estadoReal === "Cancelada") {
        return `<span>✖</span>`;
    }

    return ``;
}
function actualizarContadores(tareas) {

    let pendientes = 0;
    let enProgreso = 0;
    let completadas = 0; 
    let canceladas = 0;

    tareas.forEach(tarea => {

       const estado = normalizarEstado(tarea);

        if (estado === "Pendiente") pendientes++;
        if (estado === "En Progreso") enProgreso++;
        if (estado === "Completada") completadas++;
        if (estado === "Cancelada") canceladas++;
    });

    document.getElementById("resumenPendientes").textContent = pendientes;
    document.getElementById("resumenEnProgreso").textContent = enProgreso;
    document.getElementById("resumenCompletadas").textContent = completadas;

    // 🔥 NUEVO
    const canceladasEl = document.getElementById("resumenCanceladas");
    if (canceladasEl) {
        canceladasEl.textContent = canceladas;
    }
}



}; // fin  del DOM

function verDescripcion(texto) {

    const modal = document.getElementById("modalDescripcion");
    const contenido = document.getElementById("contenidoDescripcion");

    contenido.textContent = texto;

    modal.style.display = "block";
}

function cerrarModalDescripcion() {
    document.getElementById("modalDescripcion").style.display = "none";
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

   function verImagenGrande(nombreImagen) {
    const modal = document.getElementById("modalImagen");
    const img = document.getElementById("imagenGrande");

    img.src = `/ProyectoAgroHelperLusitania/uploads/peticionTareas/${nombreImagen}`;
    modal.style.display = "block";
}

function cerrarModal() {
    document.getElementById("modalImagen").style.display = "none";
}

function cambiarEstado(idAsignacion, nuevoEstado) {

    if (!confirm(`¿Seguro que deseas cambiar el estado a "${nuevoEstado}"?`)) {
        return;
    }

    fetch("http://localhost/ProyectoAgroHelperLusitania/backend/asignacionesBack/actualizar_estado_tarea.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id_asignacion: idAsignacion,
            estado: nuevoEstado
        })
    })
    .then(res => res.json())
    .then(data => {
        console.log(data);

        if (!data.success) {
            alert("❌ " + data.mensaje);
            return;
        }

        showMessage("✅ Estado actualizado correctamente", "success");
        cargarTareas();
    })
    .catch(error => {
        console.error(error);
        showMessage("❌ Error al actualizar estado","error");
    });
}

function seleccionarTarea(idAsignacion, estado, fila) {
       console.log("ASIGNACION CLICKED:", idAsignacion);

    // 🔥 quitar selección anterior
    document.querySelectorAll(".fila-tarea").forEach(f => {
        f.classList.remove("fila-activa");
    });

    // 🔥 activar nueva
    fila.classList.add("fila-activa");

    // lo que ya tenías
    document.getElementById("tareaReporteId").value = idAsignacion;
    document.getElementById("estadoReporteTarea").value = estado;

    cargarEvidencias();
    cargarMensajeAdmin(idAsignacion);
}

document.getElementById("btnEnviarReporteTarea")
.addEventListener("click", function () {

    const idAsignacion =
        document.getElementById("tareaReporteId").value;

    const estado =
        document.getElementById("estadoReporteTarea").value;

    const descripcion =
        document.getElementById("descripcionReporteTarea").value;

    const archivo =
        document.getElementById("archivoEvidenciaTarea").files[0];

    // =========================================
    // VALIDACIONES
    // =========================================

    if (!idAsignacion) {

        showMessage(
            "Debes seleccionar una tarea primero",
            "warning"
        );

        return;
    }

    if (
        estado === "Completada" ||
        estado === "Cancelada"
    ) {

        showMessage(
            "Esta tarea ya fue cerrada",
            "warning"
        );

        return;
    }

    if (!descripcion.trim()) {

        showMessage(
            "Debes escribir una descripción",
            "warning"
        );

        return;
    }

    // 🔥 NUEVA VALIDACIÓN
    if (!archivo) {

        showMessage(
            "Debes incluir una foto de evidencia",
            "warning"
        );

        return;
    }

    // =========================================
    // FORM DATA
    // =========================================

    const formData = new FormData();

    formData.append("id_asignacion", idAsignacion);
    formData.append("estado", estado);
    formData.append("descripcion", descripcion);
    formData.append("archivo", archivo);

    // =========================================
    // FETCH
    // =========================================

    fetch(
        "http://localhost/ProyectoAgroHelperLusitania/backend/asignacionesBack/guardar_reporte.php",
        {
            method: "POST",
            body: formData
        }
    )
    .then(res => res.json())

    .then(data => {

        console.log(data);

        if (data.success) {

            showMessage(
                "📎 Evidencia enviada correctamente",
                "success"
            );

            document.getElementById(
                "descripcionReporteTarea"
            ).value = "";

            document.getElementById(
                "archivoEvidenciaTarea"
            ).value = "";

            cargarEvidencias();

        } else {

            showMessage(
                data.mensaje || "No se pudo enviar",
                "error"
            );
        }
    })

    .catch(err => {

        console.error(err);

        showMessage(
            "Error del servidor",
            "error"
        );
    });
});

function cargarEvidencias() {

    const idAsignacion = document.getElementById("tareaReporteId").value;

    if (!idAsignacion) {
        console.warn("No hay id de asignación");
        return;
    }

    fetch(`http://localhost/ProyectoAgroHelperLusitania/backend/asignacionesBack/obtener_evidencias.php?id_asignacion=${idAsignacion}`)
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
        <img src="/ProyectoAgroHelperLusitania/uploads/evidencias/${ev.Ruta_Archivo}" class="img-evidencia">

        <div class="info-evidencia">
            <p>${ev.Descripcion}</p>
            <small>${ev.Fecha_Subida}</small>
        </div>
    </div>
`;

        contenedor.appendChild(div);
    });
}

let escala = 1;

const imagen = document.getElementById("imagenGrande");

if (imagen) {

imagen.addEventListener("click", function() {

    if (escala === 1) {
        escala = 2; // zoom
    } else {
        escala = 1; // volver a normal
    }

    this.style.transform = `scale(${escala})`;
});

    imagen.addEventListener("wheel", function(e) {
        e.preventDefault();

        if (e.deltaY < 0) {
            escala += 0.1;
        } else {
            escala -= 0.1;
            if (escala < 1) escala = 1;
        }

        this.style.transform = `scale(${escala})`;
    });
}


function cargarMensajeAdmin(idAsignacion) {

    if (!idAsignacion) {
        console.warn("No hay idAsignacion");
        return;
    }

    fetch(`http://localhost/ProyectoAgroHelperLusitania/backend/asignacionesBack/obtener_historial.php?id_asignacion=${idAsignacion}`)
    .then(res => res.text()) // 🔥 usamos text primero
    .then(texto => {

        // 🔍 DEBUG
        console.log("RESPUESTA HISTORIAL:", texto);

        let historial;

        try {
            historial = JSON.parse(texto);
        } catch (e) {
            console.error("No es JSON válido:", texto);
            return;
        }

        // 🔒 VALIDACIÓN
        if (!Array.isArray(historial)) {
            console.warn("Historial no es array:", historial);
            return;
        }

        const contMensaje = document.getElementById("mensajeAdminOperario");

        const mensajeAdmin = historial.find(h => 
            h.accion === "Asignada" && h.motivo
        );

        if (mensajeAdmin) {
            contMensaje.style.display = "block";
            contMensaje.innerHTML = `
                📢 Mensaje del administrador:
                <br>
                <small>"${mensajeAdmin.motivo}"</small>
            `;
        } else {
            contMensaje.style.display = "none";
        }

            })
            .catch(err => console.error("ERROR FETCH:", err));
        }

function mostrarMensaje(texto, tipo = "ok") {
  const div = document.createElement("div");
  div.className = `toast ${tipo}`;
  div.textContent = texto;

  document.body.appendChild(div);

  setTimeout(() => {
    div.remove();
  }, 3000);
}
typeof mostrarMensaje;
