<?php
// ============================================================
//  procesar_pedido.php  -  Recupera los datos del formulario
//  de registro de pedido (método POST) y crea un objeto Pedido
// ============================================================
require_once "sesion.php";      // NUEVO: sesión segura
require_once "funciones.php";
require_once "Pedido.php";

// Si alguien entra directo a esta página sin enviar el formulario,
// se le devuelve al formulario
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registro_pedido.php");
    exit;
}

verificarCsrf();   // NUEVO (M4): rechaza formularios enviados desde otro sitio

// 1) RECUPERACIÓN DE DATOS: se leen las variables enviadas por POST
$descripcion   = $_POST["descripcion"]   ?? "";
$tipo          = $_POST["tipo"]          ?? "";
$producto      = $_POST["producto"]      ?? "";
$unidades      = (int) ($_POST["unidades"] ?? 0);
$observaciones = $_POST["observaciones"] ?? "";

// 2) PASO DE VARIABLES: se entregan los datos al constructor de la clase
$pedido = new Pedido($descripcion, $tipo, $producto, $unidades, $observaciones);

// 3) Validación y guardado
$errores = $pedido->validar();
if (empty($errores)) {
    $pedido->guardar();
}

// NUEVO: la función e() se movió a sesion.php (antes estaba repetida)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Pedido registrado</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Confirmación de pedido</p>
    </header>

    <?php include "menu.php"; ?>   <!-- NUEVO: menú con carrito y usuario -->

    <main>
        <?php if (!empty($errores)): ?>
            <!-- Si hubo errores, se muestran y se ofrece volver al formulario -->
            <div class="error">
                <p><strong>No se pudo registrar el pedido:</strong></p>
                <?php foreach ($errores as $error): ?>
                    <p>• <?= $error ?></p>
                <?php endforeach; ?>
            </div>
            <a href="registro_pedido.php">← Volver al formulario</a>

        <?php else: ?>
            <!-- Si todo está bien, se muestran los datos recuperados -->
            <div class="exito">
                ¡Pedido registrado con éxito! Su código de seguimiento es
                <strong><?= $pedido->getId() ?></strong>
            </div>

            <h2>Detalle del pedido</h2>
            <table>
                <tr><th>Campo</th><th>Valor recibido</th></tr>
                <tr><td>Código</td>        <td><?= $pedido->getId() ?></td></tr>
                <tr><td>Descripción</td>   <td><?= e($pedido->getDescripcion()) ?></td></tr>
                <tr><td>Tipo de pedido</td><td><?= e($pedido->getTipo()) ?></td></tr>
                <tr><td>Producto</td>      <td><?= e($pedido->getProducto()) ?></td></tr>
                <tr><td>Unidades</td>      <td><?= $pedido->getUnidades() ?></td></tr>
                <tr><td>Observaciones</td> <td><?= e($pedido->getObservaciones() ?: "Sin observaciones") ?></td></tr>
                <tr><td>Fecha</td>         <td><?= $pedido->getFecha() ?></td></tr>
                <tr><td>Estado</td>        <td><?= $pedido->getEstado() ?></td></tr>
            </table>

            <!-- Paso de variable por GET (URL) hacia la página de seguimiento -->
            <p style="margin-top: 20px;">
                <a href="buscar_pedidos.php?codigo=<?= urlencode($pedido->getId()) ?>">
                    Ver seguimiento de este pedido →
                </a>
            </p>
        <?php endif; ?>
    </main>

    <?php include "pie.php"; ?>   <!-- NUEVO -->
</body>
</html>