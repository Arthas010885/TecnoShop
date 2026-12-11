<?php
// ============================================================
//  demo_sesion.php  -  NUEVO (ACTIVIDAD 2)
//  Demuestra las medidas para evitar la expiración prematura de la
//  sesión mientras el cliente busca productos con sus criterios.
// ============================================================
require_once "sesion.php";
require_once "funciones.php";

// Botón "Simular 31 minutos sin actividad": se retrocede la hora de la
// última actividad y se recarga. sesion.php detectará que pasó el plazo.
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["prueba"] ?? "") === "inactividad") {
    verificarCsrf();
    $_SESSION["ultima_actividad"] = time() - (TIEMPO_INACTIVIDAD + 60);
    header("Location: demo_sesion.php");
    exit;
}

$cookie   = session_get_cookie_params();
$filtros  = $_SESSION["filtros"] ?? null;
$busqueda = $_SESSION["busqueda_pedidos"] ?? null;
$restante = TIEMPO_INACTIVIDAD - (time() - $_SESSION["ultima_actividad"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Demostración de sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Demostración: la sesión no expira antes de tiempo (Actividad 2)</p>
    </header>

    <?php include "menu.php"; ?>

    <main>
        <h2>Caso de uso: un cliente busca y compara productos</h2>
        <p class="nota">
            El cliente filtra productos por precio y nombre, revisa reseñas y compara opciones
            antes de comprar. Si la sesión expira a mitad de camino, pierde su carrito y sus filtros.
        </p>

        <!-- ================= MEDIDA 1 ================= -->
        <section class="demo">
            <h3>Medida 1: Tiempo de vida de la sesión configurado</h3>
            <table>
                <tr><th>Configuración</th><th>Valor</th><th>Significado</th></tr>
                <tr>
                    <td>session.gc_maxlifetime</td>
                    <td><?= ini_get("session.gc_maxlifetime") ?> segundos</td>
                    <td>El servidor guarda los datos de la sesión <?= ini_get("session.gc_maxlifetime") / 60 ?> minutos</td>
                </tr>
                <tr>
                    <td>Cookie lifetime</td>
                    <td><?= $cookie["lifetime"] ?></td>
                    <td>La cookie dura mientras el navegador esté abierto</td>
                </tr>
                <tr>
                    <td>TIEMPO_INACTIVIDAD</td>
                    <td><?= TIEMPO_INACTIVIDAD ?> segundos</td>
                    <td>Plazo máximo sin actividad antes de cerrar la sesión</td>
                </tr>
            </table>
        </section>

        <!-- ================= MEDIDA 2 ================= -->
        <section class="demo">
            <h3>Medida 2: Expiración deslizante (cada clic renueva el plazo)</h3>
            <table>
                <tr><th>Dato</th><th>Valor</th></tr>
                <tr><td>Última actividad registrada</td>
                    <td><?= date("H:i:s", $_SESSION["ultima_actividad"]) ?></td></tr>
                <tr><td>La sesión expira a las</td>
                    <td id="horaExpira"><?= date("H:i:s", $_SESSION["ultima_actividad"] + TIEMPO_INACTIVIDAD) ?></td></tr>
                <tr><td>Tiempo restante</td>
                    <td><strong id="contador" data-restante="<?= $restante ?>"></strong></td></tr>
            </table>
            <p>Recarga la página (F5) y verás que la hora de la última actividad cambia
               y el contador vuelve a 30:00.</p>

            <form method="POST" class="en-linea">
                <?= campoCsrf() ?>
                <input type="hidden" name="prueba" value="inactividad">
                <button type="submit" class="peligro">Simular 31 minutos sin actividad</button>
            </form>
            <p class="nota">Este botón demuestra el caso contrario: si el cliente de verdad deja la
               tienda abandonada más de 30 minutos, la sesión se cierra por seguridad.</p>
        </section>

        <!-- ================= MEDIDA 3 ================= -->
        <section class="demo">
            <h3>Medida 3: Keep-alive (mantener la sesión viva con JavaScript)</h3>
            <p>Mientras el cliente mueve el mouse o escribe, <code>js/sesion.js</code> llama a
               <code>mantener_sesion.php</code> para renovar la sesión, aunque no cambie de página.</p>
            <button type="button" id="btnKeepAlive">Renovar sesión ahora (keep-alive)</button>
            <table id="tablaKeepAlive" hidden>
                <tr><th>Hora de la petición</th><th>Respuesta del servidor</th><th>Resultado</th></tr>
            </table>
        </section>

        <!-- ================= MEDIDA 4 ================= -->
        <section class="demo">
            <h3>Medida 4: Criterios de búsqueda guardados en la sesión</h3>
            <table>
                <tr><th>Búsqueda</th><th>Criterios guardados en $_SESSION</th></tr>
                <tr>
                    <td>Catálogo de productos<br><code>$_SESSION["filtros"]</code></td>
                    <td>
                        <?php if ($filtros): ?>
                            Texto: <strong><?= e($filtros["texto"] ?: "(cualquiera)") ?></strong> ·
                            Precio máx.: <strong><?= $filtros["max"] ? "$" . number_format($filtros["max"], 0, ",", ".") : "(sin límite)" ?></strong> ·
                            Orden: <strong><?= e($filtros["orden"]) ?></strong>
                        <?php else: ?>
                            <em>Sin búsqueda. Ve a <a href="index.php">Inicio</a> y busca algo.</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>Búsqueda de pedidos<br><code>$_SESSION["busqueda_pedidos"]</code></td>
                    <td>
                        <?php if ($busqueda): ?>
                            Código: <strong><?= e($busqueda["codigo"] ?: "(cualquiera)") ?></strong> ·
                            Producto: <strong><?= e($busqueda["producto"] ?: "(cualquiera)") ?></strong> ·
                            Tipo: <strong><?= e($busqueda["tipo"] ?: "(todos)") ?></strong>
                        <?php else: ?>
                            <em>Sin búsqueda. Ve a <a href="buscar_pedidos.php">Buscar pedidos</a>.</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>Carrito<br><code>$_SESSION["carrito"]</code></td>
                    <td><strong><?= totalEnCarrito() ?></strong> producto(s) guardado(s)</td>
                </tr>
            </table>
        </section>
    </main>

    <?php include "pie.php"; ?>

    <script>
        // Contador regresivo del tiempo que le queda a la sesión
        const contador = document.getElementById("contador");
        let restante = parseInt(contador.dataset.restante, 10);
        function pintar() {
            const m = String(Math.floor(restante / 60)).padStart(2, "0");
            const s = String(restante % 60).padStart(2, "0");
            contador.textContent = m + ":" + s + " minutos";
        }
        pintar();
        setInterval(function () { if (restante > 0) { restante--; pintar(); } }, 1000);

        // Botón de keep-alive: hace la misma petición que js/sesion.js
        document.getElementById("btnKeepAlive").addEventListener("click", function () {
            fetch("mantener_sesion.php", { credentials: "same-origin" })
                .then(function (r) { return r.json(); })
                .then(function (datos) {
                    const tabla = document.getElementById("tablaKeepAlive");
                    tabla.hidden = false;
                    const fila = tabla.insertRow();
                    fila.insertCell().textContent = new Date().toLocaleTimeString("es-CL");
                    fila.insertCell().textContent = "activa: " + datos.activa +
                        ", última actividad: " + datos.ultima_actividad;
                    fila.insertCell().innerHTML = '<span class="ok">✔ SESIÓN RENOVADA</span>';

                    restante = datos.expira_en_seg;   // el contador vuelve a 30:00
                    pintar();
                    const fin = new Date(Date.now() + datos.expira_en_seg * 1000);
                    document.getElementById("horaExpira").textContent = fin.toLocaleTimeString("es-CL");
                });
        });
    </script>
</body>
</html>
