// Menú móvil, encabezado fijo y carrusel de testimonios.
(() => {
    const header = document.getElementById('site-header');
    const toggle = document.querySelector('.nav-toggle');

    if (toggle) {
        const label = toggle.querySelector('.sr-only');
        const setMenu = (open, returnFocus = false) => {
            header.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            if (label) label.textContent = open ? toggle.dataset.labelClose : toggle.dataset.labelOpen;
            if (!open && returnFocus) toggle.focus();
        };
        toggle.addEventListener('click', () => setMenu(!header.classList.contains('is-open')));
        // Se cierra con Escape (y el foco vuelve al botón), al hacer clic fuera
        // o al ensanchar la ventana hasta el menú completo.
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && header.classList.contains('is-open')) setMenu(false, true);
        });
        document.addEventListener('click', (e) => {
            if (header.classList.contains('is-open') && !header.contains(e.target)) setMenu(false);
        });
        window.matchMedia('(min-width: 1101px)').addEventListener('change', (e) => { if (e.matches) setMenu(false); });
    }

    // Enlaces que abren otra pestaña: se avisa a los lectores de pantalla (WCAG, técnica G201).
    const newTab = document.body.dataset.newTab;
    if (newTab) {
        document.querySelectorAll('a[target="_blank"]').forEach((a) => {
            if (a.hasAttribute('aria-label')) {
                a.setAttribute('aria-label', a.getAttribute('aria-label') + ' ' + newTab);
            } else {
                const note = document.createElement('span');
                note.className = 'sr-only';
                note.textContent = ' ' + newTab;
                a.append(note);
            }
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

    // Aparición suave al bajar. Solo se anima lo que al cargar está fuera de la pantalla
    // (lo visible no parpadea ni se retrasa) y cada elemento se anima una sola vez.
    // Sin movimiento si el sistema lo pide o si el visitante eligió "Detener animaciones".
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches
        || document.documentElement.classList.contains('a11y-motion');
    if (!calm && 'IntersectionObserver' in window) {
        const selectors = [
            'main .section-title', 'main .intro > article', 'main .grid-2 > *', 'main .grid-faq > *',
            'main .service', 'main .slider', 'main .trust__item', 'main .dedicated__text',
            'main .cta .container', 'main .ask__text', 'main .prose', 'main .gallery > *', 'main .map',
        ];
        const fold = window.innerHeight;
        const items = [...document.querySelectorAll(selectors.join(','))]
            .filter((el) => el.getBoundingClientRect().top > fold);

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                observer.unobserve(el);
                el.classList.add('is-visible');
                // Al terminar se quitan las clases para que no interfieran con otros efectos (hover).
                setTimeout(() => {
                    el.classList.remove('reveal', 'is-visible');
                    el.style.removeProperty('--reveal-delay');
                }, 900);
            });
        }, { rootMargin: '0px 0px -8% 0px' });

        items.forEach((el) => {
            // Escalonado según la posición horizontal: en una fila, de izquierda a derecha (máximo 0.24 s).
            const step = Math.min(3, Math.floor((el.getBoundingClientRect().left / window.innerWidth) * 4));
            if (step > 0) el.style.setProperty('--reveal-delay', step * 0.08 + 's');
            el.classList.add('reveal');
            observer.observe(el);
        });
    }

    // Video de la portada: el reproductor de YouTube (modo de privacidad mejorada) solo se carga
    // cuando la persona presiona reproducir; antes no se conecta nada con YouTube.
    document.querySelectorAll('[data-video]').forEach((link) => {
        link.addEventListener('click', (event) => {
            // Ctrl/Cmd/Shift + clic o clic central: dejar que el navegador abra YouTube como enlace normal.
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            const frame = document.createElement('iframe');
            frame.className = 'video-frame';
            frame.src = link.dataset.video;
            frame.title = link.dataset.videoTitle;
            frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            frame.referrerPolicy = 'strict-origin-when-cross-origin';
            link.parentElement.classList.add('is-playing');
            link.replaceWith(frame);
            frame.focus();
        });
    });

    // Testimonios largos: se recortan a unas líneas y "Leer más" los despliega (el botón solo aparece si hace falta).
    document.querySelectorAll('[data-more]').forEach((btn) => {
        const card = btn.closest('.testimonial');
        const p = card && card.querySelector('blockquote p');
        if (!p) return;
        const check = () => {
            if (card.classList.contains('is-expanded')) return;
            card.classList.add('is-clamped');
            // Si solo quedaría oculta una línea, se muestra completo: un "Leer más" para una línea estorba.
            const lineHeight = parseFloat(getComputedStyle(p).lineHeight) || 24;
            const fits = p.scrollHeight - p.clientHeight <= lineHeight * 1.2;
            card.classList.toggle('is-clamped', !fits);
            btn.hidden = fits;
        };
        let queued = false;
        const later = () => {
            if (queued) return;
            queued = true;
            requestAnimationFrame(() => { queued = false; check(); });
        };
        check();
        window.addEventListener('resize', later);
        document.addEventListener('yd:layout-change', later);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(later);
        btn.addEventListener('click', () => {
            const clamped = card.classList.contains('is-clamped');
            card.classList.toggle('is-clamped', !clamped);
            card.classList.toggle('is-expanded', clamped);
            btn.setAttribute('aria-expanded', String(clamped));
            btn.textContent = clamped ? btn.dataset.labelLess : btn.dataset.labelMore;
            // Al contraer, volver a medir: si mientras tanto cambió el ancho, quizá ya no haga falta recortar.
            if (!clamped) check();
        });
    });

    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const track = slider.querySelector('[data-slider-track]');
        // Si todo cabe a la vista no hay nada que recorrer: se ocultan flechas y pausa, y no avanza solo.
        const canScroll = () => track.scrollWidth > track.clientWidth + 4;
        const update = () => slider.classList.toggle('is-static', !canScroll());
        update();
        if ('ResizeObserver' in window) new ResizeObserver(update).observe(track);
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

        // Avance automático (no si el sistema pide menos movimiento). Se detiene mientras el mouse
        // o el foco están dentro, al tocarlo en celular, y con el botón visible de pausa (WCAG 2.2.2).
        const pause = slider.querySelector('[data-slider-pause]');
        if (!calm && pause) {
            let timer = null;
            let userPaused = false;
            const stop = () => { clearInterval(timer); timer = null; };
            const start = () => { stop(); if (!userPaused) timer = setInterval(() => { if (canScroll() && !track.querySelector('.is-expanded')) go(1); }, 7000); };
            const setPaused = (paused) => {
                userPaused = paused;
                pause.setAttribute('aria-pressed', String(paused));
                pause.querySelector('span').textContent = paused ? pause.dataset.labelPlay : pause.dataset.labelPause;
                pause.querySelector('[data-icon-pause]').toggleAttribute('hidden', paused); // SVG: .hidden no existe, se usa el atributo
                pause.querySelector('[data-icon-play]').toggleAttribute('hidden', !paused);
                if (paused) stop();
            };
            pause.hidden = false;
            pause.addEventListener('click', () => setPaused(!userPaused));
            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', start);
            slider.addEventListener('focusin', stop);
            slider.addEventListener('focusout', start);
            track.addEventListener('touchstart', () => setPaused(true), { passive: true });
            document.addEventListener('yd:stop-motion', () => setPaused(true));
            start();
        }
    });

    // Panel de accesibilidad: tamaño de texto, alto contraste, subrayar enlaces, detener animaciones
    // y espaciado. Las preferencias se guardan en este navegador (localStorage), nunca en el servidor.
    const a11y = document.querySelector('[data-a11y]');
    if (a11y) {
        const KEY = 'yd-a11y';
        const html = document.documentElement;
        const toggleBtn = a11y.querySelector('.a11y__toggle');
        const panel = a11y.querySelector('.a11y__panel');
        let prefs = {};
        try { prefs = JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) { prefs = {}; }

        // "Resaltar el inicio de las palabras": pone en negritas la primera parte de cada palabra
        // del contenido (no en títulos, botones, formularios ni menús). Al desactivarlo se deja
        // el texto exactamente como estaba.
        const content = document.querySelector('main');
        const WORD = /^([^\p{L}\p{N}]*)([\p{L}\p{N}][\p{L}\p{N}'’-]*)([\s\S]*)$/u;
        const SKIP_WORDS = 'script, style, svg, button, input, textarea, select, summary, strong, figcaption, dt, h1, h2, h3, h4, h5, h6, .h2, .h3, .h4, .h5, .btn, .eyebrow, .sr-only, b.fx';
        const markWords = () => {
            if (!content || content.querySelector('b.fx')) return;
            const walker = document.createTreeWalker(content, NodeFilter.SHOW_TEXT, {
                acceptNode: (node) => (node.textContent.trim() && !node.parentElement.closest(SKIP_WORDS)
                    ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT),
            });
            const nodes = [];
            while (walker.nextNode()) nodes.push(walker.currentNode);
            nodes.forEach((node) => {
                const fragment = document.createDocumentFragment();
                node.textContent.split(/(\s+)/).forEach((token) => {
                    const m = token.match(WORD);
                    if (!m) { fragment.append(token); return; }
                    const word = m[2];
                    const cut = word.length <= 3 ? 1 : Math.ceil(word.length * 0.45);
                    const bold = document.createElement('b');
                    bold.className = 'fx';
                    bold.textContent = word.slice(0, cut);
                    fragment.append(m[1], bold, word.slice(cut) + m[3]);
                });
                node.replaceWith(fragment);
            });
        };
        const unmarkWords = () => {
            if (!content) return;
            content.querySelectorAll('b.fx').forEach((b) => b.replaceWith(b.textContent));
            content.normalize();
        };

        const KEYS = ['contrast', 'links', 'motion', 'font', 'dyslexic', 'focus', 'spacing', 'wordstart'];
        // Si el sistema ya pide "reducir movimiento" y el visitante no ha elegido nada,
        // la opción "Detener animaciones" aparece activada (refleja lo que ya ocurre).
        const systemCalm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const isOn = (key) => (key === 'motion' && prefs.motion === undefined ? systemCalm : prefs[key] === true);
        const badge = a11y.querySelector('[data-a11y-badge]');

        const apply = () => {
            html.classList.remove('a11y-text-1', 'a11y-text-2');
            if (prefs.text === 1 || prefs.text === 2) html.classList.add('a11y-text-' + prefs.text);
            KEYS.forEach((key) => html.classList.toggle('a11y-' + key, isOn(key)));
            if (prefs.wordstart === true) markWords(); else unmarkWords();
            // Tamaño de letra, interlineado y fuente cambian lo que cabe en los testimonios.
            document.dispatchEvent(new CustomEvent('yd:layout-change'));
            a11y.querySelectorAll('[data-a11y-text]').forEach((b) => {
                b.setAttribute('aria-pressed', String(Number(b.dataset.a11yText) === (prefs.text || 0)));
            });
            a11y.querySelectorAll('[data-a11y-toggle]').forEach((b) => {
                b.setAttribute('aria-pressed', String(isOn(b.dataset.a11yToggle)));
            });

            // Indicador en el botón: cuántas opciones eligió el visitante (también para lectores de pantalla).
            const active = (prefs.text ? 1 : 0) + KEYS.filter((key) => prefs[key] === true).length;
            badge.hidden = active === 0;
            badge.textContent = String(active);
            toggleBtn.setAttribute('aria-label', active
                ? toggleBtn.dataset.label + ', ' + toggleBtn.dataset.labelActive.replace('{0}', active)
                : toggleBtn.dataset.label);

            try { localStorage.setItem(KEY, JSON.stringify(prefs)); } catch (e) { /* sin almacenamiento: dura solo esta visita */ }
        };

        let opener = toggleBtn; // el foco regresa al botón que abrió el panel
        const setOpen = (open, returnFocus = false) => {
            panel.hidden = !open;
            toggleBtn.setAttribute('aria-expanded', String(open));
            if (open) panel.querySelector('[data-a11y-text][aria-pressed="true"]')?.focus();
            else if (returnFocus) opener.focus();
        };

        toggleBtn.addEventListener('click', () => { opener = toggleBtn; setOpen(panel.hidden); });
        // Otros accesos al panel (enlace del pie y la declaración de accesibilidad).
        document.querySelectorAll('[data-a11y-open]').forEach((b) => {
            b.hidden = false;
            b.addEventListener('click', () => { opener = b; setOpen(true); });
        });
        a11y.querySelector('[data-a11y-close]').addEventListener('click', () => setOpen(false, true));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !panel.hidden) setOpen(false, true);
        });
        document.addEventListener('click', (e) => {
            if (!panel.hidden && !a11y.contains(e.target) && !e.target.closest('[data-a11y-open]')) setOpen(false);
        });
        // Si el foco del teclado sale del panel (Tab después de la última opción), se cierra.
        a11y.addEventListener('focusout', (e) => {
            if (!panel.hidden && e.relatedTarget && !a11y.contains(e.relatedTarget)) setOpen(false);
        });

        a11y.querySelectorAll('[data-a11y-text]').forEach((b) => b.addEventListener('click', () => {
            prefs.text = Number(b.dataset.a11yText);
            apply();
        }));
        a11y.querySelectorAll('[data-a11y-toggle]').forEach((b) => b.addEventListener('click', () => {
            const key = b.dataset.a11yToggle;
            prefs[key] = !isOn(key);
            // Las dos letras alternativas se excluyen: al activar una se apaga la otra.
            if (prefs[key] && key === 'font') delete prefs.dyslexic;
            if (prefs[key] && key === 'dyslexic') delete prefs.font;
            apply();
            if (key === 'motion' && prefs.motion) document.dispatchEvent(new CustomEvent('yd:stop-motion'));
        }));
        a11y.querySelector('[data-a11y-reset]').addEventListener('click', () => {
            prefs = {};
            apply();
        });

        apply();
        a11y.hidden = false;
    }
})();
