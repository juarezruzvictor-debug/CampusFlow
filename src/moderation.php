<?php
require_once __DIR__.'/auth.php';
function moderateReport(PDO $pdo,array $user,int $id): bool {
    if (!authorized($user,true)) return false;
    return query($pdo,"UPDATE reports SET status='removed' WHERE id=? AND status='visible'",[$id])->rowCount()===1;
}
