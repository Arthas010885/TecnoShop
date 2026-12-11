<?php
// ============================================================
//  sesion.php  -  NUEVO (Semana de sesiones)
//  Inicio SEGURO de la sesión. Se incluye en la PRIMERA línea
//  de todas las páginas con:  require_once "sesion.php";
//
//  ACTIVIDAD 1 - Medidas para proteger la información:
//    M1. Cookie de sesión protegida (HttpOnly, SameSite) + modo estricto
//    M2. Regenerar el ID de sesión (al iniciar sesión y cada 15 min)
//    M3. Huella del navegador para detectar robo de la cookie
//    M4. Token CSRF en los formularios
//
//  ACTIVIDAD 2 - Medidas contra la expiración prematura:
//    E1. Tiempo de vida configurado en 30 minutos
//    E2. Expiración deslizante (cada clic renueva el plazo)
//    E3. Keep-alive con JavaScript (js/sesion.js + mantener_sesion.php)
// ============================================================

date_default_timezone_set("America/Santiago");

define("TIEMPO_INACTIVIDAD", 1800);   // E1: 30 minutos
define("REGENERAR_CADA", 900);        // M2: 15 minutos

// ---------- E1 + M1: configuración ANTES de session_start() ----------
ini_set("session.use_strict_mode", "1");   // rechaza IDs inventados por un atacante
ini_set("session.use_only_cookies", "1");  // el ID nunca viaja en la URL
ini_set("session.gc_maxlifetime", (string) TIEMPO_INACTIVIDAD);

$esHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

session_name("TECNOSHOP_SID");
session_set_cookie_params([
    "lifetime" => 0,          // dura mientras el navegador esté abierto
    "path"     => "/",
    "secure"   => $esHttps,   // en un servidor con HTTPS solo viaja cifrada
    "httponly" => true,       // JavaScript no puede leerla (protege contra XSS)
    "samesite" => "Strict",   // no se envía desde otros sitios (protege contra CSRF)
]);

session_start();

// ---------- E2: expiración por inactividad ----------
$ahora = time();
if (isset($_SESSION["ultima_actividad"]) &&
    ($ahora - $_SESSION["ultima_actividad"]) > TIEMPO_INACTIVIDAD) {
    reiniciarSesion();
    $_SESSION["aviso"] = "Tu sesión expiró por inactividad. Vuelve a iniciar sesión.";
}

// ---------- M3: huella del navegador ----------
$huella = hash("sha256", $_SERVER["HTTP_USER_AGENT"] ?? "desconocido");
if (!isset($_SESSION["huella"])) {
    $_SESSION["huella"] = $huella;
} elseif (!hash_equals($_SESSION["huella"], $huella)) {
    // La cookie se está usando desde otro navegador: posible robo de sesión
    reiniciarSesion();
    $_SESSION["huella"] = $huella;
    $_SESSION["aviso"] = "Por seguridad cerramos tu sesión. Vuelve a ingresar.";
}

$_SESSION["ultima_actividad"] = $ahora;   // E2: cada petición renueva el plazo

// ---------- M2: regeneración periódica del ID ----------
if (!isset($_SESSION["creada"])) {
    $_SESSION["creada"] = $ahora;
} elseif ($ahora - $_SESSION["creada"] > REGENERAR_CADA) {
    session_regenerate_id(true);
    $_SESSION["creada"] = $ahora;
}

// ---------- M4: token CSRF ----------
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

// Carrito vacío por defecto (ACTIVIDAD 3)
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// ============================================================
//  Funciones de apoyo
// ============================================================

/** Campo oculto con el token CSRF para poner dentro de cada <form method="POST"> */
function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . $_SESSION["csrf"] . '">';
}

/** Detiene la página si el formulario no trae el token correcto */
function verificarCsrf(): void
{
    $token = $_POST["csrf"] ?? "";
    if (!hash_equals($_SESSION["csrf"], $token)) {
        http_response_code(403);
        exit("Solicitud rechazada: token de seguridad inválido.");
    }
}

/** Se llama cuando el usuario inicia sesión correctamente */
function iniciarSesionUsuario(string $correo, string $nombre): void
{
    session_regenerate_id(true);      // M2: ID nuevo al autenticarse
    $_SESSION["usuario"] = ["correo" => $correo, "nombre" => $nombre];
    $_SESSION["creada"]  = time();
    $_SESSION["csrf"]    = bin2hex(random_bytes(32));
    // Nunca se guardan contraseñas ni datos de tarjetas en la sesión
}

/** Borra todo: datos, cookie y archivo de sesión en el servidor */
function cerrarSesion(): void
{
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), "", [
        "expires"  => time() - 42000,
        "path"     => $p["path"],
        "secure"   => $p["secure"],
        "httponly" => $p["httponly"],
        "samesite" => $p["samesite"],
    ]);
    session_destroy();
}

/** Cierra la sesión actual y abre una nueva y limpia */
function reiniciarSesion(): void
{
    cerrarSesion();
    session_start();
    session_regenerate_id(true);
}

/** Muestra texto de forma segura (antes estaba repetida en 2 archivos) */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
}

/** Cantidad total de productos en el carrito (para el menú) */
function totalEnCarrito(): int
{
    return array_sum($_SESSION["carrito"]);
}
