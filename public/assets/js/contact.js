// Formulario de contacto: ventanas de SweetAlert2 para el envío y su resultado.
// El formulario se envía de forma normal (con CSRF y validación en el servidor);
// aquí solo se muestra el estado. Si SweetAlert2 no carga, quedan los avisos de la página.
(() => {
    if (typeof window.Swal === 'undefined') return;

    // Mismos botones que el resto del sitio (sin estilos en línea).
    const popup = window.Swal.mixin({
        buttonsStyling: false,
        customClass: { confirmButton: 'btn', popup: 'swal-yd' },
        returnFocus: false,
    });

    // 1) Resultado del envío anterior (éxito, error o campos por revisar).
    const notice = document.querySelector('[data-swal]');
    if (notice) {
        notice.hidden = true;
        const icon = notice.dataset.swal;
        popup.fire({
            icon,
            title: notice.dataset.swalTitle,
            text: notice.textContent.trim(),
            confirmButtonText: notice.dataset.swalButton,
        }).then(() => {
            // Si faltan datos, llevar al primer campo marcado.
            const invalid = document.querySelector('.form [aria-invalid="true"]');
            if (invalid) {
                invalid.focus();
            } else if (icon !== 'success') {
                notice.hidden = false; // el error de envío queda visible como referencia
            }
        });
    }

    // 2) Mientras se envía: ventana de espera y botón desactivado (evita envíos dobles).
    const form = document.querySelector('form[data-sending-title]');
    if (!form) return;

    form.addEventListener('submit', () => {
        const button = form.querySelector('[type="submit"]');
        if (button) button.disabled = true;
        popup.fire({
            title: form.dataset.sendingTitle,
            text: form.dataset.sendingText,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => window.Swal.showLoading(),
        });
    });

    // Si el visitante regresa con el botón "atrás", la página puede venir de la caché del navegador
    // con la ventana de espera abierta: se cierra y se reactiva el botón.
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        window.Swal.close();
        const button = form.querySelector('[type="submit"]');
        if (button) button.disabled = false;
    });
})();
