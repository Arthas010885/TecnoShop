<?php
// ============================================================
//  buscar_pedidos.php  -  Seguimiento y búsqueda personalizada
//  de pedidos. Recupera los criterios con el método GET.
// ============================================================
require_once "sesion.php";      // NUEVO: sesión segura
require_once "funciones.php";
require_once "Pedido.php";

// NUEVO (ACTIVIDAD 2): los criterios de búsqueda se guardan en la sesión.
// Si el usuario busca, se guardan; si vuelve a la página sin buscar,
// se recuperan de $_SESSION y no tiene que escribirlos de nuevo.
if (isset($_GET["limpiar"])) {
    unset($_SESSION["busqueda_pedidos"]);
} elseif (isset($_GET["codigo"]) || isset($_GET["producto"]) || isset($_GET["tipo"])) {
    // Recuperación de datos por GET (vienen en la URL)
    $_SESSION["busqueda_pedidos"] = [
        "codigo"   => trim($_GET["codigo"]   ?? ""),
        "producto" => trim($_GET["producto"] ?? ""),
        "tipo"     => trim($_GET["tipo"]     ?? ""),
    ];
}
$criterios = $_SESSION["busqueda_pedidos"] ?? ["codigo" => "", "producto" => "", "tipo" => ""];
$codigo   = $criterios["codigo"];
$producto = $criterios["producto"];
$tipo     = $criterios["tipo"];

// Si se ingresó un código, se busca ese pedido; si no, se usan los filtros
if ($codigo !== "") {
    $encontrado = Pedido::buscarPorId($codigo);
    $resultados = $encontrado ? [$encontrado] : [];
} else {
    $resultados = Pedido::buscar(["producto" => $producto, "tipo" => $tipo]);
}

// NUEVO: la función e() se movió a sesion.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Buscar pedidos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Seguimiento y búsqueda de pedidos</p>
    </header>

    <?php include "menu.php"; ?>   <!-- NUEVO: menú con carrito y usuario -->

    <main>
        <h2>Buscar pedidos</h2>

        <!-- Formulario de búsqueda con método GET -->
        <form action="buscar_pedidos.php" method="GET">
            <label for="codigo">Código de seguimiento:</label>
            <input type="text" name="codigo" id="codigo" placeholder="Ej: PED-A1B2C3"
                   value="<?= e($codigo) ?>">

            <label for="producto">Producto (o parte del nombre):</label>
            <input type="text" name="producto" id="producto" placeholder="Ej: mouse"
                   value="<?= e($producto) ?>">

            <label for="tipo">Tipo de pedido:</label>
            <select name="tipo" id="tipo">
                <option value="">-- Todos --</option>
                <?php foreach (Pedido::TIPOS as $t): ?>
                    <option value="<?= $t ?>" <?= $t === $tipo ? "selected" : "" ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Buscar</button>
            <a class="boton-secundario" href="buscar_pedidos.php?limpiar=1">Limpiar</a>   <!-- NUEVO -->
        </form>

        <?php if (isset($_SESSION["busqueda_pedidos"])): ?>   <!-- NUEVO -->
            <p class="nota">Tu última búsqueda quedó guardada en la sesión.</p>
        <?php endif; ?>

        <h2>Resultados (<?= count($resultados) ?>)</h2>
        <?php if (empty($resultados)): ?>
            <p>No se encontraron pedidos con esos criterios.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Código</th><th>Descripción</th><th>Tipo</th>
                    <th>Producto</th><th>Unidades</th><th>Fecha</th><th>Estado</th>
                </tr>
                <?php foreach ($resultados as $p): ?>
                    <tr>
                        <td><?= $p->getId() ?></td>
                        <td><?= e($p->getDescripcion()) ?></td>
                        <td><?= e($p->getTipo()) ?></td>
                        <td><?= e($p->getProducto()) ?></td>
                        <td><?= $p->getUnidades() ?></td>
                        <td><?= $p->getFecha() ?></td>
                        <td><?= $p->getEstado() ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </main>

    <?php include "pie.php"; ?>   <!-- NUEVO -->
</body>
</html>