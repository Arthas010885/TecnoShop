<?php
// ============================================================
//  demo_seguridad.php  -  NUEVO (ACTIVIDAD 1)
//  Página de demostración: simula un ataque para robar la sesión
//  y muestra cómo responde cada medida de seguridad.
// ============================================================
require_once "sesion.php";

$resultado = [];   // resultados de las pruebas que el usuario ejecuta

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prueba = $_POST["prueba"] ?? "";

    // ---------- Prueba de la MEDIDA 2: regenerar el ID ----------
    if ($prueba === "regenerar") {
        $idAntes = session_id();
        session_regenerate_id(true);          // lo mismo que hace el login
        $idDespues = session_id();
        $resultado["regenerar"] = [
            "antes"   => $idAntes,
            "despues" => $idDespues,
            "ok"      => $idAntes !== $idDespues,
        ];
    }

    // ---------- Prueba de la MEDIDA 3: huella del navegador ----------
    if ($prueba === "huella") {
        $agenteAtacante = "Navegador-Atacante/1.0 (Linux)";
        $huellaAtacante = hash("sha256", $agenteAtacante);
        $resultado["huella"] = [
            "agente"     => $agenteAtacante,
            "guardada"   => $_SESSION["huella"],
            "atacante"   => $huellaAtacante,
            "bloqueado"  => !hash_equals($_SESSION["huella"], $huellaAtacante),
        ];
    }

    // ---------- Prueba de la MEDIDA 4: token CSRF ----------
    if ($prueba === "csrf_valido" || $prueba === "csrf_falso") {
        $tokenRecibido = $_POST["csrf"] ?? "";
        $resultado["csrf"] = [
            "tipo"     => $prueba === "csrf_valido" ? "Formulario legítimo de TecnoShop" : "Formulario falso de un sitio atacante",
            "recibido" => $tokenRecibido,
            "aceptado" => hash_equals($_SESSION["csrf"], $tokenRecibido),
        ];
    }
}

$cookie = session_get_cookie_params();

/** Muestra solo el inicio de un ID o token largo */
function corto(string $texto): string
{
    return e(substr($texto, 0, 12)) . "…";
}

