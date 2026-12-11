<?php
// ============================================================
//  carrito.php  -  NUEVO (ACTIVIDAD 3)
//  Carrito de compras guardado en la sesión.
//  Estructura:  $_SESSION["carrito"] = [ id_producto => cantidad, ... ]
//  En la sesión solo se guarda el ID y la cantidad. El precio se toma
//  siempre del catálogo ($productos) para que nadie pueda cambiarlo.
// ============================================================
require_once "sesion.php";
require_once "funciones.php";

// ---------- Acciones del carrito (llegan por POST) ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verificarCsrf();                                   // M4

    $accion   = $_POST["accion"] ?? "";
    $id       = (int) ($_POST["id"] ?? 0);
    $cantidad = (int) ($_POST["cantidad"] ?? 1);
    $producto = buscarProducto($id, $productos);       // función que ya tenías

    if ($accion === "agregar" && $producto) {
        $actual = $_SESSION["carrito"][$id] ?? 0;
        $_SESSION["carrito"][$id] = min($actual + max(1, $cantidad), 10);
        $_SESSION["aviso"] = "Agregaste \"" . $producto["nombre"] . "\" al carrito.";
        header("Location: index.php");
        exit;
    }
    if ($accion === "actualizar" && $producto) {
        if ($cantidad <= 0) {
            unset($_SESSION["carrito"][$id]);
        } else {
            $_SESSION["carrito"][$id] = min($cantidad, 10);
        }
    }
    if ($accion === "quitar") {
        unset($_SESSION["carrito"][$id]);
    }
    if ($accion === "vaciar") {
        $_SESSION["carrito"] = [];
    }

    header("Location: carrito.php");   // evita que F5 repita la acción
    exit;
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Carrito</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Tu carrito de compras</p>
    </header>

    <?php include "menu.php"; ?>

    <main>
        <h2>Carrito de compras</h2>

        <?php if (empty($_SESSION["carrito"])): ?>
            <p>Tu carrito está vacío. <a href="index.php">Ver productos</a></p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acción</th>
                </tr>
                <?php foreach ($_SESSION["carrito"] as $id => $cantidad): ?>
                    <?php
                        $p = buscarProducto($id, $productos);
                        $subtotal = $p["precio"] * $cantidad;
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= e($p["nombre"]) ?></td>
                        <td>$<?= number_format($p["precio"], 0, ",", ".") ?></td>
                        <td>
                            <form class="en-linea" action="carrito.php" method="POST">
                                <?= campoCsrf() ?>
                                <input type="hidden" name="accion" value="actualizar">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <input type="number" name="cantidad" value="<?= $cantidad ?>" min="0" max="10"
                                       aria-label="Cantidad de <?= e($p["nombre"]) ?>">
                                <button type="submit">Actualizar</button>
                            </form>
                        </td>
                        <td>$<?= number_format($subtotal, 0, ",", ".") ?></td>
                        <td>
                            <form class="en-linea" action="carrito.php" method="POST">
                                <?= campoCsrf() ?>
                                <input type="hidden" name="accion" value="quitar">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <button type="submit" class="peligro">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th colspan="3">Total</th>
                    <th colspan="2">$<?= number_format($total, 0, ",", ".") ?></th>
                </tr>
            </table>

            <div class="acciones">
                <form class="en-linea" action="carrito.php" method="POST">
                    <?= campoCsrf() ?>
                    <input type="hidden" name="accion" value="vaciar">
                    <button type="submit" class="secundario">Vaciar carrito</button>
                </form>
                <a class="boton-secundario" href="index.php">Seguir comprando</a>
                <a class="boton" href="pago.php">Ir a pagar</a>
            </div>
        <?php endif; ?>
    </main>

    <?php include "pie.php"; ?>
</body>
</html>
