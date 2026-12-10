<?php
$data=['line'=>1,'stop'=>2,'code'=>'L1','type'=>'delay','minutes'=>1,'description'=>'Prueba de retraso'];
foreach ([1,180] as $minutes) {
    $data['minutes']=$minutes; check(createReport($testDb,$user['id'],$data)===[],"Retraso de $minutes minutos aceptado");
}
foreach ([0,181] as $minutes) {
    $data['minutes']=$minutes; check(isset(createReport($testDb,$user['id'],$data)['minutes']),"Retraso de $minutes rechazado");
}
$data['type']='cancellation';
check(createReport($testDb,$user['id'],$data)===[] && query($testDb,'SELECT delay_minutes FROM reports ORDER BY id DESC LIMIT 1')->fetchColumn()===null,'Cancelación guardada sin minutos');
$data['stop']=4;
check(isset(createReport($testDb,$user['id'],$data)['stop']),'No se puede publicar en una parada ajena');