/** Insignia verde o roja según el resultado */
function insignia(bool $ok, string $si = "PROTEGIDO", string $no = "VULNERABLE"): string
{
    return $ok ? '<span class="ok">✔ ' . $si . '</span>' : '<span class="mal">✘ ' . $no . '</span>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Demostración de seguridad</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Demostración de seguridad de sesiones (Actividad 1)</p>
    </header>

    <?php include "menu.php"; ?>

    <main>
        <h2>Ataque simulado: robo de la sesión del cliente</h2>
        <p class="nota">
            El atacante quiere obtener el ID de sesión (la cookie <code><?= e(session_name()) ?></code>)
            para hacerse pasar por el cliente y llegar a la página de pago.
            Ejecuta cada prueba para ver cómo responde la tienda.
        </p>

        <!-- ================= MEDIDA 1 ================= -->
        <section class="demo">
            <h3>Medida 1: Cookie de sesión protegida</h3>
            <table>
                <tr><th>Configuración</th><th>Valor</th><th>Resultado</th></tr>
                <tr>
                    <td>httponly</td>
                    <td><?= $cookie["httponly"] ? "true" : "false" ?></td>
                    <td><?= insignia($cookie["httponly"]) ?></td>
                </tr>
                <tr>
                    <td>samesite</td>
                    <td><?= e($cookie["samesite"]) ?></td>
                    <td><?= insignia($cookie["samesite"] === "Strict") ?></td>
                </tr>
                <tr>
                    <td>session.use_strict_mode</td>
                    <td><?= ini_get("session.use_strict_mode") ?></td>
                    <td><?= insignia(ini_get("session.use_strict_mode") === "1") ?></td>
                </tr>
                <tr>
                    <td>session.use_only_cookies</td>
                    <td><?= ini_get("session.use_only_cookies") ?></td>
                    <td><?= insignia(ini_get("session.use_only_cookies") === "1") ?></td>
                </tr>
                <tr>
                    <td>secure (solo HTTPS)</td>
                    <td><?= $cookie["secure"] ? "true" : "false" ?></td>
                    <td><?= $cookie["secure"] ? insignia(true)
                        : '<span class="info">ℹ Se activa sola en un servidor con HTTPS</span>' ?></td>
                </tr>
            </table>

            <p><strong>Ataque XSS simulado:</strong> un script malicioso intenta leer las cookies con
               <code>document.cookie</code>.</p>
            <button type="button" id="btnXss">Ejecutar ataque XSS</button>
            <div id="resultadoXss" class="resultado" hidden></div>
        </section>

        <!-- ================= MEDIDA 2 ================= -->
        <section class="demo">
            <h3>Medida 2: Regenerar el ID de sesión (contra fijación de sesión)</h3>
            <p>El atacante conoce tu ID actual: <code><?= corto(session_id()) ?></code>.
               Al iniciar sesión, la tienda ejecuta <code>session_regenerate_id(true)</code>.</p>
            <form method="POST" class="en-linea">
                <input type="hidden" name="prueba" value="regenerar">
                <button type="submit">Simular inicio de sesión</button>
            </form>

            <?php if (isset($resultado["regenerar"])): $r = $resultado["regenerar"]; ?>
                <table class="resultado-tabla">
                    <tr><th>ID que conocía el atacante</th><th>ID nuevo del cliente</th><th>Resultado</th></tr>
                    <tr>
                        <td><code><?= corto($r["antes"]) ?></code></td>
                        <td><code><?= corto($r["despues"]) ?></code></td>
                        <td><?= insignia($r["ok"], "EL ID ROBADO YA NO SIRVE") ?></td>
                    </tr>
                </table>
            <?php endif; ?>
        </section>

        <!-- ================= MEDIDA 3 ================= -->
        <section class="demo">
            <h3>Medida 3: Huella del navegador (contra secuestro de sesión)</h3>
            <p>El atacante robó la cookie y la usa desde <strong>su propio navegador</strong>.</p>
            <form method="POST" class="en-linea">
                <input type="hidden" name="prueba" value="huella">
                <button type="submit">Simular acceso del atacante</button>
            </form>

            <?php if (isset($resultado["huella"])): $r = $resultado["huella"]; ?>
                <table class="resultado-tabla">
                    <tr><th>Dato</th><th>Valor</th></tr>
                    <tr><td>Tu navegador</td><td><?= e(substr($_SERVER["HTTP_USER_AGENT"] ?? "", 0, 60)) ?>…</td></tr>
                    <tr><td>Huella guardada en la sesión</td><td><code><?= corto($r["guardada"]) ?></code></td></tr>
                    <tr><td>Navegador del atacante</td><td><?= e($r["agente"]) ?></td></tr>
                    <tr><td>Huella del atacante</td><td><code><?= corto($r["atacante"]) ?></code></td></tr>
                    <tr><td>Resultado</td><td><?= insignia($r["bloqueado"], "NO COINCIDE: SESIÓN CERRADA") ?></td></tr>
                </table>
            <?php endif; ?>
        </section>

        <!-- ================= MEDIDA 4 ================= -->
        <section class="demo">
            <h3>Medida 4: Token CSRF (contra formularios falsos)</h3>
            <p>Un sitio atacante envía un formulario a la tienda en nombre del cliente,
               pero no conoce el token secreto guardado en la sesión.</p>
            <div class="en-linea">
                <form method="POST" class="en-linea">
                    <input type="hidden" name="prueba" value="csrf_valido">
                    <?= campoCsrf() ?>
                    <button type="submit">Enviar formulario legítimo</button>
                </form>
                <form method="POST" class="en-linea">
                    <input type="hidden" name="prueba" value="csrf_falso">
                    <input type="hidden" name="csrf" value="token_inventado_por_el_atacante">
                    <button type="submit" class="peligro">Enviar formulario falso</button>
                </form>
            </div>

            <?php if (isset($resultado["csrf"])): $r = $resultado["csrf"]; ?>
                <table class="resultado-tabla">
                    <tr><th>Formulario</th><th>Token recibido</th><th>Resultado</th></tr>
                    <tr>
                        <td><?= e($r["tipo"]) ?></td>
                        <td><code><?= corto($r["recibido"]) ?></code></td>
                        <td><?= $r["aceptado"]
                            ? '<span class="ok">✔ ACEPTADO (token correcto)</span>'
                            : '<span class="ok">✔ RECHAZADO: ATAQUE BLOQUEADO (403)</span>' ?></td>
                    </tr>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <?php include "pie.php"; ?>

    <script>
        // Ataque XSS simulado: el script intenta leer la cookie de sesión
        document.getElementById("btnXss").addEventListener("click", function () {
            const cookies = document.cookie;
            const robada = cookies.includes("<?= session_name() ?>");
            const caja = document.getElementById("resultadoXss");
            caja.hidden = false;
            caja.innerHTML =
                "<p><strong>Lo que obtuvo el script:</strong> <code>" +
                (cookies === "" ? "(vacío)" : cookies) + "</code></p>" +
                (robada
                    ? '<p><span class="mal">✘ VULNERABLE: la cookie de sesión fue robada</span></p>'
                    : '<p><span class="ok">✔ PROTEGIDO: la cookie <?= session_name() ?> es HttpOnly y JavaScript no puede leerla</span></p>');
        });
    </script>
</body>
</html>
