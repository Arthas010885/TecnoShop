<?php
/**
 * Conexión segura PHP - MySQL usando PDO.
 * - Charset utf8mb4 en el DSN
 * - Excepciones activadas (ERRMODE_EXCEPTION)
 * - Sentencias preparadas reales (EMULATE_PREPARES = false) para evitar inyección SQL
 * - En producción se mostraría un mensaje genérico y se usaría un usuario con privilegios mínimos
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'tienda');
define('DB_USER', 'root');   // XAMPP (entorno local de desarrollo)
define('DB_PASS', '');       // XAMPP trae root sin contraseña

function conectar(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        return $pdo;
    } catch (PDOException $e) {
        error_log('Error de conexión: ' . $e->getMessage());
        http_response_code(500);
        exit('No fue posible conectar con la base de datos: ' . htmlspecialchars($e->getMessage()));
    }
}

/** Escapa texto antes de imprimirlo en HTML (previene XSS). */
function e($texto): string
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

/** Formatea un monto en pesos chilenos. */
function clp($monto): string
{
    return '$' . number_format((float)$monto, 0, ',', '.');
}