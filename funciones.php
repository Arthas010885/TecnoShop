<?php
// ============================================================
//  funciones.php  -  Datos y funciones de reseñas de la tienda
// ============================================================

date_default_timezone_set("America/Santiago");

// Ruta del archivo donde se guardan las reseñas
define("ARCHIVO_RESENAS", __DIR__ . "/datos/resenas.json");

// Catálogo de productos de la tienda
$productos = [
    ["id" => 1, "nombre" => "Audífonos Bluetooth", "precio" => 24990],
    ["id" => 2, "nombre" => "Teclado Mecánico",    "precio" => 39990],
    ["id" => 3, "nombre" => "Mouse Inalámbrico",   "precio" => 14990],
    ["id" => 4, "nombre" => "Monitor 24 pulgadas", "precio" => 129990],
];

/**
 * Busca un producto por su id.
 * Retorna el producto (arreglo) o null si no existe.
 */
function buscarProducto(int $id, array $productos): ?array
{
    foreach ($productos as $producto) {
        if ($producto["id"] === $id) {
            return $producto;
        }
    }
    return null;
}

/**
 * Lee todas las reseñas guardadas en el archivo JSON.
 */
function obtenerResenas(): array
{
    if (!file_exists(ARCHIVO_RESENAS)) {
        return [];
    }
    $resenas = json_decode(file_get_contents(ARCHIVO_RESENAS), true);
    return is_array($resenas) ? $resenas : [];
}

/**
 * FUNCIÓN PRINCIPAL DE LA ACTIVIDAD 1
 * Valida y guarda la calificación y reseña de un producto.
 * Retorna un arreglo de errores (vacío si se guardó correctamente).
 */
function guardarResena(int $idProducto, string $nombre, int $calificacion,
                       string $comentario, array $productos): array
{
    $errores = [];
    $nombre = trim($nombre);
    $comentario = trim($comentario);

    // Validaciones
    if (buscarProducto($idProducto, $productos) === null) {
        $errores[] = "Debe seleccionar un producto válido.";
    }
    if ($nombre === "") {
        $errores[] = "Debe ingresar su nombre.";
    }
    if ($calificacion < 1 || $calificacion > 5) {
        $errores[] = "La calificación debe estar entre 1 y 5 estrellas.";
    }
    if (mb_strlen($comentario) < 10) {
        $errores[] = "El comentario debe tener al menos 10 caracteres.";
    }

    if (!empty($errores)) {
        return $errores;
    }

    // Se agrega la nueva reseña y se guarda en el archivo
    $resenas = obtenerResenas();
    $resenas[] = [
        "id_producto"  => $idProducto,
        "nombre"       => $nombre,
        "calificacion" => $calificacion,
        "comentario"   => $comentario,
        "fecha"        => date("d-m-Y H:i"),
    ];
    file_put_contents(
        ARCHIVO_RESENAS,
        json_encode($resenas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    return [];
}

/**
 * Retorna solo las reseñas de un producto.
 */
function resenasPorProducto(int $idProducto): array
{
    return array_filter(obtenerResenas(), function ($r) use ($idProducto) {
        return $r["id_producto"] === $idProducto;
    });
}

/**
 * Calcula el promedio de calificaciones de un producto.
 */
function promedioCalificacion(int $idProducto): float
{
    $resenas = resenasPorProducto($idProducto);
    if (count($resenas) === 0) {
        return 0;
    }
    $suma = array_sum(array_column($resenas, "calificacion"));
    return round($suma / count($resenas), 1);
}

/**
 * Convierte un número (1 a 5) en estrellas: ★★★☆☆
 */
function mostrarEstrellas(float $calificacion): string
{
    $llenas = (int) round($calificacion);
    return str_repeat("★", $llenas) . str_repeat("☆", 5 - $llenas);
}