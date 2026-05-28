console.log("🔥 solicitarEvidenciasAdmin cargado");

document.addEventListener("DOMContentLoaded", () => {

    console.log("✅ DOM listo en solicitarEvidenciasAdmin");

    const btnEvidencia = document.getElementById("btnSolicitarEvidencia");

    console.log("Botón encontrado:", btnEvidencia);

    if (!btnEvidencia) return;

    btnEvidencia.addEventListener("click", async () => {

        const input = document.getElementById("idAsignacion");

        console.log("Elemento encontrado:", input);
        console.log("Valor encontrado:", input?.value);
        console.log("Cantidad de idAsignacion:", document.querySelectorAll("#idAsignacion").length);

        const idAsignacion = input?.value;

        console.log("ID capturado:", idAsignacion);

        if (!idAsignacion) {

            showMessage("❌ No hay asignación seleccionada", "error");
            return;
        }

        const formData = new FormData();
        formData.append("idAsignacion", idAsignacion);

        for (let [k, v] of formData.entries()) {
            console.log(k, v);
        }

        try {

            btnEvidencia.disabled = true;
            showMessage("🔥 test admin", "success");
            const respuesta = await fetch(
                "/ProyectoAgroHelperLusitania/backend/asignacionesBack/solicitar_evidencia.php",
                {
                    method: "POST",
                    body: formData
                }
            );

            const data = await respuesta.json();

            console.log("RESPUESTA PHP:", data);

            if (data.success) {

                showMessage("📢 Solicitud enviada correctamente", "success");

            } else {

                showMessage("❌ " + data.mensaje, "error");
            }

        } catch (error) {

            console.error("Error:", error);

            showMessage("❌ Error de conexión", "error");

        } finally {

            btnEvidencia.disabled = false;
        }
    });
});