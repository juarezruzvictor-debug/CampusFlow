<?php
require_once __DIR__ . '/database.php';
function routes(PDO $pdo): array {
    return query($pdo, 'SELECT id,code,name,direction FROM `lines` WHERE active=1 ORDER BY code,direction')->fetchAll();
}
function routeStops(PDO $pdo): array {
    return query($pdo, 'SELECT ls.line_id,s.id,s.name FROM line_stops ls JOIN stops s ON s.id=ls.stop_id JOIN `lines` l ON l.id=ls.line_id WHERE l.active=1 ORDER BY ls.line_id,ls.stop_order')->fetchAll();
}
function validRoute(PDO $pdo, int $lineId, int $stopId, string $code): bool {
    return (bool)query($pdo,'SELECT 1 FROM line_stops ls JOIN `lines` l ON l.id=ls.line_id WHERE ls.line_id=? AND ls.stop_id=? AND l.code=? AND l.active=1',[$lineId,$stopId,$code])->fetchColumn();
}
