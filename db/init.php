<?php
// db/init.php — MySQL connection via PDO

define('DB_HOST', 'localhost');
define('DB_NAME', 'embs');       // MySQL database name
define('DB_USER', 'root');       // XAMPP default MySQL user
define('DB_PASS', '');           // XAMPP default MySQL password (empty)
define('DB_PORT', '3306');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
