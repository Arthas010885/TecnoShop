<?php
// ============================================================
//  login.php  -  NUEVO
//  Inicio de sesión del cliente.
//  - Regenera el ID de sesión al entrar (M2: evita fijación de sesión)
//  - Limita los intentos fallidos guardándolos en la sesión
// ============================================================
require_once "sesion.php";

// Usuario de prueba. La contraseña se guarda cifrada con password_hash().
// Correo: cliente@tecnoshop.cl   Contraseña: Tecno2026
$usuarios = [
    "cliente@tecnoshop.cl" => [
        "nombre" => "Cliente Demo",
        "hash"   => '$2y$10$p7M0JFNeV.XJHb6SQ2HxZOAcVdoXPuBASwIo81uEMO8TvFPVIgH1u',   // comillas simples: el $ no se interpreta
    ],
];

$error = "";
if (!isset($_SESSION["intentos"])) {
    $_SESSION["intentos"] = 0;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verificarCsrf();

    if ($_SESSION["intentos"] >= 5) {
        $error = "Demasiados intentos fallidos. Espera unos minutos.";
    } else {
        $correo = strtolower(trim($_POST["correo"] ?? ""));
        $clave  = $_POST["clave"] ?? "";
        $u = $usuarios[$correo] ?? null;

        if ($u && password_verify($clave, $u["hash"])) {
            $_SESSION["intentos"] = 0;
            iniciarSesionUsuario($correo, $u["nombre"]);

            // Vuelve a la página que pidió el login (por ejemplo, el pago)
            $destino = $_SESSION["volver_a"] ?? "index.php";
            unset($_SESSION["volver_a"]);
            header("Location: " . $destino);
            exit;
        }
        $_SESSION["intentos"]++;
        $error = "Correo o contraseña incorrectos.";   // mensaje genérico a propósito
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Iniciar sesión</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Acceso de clientes</p>
    </header>

    <?php include "menu.php"; ?>

    <main>
        <h2>Iniciar sesión</h2>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="caja" action="login.php" method="POST">
            <?= campoCsrf() ?>
            <label for="correo">Correo electrónico:</label>
            <input type="email" name="correo" id="correo" required autocomplete="username">

            <label for="clave">Contraseña:</label>
            <input type="password" name="clave" id="clave" required autocomplete="current-password">

            <button type="submit">Ingresar</button>
            <p class="nota">Usuario de prueba: cliente@tecnoshop.cl / Tecno2026</p>
        </form>
    </main>

    <?php include "pie.php"; ?>
</body>
</html>
