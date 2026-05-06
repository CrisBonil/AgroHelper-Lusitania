document.addEventListener("DOMContentLoaded", () => {

    const datosEmpleado = document.getElementById("datos_empleado");
    const fotoEmpleado = document.getElementById("foto_empleado");
    const btnBuscar = document.getElementById("btnBuscarPersona");
    const inputBusqueda = document.getElementById("valorBusquedaMostrar");
    const btnEliminarEmpleado = document.getElementById("btnEliminar");
    const btnReactivarEmpleado = document.getElementById("btnActivar");

    let datosActuales = [];
    let idSeleccionado = null;

    fotoEmpleado.style.display = "none";


    // =============================
    // FUNCION BUSCAR EMPLEADO
    // =============================
    function buscarEmpleado() {

        const criterio = document.getElementById("criterioBusquedaMostrar").value;
        const valor = document.getElementById("valorBusquedaMostrar").value;
        const estado = document.getElementById("estado").value;


        if (valor.trim() === "") {
            datosEmpleado.innerHTML = "Ingrese un valor para buscar.";
            fotoEmpleado.style.display = "none";
            return;
        }

        fetch(`../backend/empleados/eliminar_empleados.php?criterio=${criterio}&valor=${valor}&estado=${estado}`)
            .then(respuesta => respuesta.json())
            .then(datos => {
                datosActuales = datos;

                datosEmpleado.innerHTML = "";

                if (!Array.isArray(datos)) {
                    datosEmpleado.innerHTML = "Error en la respuesta del servidor";
                    return;
                }

                if (datos.length === 0) {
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
    function activarClicks() {

        document.querySelectorAll(".resultado-nombre").forEach(nombre => {

            nombre.addEventListener("click", () => {

                const id = nombre.dataset.id;

                const empleado = datosActuales.find(e => e.id_empleado == id);

                idSeleccionado = empleado.id_empleado;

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
             if(empleado.estado == "activo"){       
                btnEliminar.style.display = "block";
             }  else {
                btnReactivarEmpleado.style.display ="block";
                btnEliminarEmpleado.style.display = "none";
             }    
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

        if (inputBusqueda.value.length >= 2) {
            buscarEmpleado();
        }

    });

    btnEliminarEmpleado.addEventListener("click", () => {
        console.log("CLICK detectado");
        if (!idSeleccionado) {
            alert("Selecciona un empleado primero");
            return;
            
        }
        console.log("ANTES DEL CONFIRM");
         if (!confirm("¿Seguro que deseas desactivar este empleado?")) {
            return;
        }

        
        const formData = new FormData();
        formData.append("id_empleado", String(idSeleccionado));
        formData.append("accion", "desactivar");

        console.log("ID que voy a enviar:", idSeleccionado);
for (let pair of formData.entries()) {
    console.log(pair[0] + ": " + pair[1]);
}
        fetch("../backend/empleados/eliminar_empleados.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                console.log("respuesta cruda:",data);
                 if (data.success) { 
                    alert(data.mensaje);
                     buscarEmpleado(); 
                    } else { 
                        alert("Error: " + data.mensaje); 
                    }
                })
            .catch(error => {
                console.error("Error en fetch:", error);
            });

    });
btnReactivarEmpleado.addEventListener("click", () => {

    if (!idSeleccionado) {
        alert("Selecciona un empleado primero");
        return;
    }

    if (!confirm("¿Seguro que deseas REACTIVAR este empleado?")) {
        return;
    }

    const formData = new FormData();
    formData.append("id_empleado", String(idSeleccionado));
    formData.append("accion", "reactivar");

    console.log("ID que voy a enviar:", idSeleccionado);

    fetch("../backend/empleados/eliminar_empleados.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log(data);
        if (data.success) {
            alert(data.mensaje);
            buscarEmpleado();
        } else {
            alert("Error: " + data.mensaje);
        }
    })
    .catch(error => {
        console.error("Error en fetch:", error);
    });

});


    document.getElementById("btnLogout").addEventListener("click", async () => {

    await fetch('/ProyectoAgroHelperLusitania/backend/loginBack/logout.php');

    window.location.href = '/ProyectoAgroHelperLusitania/index.php';
    });

    
});