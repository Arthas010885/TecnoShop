<?php
require_once "funciones.php";
require_once "Pedido.php";

// 1) Crear dos pedidos de ejemplo usando la clase
$pedido1 = new Pedido("Regalo de cumpleaños", "Despacho express", "Mouse Inalámbrico", 2, "Envolver para regalo");
$pedido2 = new Pedido("Equipo para oficina", "Retiro en tienda", "Monitor 24 pulgadas", 1);

// 2) Validar y guardar
foreach ([$pedido1, $pedido2] as $p) {
    if (empty($p->validar())) {
        $p->guardar();
    }
}

// 3) Búsqueda personalizada
$resultados = Pedido::buscar(["tipo" => "express"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TecnoShop - Prueba clase Pedido</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header><h1>TecnoShop</h1><p>Prueba de la clase Pedido</p></header>
    <main>
        <h2>Pedidos creados</h2>
        <div class="tarjeta">
            <p><?= $pedido1->resumen() ?></p>
            <p><?= $pedido2->resumen() ?></p>
        </div>

        <h2 style="margin-top:20px;">Búsqueda: pedidos con tipo "express"</h2>
        <div class="tarjeta">
            <?php foreach ($resultados as $r): ?>
                <p><?= $r->resumen() ?></p>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>