<?php
require_once __DIR__.'/../../src/catalog.php';
$line=['action'=>'line','code'=>'T3','name'=>'Feria','direction'=>'Sur','active'=>'on'];
check(saveCatalog($testDb,$line)==='','Administrador puede crear línea');
$id=(int)$testDb->lastInsertId();
check(saveCatalog($testDb,$line)!=='','Línea y sentido duplicados rechazados');
check(saveCatalog($testDb,['action'=>'stop','name'=>'Avenida','code'=>'A1'])==='','Parada creada');
$stop=(int)$testDb->lastInsertId();
check(saveCatalog($testDb,['action'=>'link','line'=>$id,'stop'=>$stop,'order'=>1])==='' && validRoute($testDb,$id,$stop,'T3'),'Parada asociada a la nueva línea');
unset($line['active']); $line['id']=$id;
check(saveCatalog($testDb,$line)==='' && !validRoute($testDb,$id,$stop,'T3'),'Desactivar línea la oculta del catálogo público');
