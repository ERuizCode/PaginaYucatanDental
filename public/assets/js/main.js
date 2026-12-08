// Menú móvil, encabezado fijo y carrusel de testimonios.
(() => {
    const header = document.getElementById('site-header');
    const toggle = document.querySelector('.nav-toggle');

    if (toggle) {
        toggle.addEventListener('click', () => {
            const open = header.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    const onScroll = () => header.classList.toggle('is-stuck', window.scrollY > 40);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Servicios: en pantallas angostas solo se ven los títulos y se abren al tocarlos;
    // en pantallas anchas siempre están abiertos (el título no es un botón).
    const collapsible = document.querySelectorAll('[data-collapse-mobile]');
    if (collapsible.length) {
        const narrow = window.matchMedia('(max-width: 900px)');
        const openFromHash = () => {
            const target = location.hash ? document.getElementById(decodeURIComponent(location.hash.slice(1))) : null;
            const details = target && target.querySelector('[data-collapse-mobile]');
            if (details) details.open = true;
        };
        const sync = () => {
            collapsible.forEach((details) => {
                details.open = !narrow.matches;
                details.querySelector('summary').tabIndex = narrow.matches ? 0 : -1;
            });
            if (narrow.matches) openFromHash();
        };
        collapsible.forEach((details) => {
            details.querySelector('summary').addEventListener('click', (e) => {
                if (!narrow.matches) e.preventDefault();
            });
        });
        narrow.addEventListener('change', sync);
        window.addEventListener('hashchange', openFromHash);
        sync();
    }

    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const track = slider.querySelector('[data-slider-track]');
        const step = () => {
            const item = track.firstElementChild;
            return item ? item.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0) : track.clientWidth;
        };
        const go = (dir) => {
            const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
            const atStart = track.scrollLeft <= 4;
            if (dir > 0 && atEnd) track.scrollTo({ left: 0, behavior: 'smooth' });
            else if (dir < 0 && atStart) track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
            else track.scrollBy({ left: dir * step(), behavior: 'smooth' });
        };

        slider.querySelector('[data-slider-prev]').addEventListener('click', () => go(-1));
        slider.querySelector('[data-slider-next]').addEventListener('click', () => go(1));

        // Avance automático, pausado mientras el usuario interactúa o si prefiere menos movimiento.
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            let timer = setInterval(() => go(1), 7000);
            const stop = () => clearInterval(timer);
            const start = () => { stop(); timer = setInterval(() => go(1), 7000); };
            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);
            slider.addEventListener('focusin', stop);
            slider.addEventListener('focusout', start);
        }
    });
})();
