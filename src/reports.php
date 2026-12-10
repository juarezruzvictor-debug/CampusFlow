<?php
require_once __DIR__ . '/routes.php';
function recentReports(PDO $pdo, int $lineId, int $stopId, ?int $now = null): array {
    $time = $now ?? time();
    return query($pdo,"SELECT type,delay_minutes,description,created_at FROM reports WHERE line_id=? AND stop_id=? AND status='visible' AND created_at BETWEEN ? AND ? ORDER BY created_at DESC,id DESC",
        [$lineId,$stopId,gmdate('Y-m-d H:i:s',$time-7200),gmdate('Y-m-d H:i:s',$time)])->fetchAll();
}
function createReport(PDO $pdo,int $userId,array $data): array {
    $lineId=(int)($data['line']??0); $stopId=(int)($data['stop']??0);
    $type=$data['type']??''; $text=trim($data['description']??'');
    $minutes=filter_var($data['minutes']??'',FILTER_VALIDATE_INT);
    $errors=[];
    if (!validRoute($pdo,$lineId,$stopId,$data['code']??'')) $errors['stop']='Selecciona un trayecto válido.';
    if (!in_array($type,['delay','cancellation'],true)) $errors['type']='Elige retraso o cancelación.';
    if ($type==='delay' && ($minutes===false || $minutes<1 || $minutes>180)) $errors['minutes']='Introduce entre 1 y 180 minutos.';
    if ($text==='' || mb_strlen($text)>250) $errors['description']='Escribe una descripción de 1 a 250 caracteres.';
    if ($errors) return $errors;
    query($pdo,'INSERT INTO reports (user_id,line_id,stop_id,type,delay_minutes,description) VALUES (?,?,?,?,?,?)',
        [$userId,$lineId,$stopId,$type,$type==='delay'?$minutes:null,$text]);
    return [];
}
function removeOwnReport(PDO $pdo,int $id,int $userId): bool {
    return query($pdo,"UPDATE reports SET status='removed' WHERE id=? AND user_id=? AND status='visible'",[$id,$userId])->rowCount()===1;
}
