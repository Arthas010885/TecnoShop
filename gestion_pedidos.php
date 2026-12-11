<?php
// ============================================================
//  gestion_pedidos.php  -  Panel para ver todos los pedidos
//  y cambiar su estado (Recibido, Pagado, Enviado, Entregado...)
// ============================================================

require_once __DIR__ . "/Pedido.php";

// Función corta para mostrar texto de forma segura (evita XSS)
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
}

$mensaje = "";
$tipoMensaje = "";

// ----- 1. Si se envió el formulario, se cambia el estado -----
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = $_POST["id"] ?? "";
    $estado = $_POST["estado"] ?? "";

    if (Pedido::actualizarEstado($id, $estado)) {
        $mensaje = "El pedido $id ahora está en estado \"$estado\".";
        $tipoMensaje = "ok";
    } else {
        $mensaje = "No se pudo actualizar el pedido. Revise el código y el estado.";
        $tipoMensaje = "error";
    }
}

// ----- 2. Filtro opcional por estado -----
$filtro = $_GET["filtro"] ?? "";
if ($filtro !== "" && in_array($filtro, Pedido::ESTADOS)) {
    $pedidos = Pedido::buscar(["estado" => $filtro]);
} else {
    $filtro  = "";
    $pedidos = Pedido::obtenerTodos();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de pedidos - TecnoShop</title>
    <style>
        body    { font-family: Arial, sans-serif; margin: 30px; }
        table   { border-collapse: collapse; width: 100%; }
        th, td  { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th      { background: #f0f0f0; }
        .ok     { background: #d4edda; padding: 10px; margin-bottom: 15px; }
        .error  { background: #f8d7da; padding: 10px; margin-bottom: 15px; }
    </style>
</head>
<body>

<h1>Gestión de pedidos</h1>

<?php if ($mensaje !== ""): ?>
    <div class="<?= $tipoMensaje ?>"><?= e($mensaje) ?></div>
<?php endif; ?>

<!-- Filtro por estado -->
<form method="get">
    <label>Mostrar:
        <select name="filtro" onchange="this.form.submit()">
            <option value="">Todos los estados</option>
            <?php foreach (Pedido::ESTADOS as $est): ?>
                <option value="<?= e($est) ?>" <?= $est === $filtro ? "selected" : "" ?>>
                    <?= e($est) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
</form>
<br>

<?php if (empty($pedidos)): ?>
    <p>No hay pedidos para mostrar.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Código</th>
            <th>Fecha</th>
            <th>Producto</th>
            <th>Unidades</th>
            <th>Tipo</th>
            <th>Estado actual</th>
            <th>Cambiar estado</th>
        </tr>
        <?php foreach ($pedidos as $p): ?>
            <tr>
                <td><?= e($p->getId()) ?></td>
                <td><?= e($p->getFecha()) ?></td>
                <td><?= e($p->getProducto()) ?></td>
                <td><?= $p->getUnidades() ?></td>
                <td><?= e($p->getTipo()) ?></td>
                <td><strong><?= e($p->getEstado()) ?></strong></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="id" value="<?= e($p->getId()) ?>">
                        <select name="estado">
                            <?php foreach (Pedido::ESTADOS as $est): ?>
                                <option value="<?= e($est) ?>" <?= $est === $p->getEstado() ? "selected" : "" ?>>
                                    <?= e($est) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Guardar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<p><a href="index.php">Volver al inicio</a></p>

</body>
</html>