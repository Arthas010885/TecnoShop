<?php
$titulo = 'Clientes frecuentes';
require_once __DIR__ . '/includes/conexion.php';
$pdo = conectar();

// Mínimo de compras (por defecto: más de 2). Se valida como entero.
$minimo = filter_input(INPUT_GET, 'minimo', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if ($minimo === null || $minimo === false) {
    $minimo = 2;
}

/*
 * Consulta avanzada: número de compras por cliente.
 * - INNER JOIN entre CLIENTE y COMPRA (relación por id_cliente)
 * - GROUP BY por cliente + funciones de agregación
 * - HAVING filtra los grupos: solo clientes con MÁS de :minimo compras
 */
$sql = "SELECT  cl.id_cliente,
                cl.nombre,
                cl.email,
                COUNT(co.id_compra)  AS numero_compras,
                SUM(co.cantidad)     AS unidades,
                SUM(co.total)        AS total_gastado,
                MAX(co.fecha)        AS ultima_compra
        FROM cliente cl
        INNER JOIN compra co ON co.id_cliente = cl.id_cliente
        GROUP BY cl.id_cliente, cl.nombre, cl.email
        HAVING COUNT(co.id_compra) > :minimo
        ORDER BY numero_compras DESC, total_gastado DESC";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':minimo', $minimo, PDO::PARAM_INT);
$stmt->execute();
$clientes = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="tarjeta">
    <h2>Clientes con más de <?= e($minimo) ?> compras</h2>

    <form id="formReporte" class="buscador" action="reporte_clientes.php" method="get" novalidate>
        <label for="minimo">Mostrar clientes con más de</label>
        <input type="number" id="minimo" name="minimo" min="0" step="1" value="<?= e($minimo) ?>" class="corto">
        <span>compras</span>
        <button type="submit" class="boton">Consultar</button>
        <small class="msg"></small>
    </form>

    <pre class="sql">SELECT cl.id_cliente, cl.nombre, cl.email, COUNT(co.id_compra) AS numero_compras,
       SUM(co.cantidad) AS unidades, SUM(co.total) AS total_gastado, MAX(co.fecha) AS ultima_compra
FROM cliente cl INNER JOIN compra co ON co.id_cliente = cl.id_cliente
GROUP BY cl.id_cliente, cl.nombre, cl.email
HAVING COUNT(co.id_compra) > <?= e($minimo) ?>

ORDER BY numero_compras DESC, total_gastado DESC;</pre>

    <table>
        <thead>
            <tr><th>ID</th><th>Cliente</th><th>Email</th><th>N° compras</th><th>Unidades</th><th>Total gastado</th><th>Última compra</th></tr>
        </thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?= e($c['id_cliente']) ?></td>
                <td><?= e($c['nombre']) ?></td>
                <td><?= e($c['email']) ?></td>
                <td class="num"><strong><?= e($c['numero_compras']) ?></strong></td>
                <td class="num"><?= e($c['unidades']) ?></td>
                <td class="num"><?= clp($c['total_gastado']) ?></td>
                <td><?= e(date('d-m-Y', strtotime($c['ultima_compra']))) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$clientes): ?>
            <tr><td colspan="7" class="vacio">Ningún cliente supera ese número de compras.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
