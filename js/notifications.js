function showMessage(text, type = "error") {
    const old = document.querySelector(".custom-msg");
    if (old) old.remove();

    const msg = document.createElement("div");
    msg.className = `custom-msg ${type}`;
    msg.innerText = text;

    document.body.appendChild(msg);

    setTimeout(() => {
        msg.classList.add("show");
    }, 50);

    setTimeout(() => {
        msg.classList.remove("show");
        setTimeout(() => msg.remove(), 700);
    }, 3000);
}

