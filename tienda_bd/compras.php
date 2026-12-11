<?php
$titulo = 'Compras';
require_once __DIR__ . '/includes/conexion.php';
$pdo = conectar();

$errores = [];

// ---------- Registrar compra usando PRODUCTO y CLIENTE existentes ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCliente  = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
    $idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
    $cantidad   = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if (!$idCliente)  { $errores[] = 'Seleccione un cliente.'; }
    if (!$idProducto) { $errores[] = 'Seleccione un producto.'; }
    if (!$cantidad)   { $errores[] = 'La cantidad debe ser un entero mayor o igual a 1.'; }

    if (!$errores) {
        try {
            // Transacción: la compra y el descuento de stock se guardan juntos o no se guarda nada
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('SELECT COUNT(*) FROM cliente WHERE id_cliente = ?');
            $stmt->execute([$idCliente]);
            if (!$stmt->fetchColumn()) {
                throw new RuntimeException('El cliente seleccionado no existe.');
            }

            // FOR UPDATE bloquea la fila del producto mientras se registra la compra
            $stmt = $pdo->prepare('SELECT precio, stock FROM producto WHERE id_producto = ? FOR UPDATE');
            $stmt->execute([$idProducto]);
            $producto = $stmt->fetch();
            if (!$producto) {
                throw new RuntimeException('El producto seleccionado no existe.');
            }
            if ($producto['stock'] < $cantidad) {
                throw new RuntimeException('Stock insuficiente: solo quedan ' . $producto['stock'] . ' unidades.');
            }

            // El total se calcula en el servidor (no se confía en el valor del navegador)
            $total = $producto['precio'] * $cantidad;

            $stmt = $pdo->prepare('INSERT INTO compra (cantidad, total, fecha, id_producto, id_cliente)
                                   VALUES (:cantidad, :total, NOW(), :id_producto, :id_cliente)');
            $stmt->execute([
                ':cantidad'    => $cantidad,
                ':total'       => $total,
                ':id_producto' => $idProducto,
                ':id_cliente'  => $idCliente,
            ]);

            $stmt = $pdo->prepare('UPDATE producto SET stock = stock - ? WHERE id_producto = ?');
            $stmt->execute([$cantidad, $idProducto]);

            $pdo->commit();
            header('Location: compras.php?ok=1');
            exit;
        } catch (RuntimeException $ex) {
            $pdo->rollBack();
            $errores[] = $ex->getMessage();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            error_log($ex->getMessage());
            $errores[] = 'No se pudo registrar la compra.';
        }
    }
}

// ---------- Datos para los <select> ----------
$clientes  = $pdo->query('SELECT id_cliente, nombre FROM cliente ORDER BY nombre')->fetchAll();
$productos = $pdo->query('SELECT id_producto, nombre, precio, stock FROM producto ORDER BY nombre')->fetchAll();

// ---------- Consulta simple de la tabla COMPRA ----------
$compras = $pdo->query('SELECT * FROM compra ORDER BY id_compra')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="tarjeta">
    <h2>Registrar compra</h2>

    <?php if (isset($_GET['ok'])): ?>
        <p class="alerta exito">Compra registrada y stock actualizado.</p>
    <?php endif; ?>
    <?php foreach ($errores as $err): ?>
        <p class="alerta error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form id="formCompra" action="compras.php" method="post" novalidate>
        <div class="campo">
            <label for="id_cliente">Cliente</label>
            <select id="id_cliente" name="id_cliente">
                <option value="">-- Seleccione --</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= e($c['id_cliente']) ?>"><?= e($c['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
            <small class="msg"></small>
        </div>
        <div class="campo">
            <label for="id_producto">Producto</label>
            <select id="id_producto" name="id_producto">
                <option value="">-- Seleccione --</option>
                <?php foreach ($productos as $p): ?>
                    <option value="<?= e($p['id_producto']) ?>"
                            data-precio="<?= e($p['precio']) ?>"
                            data-stock="<?= e($p['stock']) ?>"
                            <?= $p['stock'] == 0 ? 'disabled' : '' ?>>
                        <?= e($p['nombre']) ?> — <?= clp($p['precio']) ?> (stock: <?= e($p['stock']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="msg"></small>
        </div>
        <div class="fila">
            <div class="campo">
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" min="1" step="1" value="1">
                <small class="msg"></small>
            </div>
            <div class="campo">
                <label>Total estimado</label>
                <output id="totalEstimado" class="total">$0</output>
            </div>
        </div>
        <button type="submit" class="boton">Registrar compra</button>
    </form>
</section>

<section class="tarjeta">
    <h2>Compras registradas (<?= count($compras) ?>)</h2>
    <p class="sql">SELECT * FROM compra ORDER BY id_compra;</p>
    <table>
        <thead>
            <tr><th>ID compra</th><th>Cantidad</th><th>Total</th><th>Fecha</th><th>ID producto</th><th>ID cliente</th></tr>
        </thead>
        <tbody>
        <?php foreach ($compras as $co): ?>
            <tr>
                <td><?= e($co['id_compra']) ?></td>
                <td class="num"><?= e($co['cantidad']) ?></td>
                <td class="num"><?= clp($co['total']) ?></td>
                <td><?= e(date('d-m-Y H:i', strtotime($co['fecha']))) ?></td>
                <td><?= e($co['id_producto']) ?></td>
                <td><?= e($co['id_cliente']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$compras): ?>
            <tr><td colspan="6" class="vacio">Aún no hay compras.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
