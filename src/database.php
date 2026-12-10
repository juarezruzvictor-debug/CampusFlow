<?php
function db(): PDO {
    static $connection = null;
    if ($connection) return $connection;
    $path = __DIR__ . '/../config/database.php';
    if (!is_file($path)) throw new RuntimeException('Falta la configuración local.');
    $config = require $path;
    $connection = new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    if ($connection->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') $connection->exec("SET time_zone = '+00:00'");
    return $connection;
}
function query(PDO $pdo, string $sql, array $params = []): PDOStatement {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
