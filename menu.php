<?php
// ============================================================
//  menu.php  -  NUEVO
//  Menú común de todas las páginas. Antes el <nav> estaba copiado
//  en cada archivo; ahora se incluye con:  include "menu.php";
//  Muestra el carrito y el usuario que está guardado en la sesión.
// ============================================================
?>
<nav>
    <a href="index.php">Inicio</a>
    <a href="resenas.php">Reseñas</a>
    <a href="registro_pedido.php">Registrar pedido</a>
    <a href="buscar_pedidos.php">Buscar pedidos</a>
    <a href="demo_seguridad.php">Seguridad</a>   <!-- NUEVO: demostración Actividad 1 -->
    <a href="demo_sesion.php">Sesión</a>         <!-- NUEVO: demostración Actividad 2 -->
    <a href="carrito.php">🛒 Carrito (<?= totalEnCarrito() ?>)</a>

    <?php if (isset($_SESSION["usuario"])): ?>
        <span class="usuario">Hola, <?= e($_SESSION["usuario"]["nombre"]) ?></span>
        <a href="logout.php">Cerrar sesión</a>
    <?php else: ?>
        <a href="login.php">Iniciar sesión</a>
    <?php endif; ?>
</nav>

<?php if (!empty($_SESSION["aviso"])): ?>
    <!-- Mensaje de un solo uso guardado en la sesión ("flash message") -->
    <div class="aviso" role="alert"><?= e($_SESSION["aviso"]) ?></div>
    <?php unset($_SESSION["aviso"]); ?>
<?php endif; ?>
