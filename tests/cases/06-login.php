<?php
$user = authenticate($testDb,'viajero@example.invalid','ViajePrueba82');
check(authorized($user) && !authorized($user,true) && !authorized(null),'Permisos de viajero e invitado');
check(authenticate($testDb,'viajero@example.invalid','incorrecta')===null,'Contraseña incorrecta rechazada');
check(!isset($user['password_hash']),'La sesión excluye el hash');
