<?php
// ============================================================
//  logout.php  -  NUEVO
//  Cierre de sesión completo: vacía $_SESSION, borra la cookie
//  y destruye la sesión en el servidor con session_destroy().
// ============================================================
require_once "sesion.php";

reiniciarSesion();
$_SESSION["aviso"] = "Cerraste sesión correctamente.";
header("Location: index.php");
exit;
