// Aplica las preferencias de accesibilidad guardadas antes de que se dibuje la página
// (sin parpadeo). Es un archivo aparte, y no código en línea, por la política de seguridad (CSP).
(function () {
    try {
        var prefs = JSON.parse(localStorage.getItem('yd-a11y') || '{}');
        var html = document.documentElement.classList;
        if (prefs.text === 1 || prefs.text === 2) html.add('a11y-text-' + prefs.text);
        ['contrast', 'links', 'motion', 'font', 'dyslexic', 'focus', 'spacing', 'wordstart'].forEach(function (key) {
            if (prefs[key] === true) html.add('a11y-' + key);
        });
    } catch (e) { /* almacenamiento no disponible: se usa la vista normal */ }
})();
