// ============================================================
//  js/sesion.js  -  NUEVO (ACTIVIDAD 2, medida E3: keep-alive)
//  Si el usuario mueve el mouse, escribe o hace scroll, cada 5 minutos
//  se avisa al servidor para que su sesión no expire.
//  Si el usuario está inactivo, no se hace nada y la sesión vence sola.
// ============================================================
(function () {
    const INTERVALO = 5 * 60 * 1000;   // 5 minutos
    let huboActividad = false;

    ["mousemove", "keydown", "scroll", "click", "touchstart"].forEach(function (evento) {
        document.addEventListener(evento, function () { huboActividad = true; }, { passive: true });
    });

    setInterval(function () {
        if (!huboActividad) return;
        huboActividad = false;

        fetch("mantener_sesion.php", { credentials: "same-origin" })
            .then(function (respuesta) { return respuesta.json(); })
            .then(function (datos) { console.log("Sesión renovada a las", datos.ultima_actividad); })
            .catch(function () { /* sin conexión: se intenta de nuevo en el próximo ciclo */ });
    }, INTERVALO);
})();
