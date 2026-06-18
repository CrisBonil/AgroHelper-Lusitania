
console.log("🔥 solicitudesEvidenciaOperario cargado");
const vistasLocales = new Set();
let hayNotificacionesPendientes = false;

async function cargarSesion() {
    const res = await fetch("/ProyectoAgroHelperLusitania/backend/auth/sesion.php", {
        credentials: "include"
    });
    window.SESION = await res.json();
}

// 🔊 NUEVO: control de audio
let audioDesbloqueado = false;


document.addEventListener("DOMContentLoaded", () => {

    console.log("DOM READY - creando gate");

    crearAudioGate();

    cargarSesion().then(() => {


        cargarSolicitudes();

        if (!window._solicitudesInterval) {
            window._solicitudesInterval = setInterval(() => {
                cargarSolicitudes();
            }, 3000);
        }

    });

});   ///fin del dom

function crearAudioGate() {

    audioDesbloqueado = false; // siempre bloqueado al entrar

    const gate = document.createElement("div");

    gate.id = "audioGate";
    gate.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.95);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        z-index: 99999;
        cursor: pointer;
        text-align: center;
        padding: 20px;
    `;

    gate.innerHTML = "🔊 Toca la pantalla para activar notificaciones";



gate.addEventListener("click", async () => {

    const sonido = document.getElementById("sonidoNotificacion");

    if (!sonido) return;

    try {

        await sonido.play();

        sonido.pause();
        sonido.currentTime = 0;

        audioDesbloqueado = true;
        if (window._cantidadSolicitudesAnterior > 0) {
            reproducirNotificacion();
        }

        gate.remove();

        console.log("🔓 Audio desbloqueado");

    } catch (err) {

        console.error(err);
    }
});

    document.body.appendChild(gate);
}



function reproducirNotificacion() {

    if (!audioDesbloqueado) return;

    const sonido = document.getElementById("sonidoNotificacion");

    if (!sonido) return;

    sonido.currentTime = 0;

    sonido.play()
        .catch(err => console.log("Error sonido:", err));
}


async function cargarSolicitudes() {

    const idEmpleado = window.SESION?.idEmpleado;

if (!idEmpleado) {
    console.log("❌ No hay sesión activa");
    return;
}

    const formData = new FormData();
    formData.append("idEmpleado", idEmpleado);

    const res = await fetch(
        "/ProyectoAgroHelperLusitania/backend/asignacionesBack/obtener_solicitudes_evidencia_operario.php",
        { method: "POST", body: formData }
    );

    // 👇 AQUÍ se crea data
    const data = await res.json();

    console.log("📢 SOLICITUDES:", data);

    // 👇 DESPUÉS de esto puedes usarla
    if (data.success && Array.isArray(data.data)) {


        if (data.data.length > 0 && !window._vistoRegistrado) {

    window._vistoRegistrado = true;

    registrarAccesoModulo();
}
        const hayNotificaciones = data.data.length > 0;
        window._hayNotificaciones = hayNotificaciones;

const idsActuales = data.data.map(s => s.id_solicitud);

const cantidadActual = idsActuales.length;

const cantidadAnterior = window._cantidadSolicitudesAnterior || 0;

// 🔔 SOLO si aumentaron las solicitudes
if (
    cantidadActual > cantidadAnterior &&
    audioDesbloqueado
) {
    reproducirNotificacion();
}

// guardar nueva cantidad
window._cantidadSolicitudesAnterior = cantidadActual;

renderSolicitudes(data.data);
    }
}

function renderSolicitudes(solicitudes) {

    const contenedor = document.getElementById("alertasEvidencia");
    if (!contenedor) return;

    contenedor.innerHTML = "";

    solicitudes.forEach(sol => {

        if (sol.fecha_reactivacion &&
            new Date(sol.fecha_reactivacion).getTime() > Date.now()) {
            return;
        }

        // 🔴 ESTE ES EL CORRECTO LUGAR
        if (sol.estado === "Vista") return;

        let botones = `
           <button onclick="irATareaDesdeSolicitud(
                ${sol.id_solicitud},
                ${sol.Id_Asignacion},
                '${sol.Estado_Asignacion}'
            )">
                Enviar
            </button>
        `;

        if (!estaPospuesto(sol.id_solicitud)) {
            botones += `
                <button onclick="posponer(${sol.id_solicitud})">Posponer 5 min</button>
            `;
        }

        const div = document.createElement("div");
        div.className = "alerta-evidencia";

        div.innerHTML = `
            🔴 Solicitud de evidencia<br>
            📌 ${sol.nombre_tarea}<br>
            📝 ${sol.Descripcion || ""}<br>
            <small>${sol.fecha_solicitud}</small>
            <br><br>
            ${botones}
        `;

        contenedor.appendChild(div);
    });
}


const pospuestos = new Map();

function estaPospuesto(id) {
    const expira = pospuestos.get(id);
    if (!expira) return false;

    if (Date.now() > expira) {
        pospuestos.delete(id);
        return false;
    }

    return true;
}


async function posponer(idSolicitud) {

    const formData = new FormData();
    formData.append("idSolicitud", idSolicitud);
    formData.append("accion", "posponer");

    await fetch("/ProyectoAgroHelperLusitania/backend/asignacionesBack/marcar_vista.php", {
        method: "POST",
        body: formData
    });

    cargarSolicitudes();
}

async function marcarVista(idSolicitud) {

    const formData = new FormData();
    formData.append("idSolicitud", idSolicitud);
    formData.append("accion", "vista");

    await fetch("/ProyectoAgroHelperLusitania/backend/asignacionesBack/marcar_vista.php", {
        method: "POST",
        body: formData
    });

    cargarSolicitudes();
}
async function irATareaDesdeSolicitud(idSolicitud, idAsignacion, estado) {

    // 1. marcar vista
    const formData = new FormData();

    formData.append("idSolicitud", idSolicitud);
    formData.append("accion", "vista");

    await fetch(
        "/ProyectoAgroHelperLusitania/backend/asignacionesBack/marcar_vista.php",
        {
            method: "POST",
            body: formData
        }
    );
 

    // 2. quitar notificación
    cargarSolicitudes();

    // 3. buscar fila correcta
    const filas = document.querySelectorAll(".fila-tarea");

    let filaEncontrada = null;

    filas.forEach(fila => {

        const onclick = fila.getAttribute("onclick");

        if (onclick && onclick.includes(`seleccionarTarea(${idAsignacion}`)) {
            filaEncontrada = fila;
        }
    });

    // 4. activar tarea automáticamente
    if (filaEncontrada) {

        seleccionarTarea(
            idAsignacion,
            estado,
            filaEncontrada
        );

        // opcional → mover pantalla hacia la fila
        filaEncontrada.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });

    } else {

        console.warn("❌ No se encontró la fila de la tarea");
    }
}

async function registrarAccesoModulo() {

    console.log("🔥 EJECUTANDO REGISTRO ACCESO");

    const idEmpleado = window.SESION?.idEmpleado;

    console.log("ID EMPLEADO:", idEmpleado);

    if (!idEmpleado) {
        console.log("❌ no hay idEmpleado");
        return;
    }

    try {

        console.log("📡 enviando fetch");

        await fetch(
            "/ProyectoAgroHelperLusitania/backend/logs/registrar_acceso.php",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    idEmpleado: idEmpleado,
                    modulo: "solicitudes_evidencia"
                })
            }
        );

        console.log("✅ fetch ejecutado");

    } catch (error) {

        console.error("💥 ERROR FETCH:", error);
    }
}