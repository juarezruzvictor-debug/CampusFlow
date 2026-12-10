<?php
require_once __DIR__.'/../../src/moderation.php';
check(!moderateReport($testDb,$user,1),'Viajero sin permiso para moderar');
check(moderateReport($testDb,['role'=>'admin'],1),'Administrador retira aviso ajeno');
check(!in_array('Espera aproximada junto a la plaza.',array_column(recentReports($testDb,1,2),'description'),true),'Aviso moderado fuera de la consulta pública');
