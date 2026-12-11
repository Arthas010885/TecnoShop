<?php
require_once __DIR__ . '/conexion.php';
$titulo = $titulo ?? 'TecnoShop';
$actual = basename($_SERVER['PHP_SELF']);
$menu = [
    'index.php'           => 'Inicio',
    'productos.php'       => 'Productos',
    'clientes.php'        => 'Clientes',
    'compras.php'         => 'Compras',
    'disponibilidad.php'  => 'Disponibilidad',
    'reporte_clientes.php'=> 'Clientes frecuentes',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | TecnoShop</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="cabecera">
    <h1 class="logo">Tecno<span>Shop</span></h1>
    <nav>
        <ul class="menu">
            <?php foreach ($menu as $url => $texto): ?>
                <li><a href="<?= $url ?>" class="<?= $actual === $url ? 'activo' : '' ?>"><?= $texto ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
<main class="contenedor">
