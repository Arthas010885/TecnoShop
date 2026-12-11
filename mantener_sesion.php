<?php
// ============================================================
//  mantener_sesion.php  -  NUEVO (ACTIVIDAD 2, medida E3)
//  js/sesion.js llama a este archivo cada 5 minutos SOLO si el usuario
//  está activo. Al incluir sesion.php se renueva "ultima_actividad",
//  así la sesión no expira mientras el cliente sigue buscando productos.
// ============================================================
require_once "sesion.php";

header("Content-Type: application/json");
echo json_encode([
    "activa"           => true,
    "ultima_actividad" => date("H:i:s", $_SESSION["ultima_actividad"]),
    "expira_en_seg"    => TIEMPO_INACTIVIDAD,
]);
