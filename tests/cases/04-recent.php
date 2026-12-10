<?php
require_once __DIR__ . '/../../src/reports.php';
$items = recentReports($testDb,1,2);
check(count($items)===2 && $items[0]['delay_minutes']===12,'Dos avisos vigentes, más reciente primero');
check(!isset($items[0]['email'],$items[0]['user_id']) && recentReports($testDb,3,4)===[],'Consulta sin datos de autor y parada sin avisos');
