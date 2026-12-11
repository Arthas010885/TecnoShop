<?php
require_once "sesion.php";      // NUEVO: sesión segura
require_once "funciones.php";   // catálogo de productos
require_once "Pedido.php";      // clase Pedido (usamos sus tipos de pedido)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Registrar pedido</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>TecnoShop</h1>
        <p>Registro de pedidos</p>
    </header>

    <?php include "menu.php"; ?>   <!-- NUEVO: menú con carrito y usuario -->

    <main>
        <h2>Registrar pedido de un producto</h2>

        <!-- Formulario basado en las propiedades de la clase Pedido -->
        <form action="procesar_pedido.php" method="POST">
            <?= campoCsrf() ?>   <!-- NUEVO (M4): token contra CSRF -->

            <!-- Propiedad: descripcion -->
            <label for="descripcion">Descripción del pedido:</label>
            <input type="text" name="descripcion" id="descripcion"
                   placeholder="Ej: Regalo de cumpleaños" minlength="5" maxlength="100" required>

            <!-- Propiedad: tipo (las opciones vienen de la constante Pedido::TIPOS) -->
            <label for="tipo">Tipo de pedido:</label>
            <select name="tipo" id="tipo" required>
                <option value="">-- Seleccione el tipo --</option>
                <?php foreach (Pedido::TIPOS as $tipo): ?>
                    <option value="<?= $tipo ?>"><?= $tipo ?></option>
                <?php endforeach; ?>
            </select>

            <!-- Propiedad: producto (las opciones vienen del catálogo) -->
            <label for="producto">Producto:</label>
            <select name="producto" id="producto" required>
                <option value="">-- Seleccione un producto --</option>
                <?php foreach ($productos as $p): ?>
                    <option value="<?= $p["nombre"] ?>">
                        <?= $p["nombre"] ?> - $<?= number_format($p["precio"], 0, ",", ".") ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Propiedad: unidades -->
            <label for="unidades">Unidades:</label>
            <input type="number" name="unidades" id="unidades" min="1" max="100" value="1" required>

            <!-- Propiedad: observaciones (opcional) -->
            <label for="observaciones">Observaciones (opcional):</label>
            <textarea name="observaciones" id="observaciones" rows="3"
                      placeholder="Ej: Entregar en conserjería"></textarea>

            <button type="submit">Registrar pedido</button>
        </form>
    </main>

    <?php include "pie.php"; ?>   <!-- NUEVO -->
</body>
</html>