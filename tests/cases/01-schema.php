<?php
require_once __DIR__ . '/../../src/database.php';
// Adaptador exclusivo de pruebas: usa el mismo esquema y una base efímera.
$testDb = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$testDb->exec('PRAGMA foreign_keys=ON');
$sql = file_get_contents(__DIR__ . '/../../database/schema.sql');
$sql = str_replace('INT AUTO_INCREMENT PRIMARY KEY','INTEGER PRIMARY KEY', $sql);
$sql = preg_replace("/ENUM\\([^)]+\\)/", 'TEXT', $sql);
$testDb->exec($sql);
check((int)$testDb->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table'")->fetchColumn() === 5, 'Cinco tablas creadas');
try {
    $testDb->exec('INSERT INTO line_stops VALUES (88,99,1)');
    check(false,'Asociación inválida aceptada');
} catch (PDOException $e) { check(true,'Clave foránea bloquea el trayecto inexistente'); }
