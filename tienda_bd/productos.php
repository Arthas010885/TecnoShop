<?php
$titulo = 'Productos';
require_once __DIR__ . '/includes/conexion.php';
$pdo = conectar();

$errores = [];
$datos = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'stock' => ''];

// ---------- Procesamiento del formulario (INSERT) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']      = trim($_POST['nombre'] ?? '');
    $datos['descripcion'] = trim($_POST['descripcion'] ?? '');
    $datos['precio']      = trim($_POST['precio'] ?? '');
    $datos['stock']       = trim($_POST['stock'] ?? '');

    // Validación en el servidor (no se confía solo en JavaScript)
    if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
        $errores[] = 'El nombre es obligatorio (máx. 100 caracteres).';
    }
    if ($datos['descripcion'] === '' || mb_strlen($datos['descripcion']) > 255) {
        $errores[] = 'La descripción es obligatoria (máx. 255 caracteres).';
    }
    $precio = filter_var($datos['precio'], FILTER_VALIDATE_FLOAT);
    if ($precio === false || $precio <= 0) {
        $errores[] = 'El precio debe ser un número mayor que 0.';
    }
    $stock = filter_var($datos['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($stock === false) {
        $errores[] = 'El stock debe ser un número entero mayor o igual a 0.';
    }

    if (!$errores) {
        $sql = 'INSERT INTO producto (nombre, descripcion, precio, stock)
                VALUES (:nombre, :descripcion, :precio, :stock)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'      => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio'      => $precio,
            ':stock'       => $stock,
        ]);
        // Patrón POST/Redirect/GET: evita duplicar el registro al recargar
        header('Location: productos.php?ok=1');
        exit;
    }
}

// ---------- Consulta simple para mostrar la tabla ----------
$productos = $pdo->query('SELECT * FROM producto ORDER BY id_producto')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="tarjeta">
    <h2>Registrar producto</h2>

    <?php if (isset($_GET['ok'])): ?>
        <p class="alerta exito">Producto registrado correctamente.</p>
    <?php endif; ?>
    <?php foreach ($errores as $err): ?>
        <p class="alerta error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form id="formProducto" action="productos.php" method="post" novalidate>
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" value="<?= e($datos['nombre']) ?>">
            <small class="msg"></small>
        </div>
        <div class="campo">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" maxlength="255" rows="3"><?= e($datos['descripcion']) ?></textarea>
            <small class="msg"></small>
        </div>
        <div class="fila">
            <div class="campo">
                <label for="precio">Precio (CLP)</label>
                <input type="number" id="precio" name="precio" min="1" step="1" value="<?= e($datos['precio']) ?>">
                <small class="msg"></small>
            </div>
            <div class="campo">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" min="0" step="1" value="<?= e($datos['stock']) ?>">
                <small class="msg"></small>
            </div>
        </div>
        <button type="submit" class="boton">Guardar producto</button>
    </form>
</section>

<section class="tarjeta">
    <h2>Productos registrados</h2>
    <p class="sql">SELECT * FROM producto ORDER BY id_producto;</p>
    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Precio</th><th>Stock</th></tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= e($p['id_producto']) ?></td>
                <td><?= e($p['nombre']) ?></td>
                <td><?= e($p['descripcion']) ?></td>
                <td class="num"><?= clp($p['precio']) ?></td>
                <td class="num"><?= e($p['stock']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$productos): ?>
            <tr><td colspan="5" class="vacio">Aún no hay productos.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
