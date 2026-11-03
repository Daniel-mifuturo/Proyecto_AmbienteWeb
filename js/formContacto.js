document.getElementById("formContacto").addEventListener("submit", function(event) {
    event.preventDefault();

    const nombre = document.getElementById("nombre").value.trim();
    const email = document.getElementById("email").value.trim();
    const fecha = document.getElementById("fecha").value;

    const mensajeError = document.getElementById("mensajeError");

    mensajeError.textContent = "";

    if (nombre === "" || email === "" || fecha === "") {
        mensajeError.textContent = "Todos los campos son obligatorios.";
        return;
    }

    const patronCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!patronCorreo.test(email)) {
        mensajeError.textContent = "Ingrese un correo electrónico válido.";
        return;
    }

    const fechaSeleccionada = new Date(fecha);
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);

    if (fechaSeleccionada < hoy) {
        mensajeError.textContent = "La fecha seleccionada no puede ser anterior a hoy.";
        return;
    }

    // Si todo es correcto
    window.location.href = "gracias.html";
});