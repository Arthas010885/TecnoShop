<?php
require_once "sesion.php";      // NUEVO: inicia la sesión segura (siempre primero)
require_once "funciones.php";   // Los productos y funciones vienen de aquí

// ---------- NUEVO (ACTIVIDAD 2): búsqueda personalizada guardada en la sesión ----------
// Los criterios quedan en $_SESSION["filtros"], así el cliente no los pierde
// cuando va al carrito, a las reseñas o vuelve más tarde.
if (isset($_GET["limpiar"])) {
    unset($_SESSION["filtros"]);
} elseif (isset($_GET["buscar"])) {
    $_SESSION["filtros"] = [
        "texto" => trim($_GET["texto"] ?? ""),
        "max"   => (int) ($_GET["max"] ?? 0),
        "orden" => $_GET["orden"] ?? "nombre",
    ];
}
$filtros = $_SESSION["filtros"] ?? ["texto" => "", "max" => 0, "orden" => "nombre"];

$lista = array_filter($productos, function ($p) use ($filtros) {
    if ($filtros["texto"] !== "" && mb_stripos($p["nombre"], $filtros["texto"]) === false) return false;
    if ($filtros["max"] > 0 && $p["precio"] > $filtros["max"]) return false;
    return true;
});
usort($lista, function ($a, $b) use ($filtros) {
    if ($filtros["orden"] === "menor") return $a["precio"] <=> $b["precio"];
    if ($filtros["orden"] === "mayor") return $b["precio"] <=> $a["precio"];
    return strcmp($a["nombre"], $b["nombre"]);
});
// ---------- FIN NUEVO ----------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Inicio</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Tu tienda de tecnología en línea</p>
    </header>

    <?php include "menu.php"; ?>   <!-- NUEVO: reemplaza el <nav> que estaba aquí -->

    <main>
        <h2>Nuestros productos</h2>

        <!-- NUEVO (ACTIVIDAD 2): formulario de búsqueda personalizada -->
        <form class="filtros" action="index.php" method="GET">
            <div>
                <label for="texto">Buscar:</label>
                <input type="text" name="texto" id="texto" placeholder="Ej: mouse"
                       value="<?= e($filtros["texto"]) ?>">
            </div>
            <div>
                <label for="max">Precio máximo:</label>
                <input type="number" name="max" id="max" min="0" step="1000"
                       value="<?= $filtros["max"] ?: "" ?>">
            </div>
            <div>
                <label for="orden">Ordenar por:</label>
                <select name="orden" id="orden">
                    <option value="nombre" <?= $filtros["orden"] === "nombre" ? "selected" : "" ?>>Nombre</option>
                    <option value="menor"  <?= $filtros["orden"] === "menor"  ? "selected" : "" ?>>Menor precio</option>
                    <option value="mayor"  <?= $filtros["orden"] === "mayor"  ? "selected" : "" ?>>Mayor precio</option>
                </select>
            </div>
            <div class="botones">
                <button type="submit" name="buscar" value="1">Buscar</button>
                <a class="boton-secundario" href="index.php?limpiar=1">Limpiar</a>
            </div>
        </form>

        <?php if (isset($_SESSION["filtros"])): ?>
            <p class="nota">Tus criterios de búsqueda quedaron guardados en la sesión.</p>
        <?php endif; ?>
        <!-- FIN NUEVO -->

        <div class="productos">
            <?php if (empty($lista)): ?>
                <p>No hay productos que coincidan con tu búsqueda.</p>
            <?php endif; ?>

            <?php foreach ($lista as $p): ?>
                <?php $promedio = promedioCalificacion($p["id"]); ?>
                <div class="tarjeta">
                    <h3><?= $p["nombre"] ?></h3>
                    <p class="precio">$<?= number_format($p["precio"], 0, ",", ".") ?></p>

                    <!-- Calificación promedio del producto -->
                    <p>
                        <?php if ($promedio > 0): ?>
                            <span class="estrellas"><?= mostrarEstrellas($promedio) ?></span>
                            <?= $promedio ?> / 5
                        <?php else: ?>
                            <small>Sin reseñas todavía</small>
                        <?php endif; ?>
                    </p>

                    <!-- NUEVO (ACTIVIDAD 3): botón para agregar al carrito -->
                    <form class="form-carrito" action="carrito.php" method="POST">
                        <?= campoCsrf() ?>
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="id" value="<?= $p["id"] ?>">
                        <label for="cant<?= $p["id"] ?>">Cantidad:</label>
                        <input type="number" name="cantidad" id="cant<?= $p["id"] ?>" value="1" min="1" max="10">
                        <button type="submit">Agregar al carrito</button>
                    </form>
                    <!-- FIN NUEVO -->

                    <!-- Enlace para calificar este producto -->
                    <a href="resenas.php?producto=<?= $p["id"] ?>">Calificar producto</a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php include "pie.php"; ?>   <!-- NUEVO: reemplaza el <footer> -->
</body>
</html>
