<?php
require_once __DIR__ . '/routes.php';
function recentReports(PDO $pdo, int $lineId, int $stopId, ?int $now = null): array {
    $time = $now ?? time();
    return query($pdo,"SELECT type,delay_minutes,description,created_at FROM reports WHERE line_id=? AND stop_id=? AND status='visible' AND created_at BETWEEN ? AND ? ORDER BY created_at DESC,id DESC",
        [$lineId,$stopId,gmdate('Y-m-d H:i:s',$time-7200),gmdate('Y-m-d H:i:s',$time)])->fetchAll();
}
