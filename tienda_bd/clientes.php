<?php
$titulo = 'Clientes';
require_once __DIR__ . '/includes/conexion.php';
$pdo = conectar();

$errores = [];
$datos = ['nombre' => '', 'email' => '', 'direccion' => ''];

// ---------- Procesamiento del formulario (INSERT) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']    = trim($_POST['nombre'] ?? '');
    $datos['email']     = trim($_POST['email'] ?? '');
    $datos['direccion'] = trim($_POST['direccion'] ?? '');

    if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
        $errores[] = 'El nombre es obligatorio (máx. 100 caracteres).';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingrese un email válido.';
    }
    if ($datos['direccion'] === '' || mb_strlen($datos['direccion']) > 200) {
        $errores[] = 'La dirección es obligatoria (máx. 200 caracteres).';
    }

    if (!$errores) {
        try {
            $stmt = $pdo->prepare('INSERT INTO cliente (nombre, email, direccion)
                                   VALUES (:nombre, :email, :direccion)');
            $stmt->execute([
                ':nombre'    => $datos['nombre'],
                ':email'     => mb_strtolower($datos['email']),
                ':direccion' => $datos['direccion'],
            ]);
            header('Location: clientes.php?ok=1');
            exit;
        } catch (PDOException $ex) {
            // 23000 = violación de restricción (email UNIQUE repetido)
            if ($ex->getCode() === '23000') {
                $errores[] = 'Ya existe un cliente con ese email.';
            } else {
                throw $ex;
            }
        }
    }
}

// ---------- Consulta simple para mostrar la tabla ----------
$clientes = $pdo->query('SELECT * FROM cliente ORDER BY id_cliente')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="tarjeta">
    <h2>Registrar cliente</h2>

    <?php if (isset($_GET['ok'])): ?>
        <p class="alerta exito">Cliente registrado correctamente.</p>
    <?php endif; ?>
    <?php foreach ($errores as $err): ?>
        <p class="alerta error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form id="formCliente" action="clientes.php" method="post" novalidate>
        <div class="campo">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" value="<?= e($datos['nombre']) ?>">
            <small class="msg"></small>
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="120" value="<?= e($datos['email']) ?>">
            <small class="msg"></small>
        </div>
        <div class="campo">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" maxlength="200" value="<?= e($datos['direccion']) ?>">
            <small class="msg"></small>
        </div>
        <button type="submit" class="boton">Guardar cliente</button>
    </form>
</section>

<section class="tarjeta">
    <h2>Clientes registrados</h2>
    <p class="sql">SELECT * FROM cliente ORDER BY id_cliente;</p>
    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Dirección</th></tr>
        </thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?= e($c['id_cliente']) ?></td>
                <td><?= e($c['nombre']) ?></td>
                <td><?= e($c['email']) ?></td>
                <td><?= e($c['direccion']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$clientes): ?>
            <tr><td colspan="4" class="vacio">Aún no hay clientes.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
