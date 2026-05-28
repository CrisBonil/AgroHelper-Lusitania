    let audioDesbloqueado = false;
    
    
    let notificacionesAnteriores = 0;

async function revisarEvidencia(idAsignacion, idNotificacion) {

    console.log("📌 Revisando:", idAsignacion);

    const indice = asignacionesGlobal.findIndex(
        a => a.id_Asignacion == idAsignacion
    );

    if (indice === -1) {

        console.warn("❌ No existe la asignación");
        return;
    }

    // =========================================
    // CALCULAR PAGINA
    // =========================================
    paginaActual = Math.floor(indice / 25) + 1;

    // =========================================
    // CARGAR PAGINA
    // =========================================
    cargarPagina(paginaActual);

    // =========================================
    // ESPERAR RENDER
    // =========================================
    setTimeout(async () => {

        // =========================================
        // BUSCAR FILA
        // =========================================
        const fila = document.querySelector(
            `#tablaMisTareasBody tr[data-id="${idAsignacion}"]`
        );

        if (!fila) {

            console.warn("❌ No se encontró la fila");
            return;
        }

        // =========================================
        // CLICK REAL
        // =========================================
        fila.click();

        // =========================================
        // SCROLL
        // =========================================
        setTimeout(() => {

            const panel = document.getElementById("panelContenido");

            if (!panel) return;

            const y =
                panel.getBoundingClientRect().top
                + window.scrollY
                + 250;

            window.scrollTo({
                top: y,
                behavior: "smooth"
            });

        }, 300);

        // =========================================
        // MARCAR NOTIFICACION
        // =========================================
        await marcarNotificacionVista(idNotificacion);

        // =========================================
        // RECARGAR NOTIFICACIONES
        // =========================================
        cargarSolicitudes();

    }, 500);
}


console.log("🔥 notificacionesAdminEvidencia cargado");

document.addEventListener("DOMContentLoaded", () => {

crearAudioGate();

    cargarSolicitudes();

    if (!window._notiAdminInterval) {

        window._notiAdminInterval = setInterval(() => {

            cargarSolicitudes();

        }, 3000);
    }
});

async function cargarSolicitudes() {

    try {

        const res = await fetch(
            "/ProyectoAgroHelperLusitania/backend/asignacionesBack/obtener_notificaciones_admin.php"
        );

        const data = await res.json();

        console.log("📢 NOTIFICACIONES ADMIN:", data);

        // 👇 validar data
        if (data.success && Array.isArray(data.data)) {

            const hayNotificaciones = data.data.length > 0;

            window._hayNotificacionesAdmin = hayNotificaciones;

            // 👇 obtener ids
            const idsActuales = data.data.map(n => n.id_notificacion);

            // 👇 cantidad actual
            const cantidadActual = idsActuales.length;

            // 👇 cantidad anterior
            const cantidadAnterior =
                window._cantidadSolicitudesAdminAnterior || 0;

            // 🔔 SOLO si aumentaron
            if (
                cantidadActual > cantidadAnterior &&
                audioDesbloqueado
            ) {
                reproducirNotificacion();
            }

            // 👇 guardar nueva cantidad
            window._cantidadSolicitudesAdminAnterior =
                cantidadActual;

            // 👇 renderizar
            renderNotificacionesAdmin(data.data);
        }

    } catch (error) {

        console.error(error);
    }
}

function renderNotificacionesAdmin(notificaciones) {

    const contenedor = document.getElementById("contenedorNotificacionesAdmin");

    contenedor.innerHTML = "";

    notificaciones.forEach(notificacion => {

        const div = document.createElement("div");

        div.className = "notificacion-admin";

        div.innerHTML = `
    <div class="contenido-notificacion-admin">

        <div class="texto-notificacion-admin">
            📎 Evidencia recibida<br>

            <strong>
                ${notificacion.nombre_tarea}
            </strong>
        </div>

        <div class="acciones-notificacion-admin">

            <button
                class="btn-revisar-noti"
                onclick="revisarEvidencia(
                    ${notificacion.id_asignacion},
                    ${notificacion.id_notificacion}
                )"
            >
                Revisar
            </button>

        </div>

    </div>
`;

        contenedor.appendChild(div);
    });
}


async function marcarNotificacionVista(idNotificacion) {

    try {

        await fetch(
            "/ProyectoAgroHelperLusitania/backend/asignacionesBack/marcar_notificacion_admin.php",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    id_notificacion: idNotificacion
                })
            }
        );

    } catch (error) {

        console.error(error);
    }
}



function activarAudio() {

    const sonido = document.getElementById("audioNotificacionAdmin");

    if (!sonido) return;

    sonido.play()
        .then(() => {

            sonido.pause();
            sonido.currentTime = 0;

            audioHabilitado = true;

            console.log("🔊 Audio habilitado");

        })
        .catch(err => {

            console.warn("No se pudo habilitar audio:", err);
        });
}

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

    const sonido = document.getElementById("audioNotificacionAdmin");

    if (!sonido) return;

    try {

        await sonido.play();

        sonido.pause();
        sonido.currentTime = 0;

        audioDesbloqueado = true;
if (window._cantidadSolicitudesAdminAnterior > 0) {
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

    const sonido = document.getElementById("audioNotificacionAdmin");

    if (!sonido) return;

    sonido.currentTime = 0;

    sonido.play()
        .catch(err => console.log("Error sonido:", err));
}