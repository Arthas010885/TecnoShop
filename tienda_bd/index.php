<?php
$titulo = 'Inicio';
require_once __DIR__ . '/includes/conexion.php';
$pdo = conectar();

// Pequeño resumen con consultas simples de conteo
$resumen = $pdo->query("SELECT
    (SELECT COUNT(*) FROM producto) AS productos,
    (SELECT COUNT(*) FROM cliente)  AS clientes,
    (SELECT COUNT(*) FROM compra)   AS compras,
    (SELECT COALESCE(SUM(total),0) FROM compra) AS ventas")->fetch();

require __DIR__ . '/includes/header.php';
?>
<section class="tarjeta">
    <h2>Panel de gestión de compras</h2>
    <p>Conexión con la base de datos <strong>TIENDA</strong> establecida correctamente mediante PDO.</p>
    <div class="indicadores">
        <a class="indicador" href="productos.php"><span><?= e($resumen['productos']) ?></span>Productos</a>
        <a class="indicador" href="clientes.php"><span><?= e($resumen['clientes']) ?></span>Clientes</a>
        <a class="indicador" href="compras.php"><span><?= e($resumen['compras']) ?></span>Compras</a>
        <a class="indicador" href="disponibilidad.php"><span><?= clp($resumen['ventas']) ?></span>Ventas totales</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
