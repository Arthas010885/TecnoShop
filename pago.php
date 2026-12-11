<?php
// ============================================================
//  pago.php  -  NUEVO
//  Página de pago protegida: solo entra un usuario con sesión iniciada.
//  Los datos de la tarjeta NO se guardan en la sesión ni en el servidor;
//  en un sitio real se envían directo a la pasarela (Webpay, Mercado Pago).
// ============================================================
require_once "sesion.php";
require_once "funciones.php";

// Control de acceso: si no hay usuario en la sesión, se manda al login
if (!isset($_SESSION["usuario"])) {
    $_SESSION["volver_a"] = "pago.php";
    $_SESSION["aviso"] = "Debes iniciar sesión para pagar.";
    header("Location: login.php");
    exit;
}

$total = 0;
foreach ($_SESSION["carrito"] as $id => $cantidad) {
    $total += buscarProducto($id, $productos)["precio"] * $cantidad;
}

$pagado = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && $total > 0) {
    verificarCsrf();
    $_SESSION["carrito"] = [];                        // se vacía el carrito
    $_SESSION["csrf"] = bin2hex(random_bytes(32));    // token nuevo: no se puede repetir el pago
    $pagado = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Pago</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Pago seguro</p>
    </header>

    <?php include "menu.php"; ?>

    <main>
        <h2>Pago</h2>
        <?php if ($pagado): ?>
            <div class="exito">¡Pago simulado con éxito! Tu carrito se vació.</div>
        <?php elseif ($total === 0): ?>
            <p>No hay productos en tu carrito. <a href="index.php">Ver productos</a></p>
        <?php else: ?>
            <form class="caja" action="pago.php" method="POST">
                <?= campoCsrf() ?>
                <p>Cliente: <strong><?= e($_SESSION["usuario"]["nombre"]) ?></strong></p>
                <p>Total a pagar: <strong>$<?= number_format($total, 0, ",", ".") ?></strong></p>
                <p class="nota">Serás redirigido a la pasarela de pago.
                   Tus datos bancarios nunca se guardan en nuestro sitio.</p>
                <button type="submit">Confirmar pago</button>
            </form>
        <?php endif; ?>
    </main>

    <?php include "pie.php"; ?>
</body>
</html>
