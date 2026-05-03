<?php
// conexion/conexion.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'proyecto1');   // mismo nombre que tienes ahora
define('DB_USER', 'root');
define('DB_PASS', '');            // XAMPP por defecto no tiene contraseña

function conectar(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e) {
        error_log('Error BD: ' . $e->getMessage());
        die('No se pudo conectar a la base de datos.');
    }

    return $pdo;
}