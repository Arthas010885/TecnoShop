<?php
$titulo = 'Disponibilidad';
require_once __DIR__ . '/includes/conexion.php';
$pdo = conectar();

// Filtros opcionales enviados por GET (búsqueda y solo disponibles)
$busqueda     = trim($_GET['q'] ?? '');
$soloConStock = isset($_GET['disponibles']);

/*
 * Consulta compleja: por cada producto calcula
 *  - unidades vendidas y monto vendido (LEFT JOIN + SUM sobre COMPRA)
 *  - cantidad de clientes distintos que lo compraron (COUNT DISTINCT)
 *  - estado de disponibilidad según el stock (CASE)
 * LEFT JOIN incluye también los productos que aún no tienen compras.
 */
$sql = "SELECT  p.id_producto,
                p.nombre,
                p.descripcion,
                p.precio,
                p.stock,
                COALESCE(SUM(c.cantidad), 0)      AS unidades_vendidas,
                COALESCE(SUM(c.total), 0)         AS monto_vendido,
                COUNT(DISTINCT c.id_cliente)      AS clientes_distintos,
                CASE
                    WHEN p.stock = 0  THEN 'Agotado'
                    WHEN p.stock <= 5 THEN 'Últimas unidades'
                    ELSE 'Disponible'
                END                               AS estado
        FROM producto p
        LEFT JOIN compra c ON c.id_producto = p.id_producto
        WHERE (p.nombre LIKE :q1 OR p.descripcion LIKE :q2)";
if ($soloConStock) {
    $sql .= " AND p.stock > 0";
}
$sql .= " GROUP BY p.id_producto, p.nombre, p.descripcion, p.precio, p.stock
          ORDER BY p.stock DESC, p.nombre";

$stmt = $pdo->prepare($sql);
$like = '%' . $busqueda . '%';
$stmt->execute([':q1' => $like, ':q2' => $like]);
$productos = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="tarjeta">
    <h2>Disponibilidad de productos</h2>
    <form id="formBuscar" class="buscador" action="disponibilidad.php" method="get">
        <input type="search" name="q" placeholder="Buscar por nombre o descripción..." value="<?= e($busqueda) ?>">
        <label class="check">
            <input type="checkbox" name="disponibles" <?= $soloConStock ? 'checked' : '' ?>> Solo con stock
        </label>
        <button type="submit" class="boton">Filtrar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Producto</th><th>Precio</th><th>Stock</th>
                <th>Unid. vendidas</th><th>Monto vendido</th><th>Clientes</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p):
            $clase = $p['estado'] === 'Agotado' ? 'agotado' : ($p['estado'] === 'Disponible' ? 'ok' : 'bajo'); ?>
            <tr>
                <td><?= e($p['id_producto']) ?></td>
                <td><strong><?= e($p['nombre']) ?></strong><br><small><?= e($p['descripcion']) ?></small></td>
                <td class="num"><?= clp($p['precio']) ?></td>
                <td class="num"><?= e($p['stock']) ?></td>
                <td class="num"><?= e($p['unidades_vendidas']) ?></td>
                <td class="num"><?= clp($p['monto_vendido']) ?></td>
                <td class="num"><?= e($p['clientes_distintos']) ?></td>
                <td><span class="estado <?= $clase ?>"><?= e($p['estado']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$productos): ?>
            <tr><td colspan="8" class="vacio">No se encontraron productos.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
