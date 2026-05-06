let accionConfirmada = null;

function abrirConfirmacion(mensaje, callback) {
    const modal = document.getElementById("modalConfirmacion");
    const texto = document.getElementById("textoConfirmacion");

    texto.textContent = mensaje;
    modal.style.display = "flex";

    accionConfirmada = callback;
}

document.addEventListener("DOMContentLoaded", () => {

    const btnConfirmar = document.getElementById("btnConfirmarModal");
    const btnCancelar = document.getElementById("btnCancelarModal");
    const modal = document.getElementById("modalConfirmacion");

    if (btnConfirmar) {
        btnConfirmar.addEventListener("click", () => {
            if (accionConfirmada) {
                accionConfirmada();
            }
            modal.style.display = "none";
        });
    }

    if (btnCancelar) {
        btnCancelar.addEventListener("click", () => {
            modal.style.display = "none";
            accionConfirmada = null;
        });
    }

});