document.addEventListener("DOMContentLoaded", async () => {
    console.log("archivo .js funcionando");

    const cuerpoTabla = document.getElementById("cuerpoTablaUsuarios");
    const btnGuardar = document.getElementById("btnGuardarUsuario");

    let usuariosGlobal = [];
    let usuarioSeleccionado = null; // global
    let filaSeleccionada = null;
    let modo = "crear";

    async function cargarEmpleados() {
        const respuesta =  await fetch("../backend/usuariosBack/obtener_empleados.php");
        const data = await respuesta.json();
        console.log("lo que pasa es:", data);
        
        const select = document.getElementById("empleadoSeleccionado");

        select.innerHTML = `<option value="">Seleccione</option>`;

        data.data.forEach(emp =>{
            select.innerHTML += `
            <option value="${emp.id_empleado}">
            ${emp.nombre} ${emp.apellido}
            </option>
            `;
        });

    }

    // =========================
    // CARGAR USUARIOS
    // =========================
    async function cargarUsuarios() {
             
        try{
            const respuesta= await fetch("../backend/usuariosBack/mostrar_usuarios.php");
            const data = await respuesta.json();
            usuariosGlobal = data.data;
        console.log("lo que esta pasando  es:",data);
        
        cuerpoTabla.innerHTML = "";

        usuariosGlobal = data.data;

        usuariosGlobal.forEach(user => {

            cuerpoTabla.innerHTML += `
                <tr class="${user.estado === "Inactivo" ? "usuario-inactivo" : ""}">
                    <td>${user.id_usuario}</td>
                    <td>${user.nombre_empleado} ${user.apellido}</td>
                    <td>${user.Username}</td>
                    <td>${user.estado}</td>
                    <td>${user.fecha_de_creacion}</td>
                    <td>
                        <button class="usuarios-btn usuarios-editar" data-id="${user.id_usuario}">Editar</button>
                        <button class="usuarios-btn usuarios-estado" data-id="${user.id_usuario}">
                            ${user.estado === "Activo" ? "Inactivar" : "Activar"}
                        </button>
                    </td>
                </tr>
            `;
            
        });
   
    } catch (error) {
        console.error("Error cargando usuarios:", error);
    }
}

async function editarUsuario() {

    if (!usuarioSeleccionado) {
        alert("Error: usuario no seleccionado");
        return;
    }

    const payload = {
        idUsuario: usuarioSeleccionado.id_usuario,
        idEmpleado: document.getElementById("empleadoSeleccionado").value,
        username: document.getElementById("usernameUsuario").value,
        estado: document.getElementById("estadoUsuario").value,
        password: document.getElementById("passwordUsuario").value
    };

    const resp = await fetch("../backend/usuariosBack/actualizar_usuario.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload)
    });

    const data = await resp.json();
    console.log("RESPUESTA CRUDA:", data);

    if (data.success) {
        mostrarMensaje("Usuario actualizado correctamente", "ok");
        console.log("log de editar el  usuario,  lo q ue ocurre es: ", data);
        
    } else {
        mostrarMensaje(data.message, "error");
    }
}

    // 🔥 IMPORTANTE: LLAMAR LA FUNCIÓN
    await cargarEmpleados();
    await cargarUsuarios();
    actualizarUI();


    function actualizarUI() {
    const btnGuardar = document.getElementById("btnGuardarUsuario");
    const btnCancelar = document.getElementById("btnCancelar");

    if (modo === "crear") {
        btnGuardar.textContent = "Guardar Usuario";
        btnCancelar.style.display = "none";
    } else {
        btnGuardar.textContent = "Actualizar Usuario";
        btnCancelar.style.display = "inline-block";
    }
}

function resetFormulario() {
    modo = "crear";
    usuarioSeleccionado = null;

    document.getElementById("formUsuarios").reset();

    if (filaSeleccionada) {
        filaSeleccionada.classList.remove("fila-seleccionada");
        filaSeleccionada = null;
    }

    actualizarUI();
}

async  function crearUsuario() {
    const payload = {
        idEmpleado: document.getElementById("empleadoSeleccionado").value,
        username: document.getElementById("usernameUsuario").value,
        password: document.getElementById("passwordUsuario").value,
        estado: document.getElementById("estadoUsuario").value
    };
    if (!payload.idEmpleado || !payload.username || !payload.password) {
        mostrarMensaje("Todos los campos son obligatorios", "error");
        return;
    }
    const resp =  await fetch("../backend/usuariosBack/crear_usuarios.php",{
    method:  "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify(payload)
});
const data =  await  resp.json();
    console.log("RESPUESTA CRUDA:", data);
if (data.success) {
    console.log("respuesta crear:", data);
    mostrarMensaje("Usuario creado correctamente", "Ok");
} else {
    mostrarMensaje(data.message, "error")

    
}
await cargarUsuarios();
resetFormulario();
}



cuerpoTabla.addEventListener("click", function(e) {
    if (e.target.classList.contains("usuarios-editar")) {

    const id = e.target.getAttribute("data-id");
    usuarioSeleccionado = usuariosGlobal.find(user => user.id_usuario == id);

    modo = "editar";

    // llenar formulario
    document.getElementById("empleadoSeleccionado").value = usuarioSeleccionado.id_empleado;
    document.getElementById("usernameUsuario").value = usuarioSeleccionado.Username;
    document.getElementById("estadoUsuario").value = usuarioSeleccionado.estado;
    document.getElementById("passwordUsuario").value = "";

    // UI
    actualizarUI();

    // selección visual
    const fila = e.target.closest("tr");

    if (filaSeleccionada) {
        filaSeleccionada.classList.remove("fila-seleccionada");
    }

    fila.classList.add("fila-seleccionada");
    filaSeleccionada = fila;
}if (e.target.classList.contains("usuarios-estado")) {

    const boton = e.target;

    if (boton.disabled) return; // evita doble click

    boton.disabled = true;
    boton.textContent = "Procesando...";

    const id = boton.getAttribute("data-id");

    solicitarCambioEstado(id, boton);
}
});

function solicitarCambioEstado(idUsuario, boton) {
    abrirConfirmacion("¿Seguro que deseas cambiar el estado del usuario?", async () => {
        await cambiarEstadoUsuario(idUsuario, boton);
    });
}

  async function cambiarEstadoUsuario(idUsuario, boton) {

    const resp = await fetch("../backend/usuariosBack/cambiar_estado_usuario.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ idUsuario })
    });

    const data = await resp.json();

    if (data.success) {
        mostrarMensaje("Estado actualizado correctamente", "ok");
        await cargarUsuarios();
    } else {
        mostrarMensaje(data.message, "error");
    }
     boton.disabled = false;
    boton.textContent = "Actualizar";
}

    document.getElementById("formUsuarios").addEventListener("submit", async (e) => {
    e.preventDefault();
    btnGuardar.disabled = false;
    btnGuardar.textContent = modo === "editar" ? "Actualizar Usuario" : "Guardar Usuario";
    console.log("submit detectado");
   if (modo === "editar") {
        await editarUsuario();
            
} else {
  await crearUsuario();
}
await cargarUsuarios();
        resetFormulario();
});

function mostrarMensaje(texto, tipo) {
    const contenedor = document.getElementById("mensajesUsuarios");

    contenedor.innerHTML = `
        <div class="${tipo === "ok" ? "mensaje-ok" : "mensaje-error"}">
            ${texto}
        </div>
    `;

    setTimeout(() => {
        contenedor.innerHTML = "";
    }, 5000);
}

document.getElementById("btnCancelar").addEventListener("click", resetFormulario);

    });

