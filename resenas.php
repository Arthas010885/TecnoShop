<?php   // CORREGIDO: faltaba esta etiqueta, por eso la página mostraba el código como texto
require_once "sesion.php";      // NUEVO: sesión segura
require_once "funciones.php";

$errores = [];
$exito = false;

// Producto preseleccionado si se llega desde el catálogo (método GET)
$productoElegido = isset($_GET["producto"]) ? (int) $_GET["producto"] : 0;

// Si el formulario fue enviado (método POST), se guarda la reseña
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verificarCsrf();   // NUEVO (M4)
    $productoElegido = (int) ($_POST["producto"] ?? 0);

    $errores = guardarResena(
        $productoElegido,
        $_POST["nombre"] ?? "",
        (int) ($_POST["calificacion"] ?? 0),
        $_POST["comentario"] ?? "",
        $productos
    );
    $exito = empty($errores);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Reseñas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Califica los productos que compraste</p>
    </header>

    <?php include "menu.php"; ?>   <!-- NUEVO: menú con carrito y usuario -->

    <main>
        <h2>Deja tu reseña</h2>

        <?php if ($exito): ?>
            <div class="exito">¡Gracias! Tu reseña fue publicada correctamente.</div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <div class="error">
                <?php foreach ($errores as $error): ?>
                    <p><?= $error ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Formulario de calificación y reseña -->
        <form action="resenas.php" method="POST">
            <?= campoCsrf() ?>   <!-- NUEVO (M4) -->
            <label for="producto">Producto comprado:</label>
            <select name="producto" id="producto" required>
                <option value="">-- Seleccione un producto --</option>
                <?php foreach ($productos as $p): ?>
                    <option value="<?= $p["id"] ?>"
                        <?= $p["id"] === $productoElegido ? "selected" : "" ?>>
                        <?= $p["nombre"] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="nombre">Su nombre:</label>
            <!-- NUEVO: si el usuario inició sesión, su nombre se completa solo -->
            <input type="text" name="nombre" id="nombre" maxlength="50" required
                   value="<?= e($_SESSION["usuario"]["nombre"] ?? "") ?>">

            <label for="calificacion">Calificación:</label>
            <select name="calificacion" id="calificacion" required>
                <option value="5">★★★★★ - Excelente</option>
                <option value="4">★★★★☆ - Muy bueno</option>
                <option value="3">★★★☆☆ - Bueno</option>
                <option value="2">★★☆☆☆ - Regular</option>
                <option value="1">★☆☆☆☆ - Malo</option>
            </select>

            <label for="comentario">Comentario:</label>
            <textarea name="comentario" id="comentario" rows="4"
                      minlength="10" required></textarea>

            <button type="submit">Publicar reseña</button>
        </form>

        <!-- Listado de reseñas por producto -->
        <h2>Opiniones de nuestros clientes</h2>
        <?php foreach ($productos as $p): ?>
            <?php $lista = resenasPorProducto($p["id"]); ?>
            <div class="tarjeta" style="margin-bottom: 20px;">
                <h3><?= $p["nombre"] ?></h3>

                <?php if (count($lista) === 0): ?>
                    <p>Este producto aún no tiene reseñas.</p>
                <?php else: ?>
                    <p>
                        <span class="estrellas"><?= mostrarEstrellas(promedioCalificacion($p["id"])) ?></span>
                        <?= promedioCalificacion($p["id"]) ?> de 5
                        (<?= count($lista) ?> reseña<?= count($lista) > 1 ? "s" : "" ?>)
                    </p>
                    <?php foreach ($lista as $r): ?>
                        <hr style="margin: 10px 0;">
                        <p>
                            <strong><?= htmlspecialchars($r["nombre"]) ?></strong>
                            <span class="estrellas"><?= mostrarEstrellas($r["calificacion"]) ?></span>
                            <small>(<?= $r["fecha"] ?>)</small>
                        </p>
                        <p><?= htmlspecialchars($r["comentario"]) ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </main>

    <?php include "pie.php"; ?>   <!-- NUEVO -->
</body>
</html>