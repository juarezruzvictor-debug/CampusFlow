<?php
$id=(int)$testDb->lastInsertId();
check(!removeOwnReport($testDb,$id,1),'Otro usuario no puede retirar el aviso');
check(removeOwnReport($testDb,$id,(int)$user['id']),'El propietario puede retirar su aviso');
check(!removeOwnReport($testDb,$id,(int)$user['id']),'Reintentar la retirada no cambia su estado');
