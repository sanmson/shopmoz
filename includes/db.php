<?php
/**
 * ShopMoz — Ligação à Base de Dados
 * includes/db.php
 */

define('DB_HOST',    'localhost');
define('DB_PORT',    '3307');      // ← porta corrigida
define('DB_NAME',    'shopmoz');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    die(json_encode(['success' => false, 'msg' => 'Erro de ligação à base de dados.']));
}