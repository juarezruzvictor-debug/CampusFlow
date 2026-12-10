<?php
check(registerUser($testDb,'Viajero','viajero@example.invalid','ViajePrueba82')===[],'Registro válido');
$row=query($testDb,'SELECT * FROM users WHERE email=?',['viajero@example.invalid'])->fetch();
check($row['role']==='user' && password_verify('ViajePrueba82',$row['password_hash']),'Rol inicial de viajero y hash verificable');
check(isset(registerUser($testDb,'Otro','VIAJERO@example.invalid','ViajePrueba82')['email']),'Correo duplicado rechazado');
check(count(registerUser($testDb,'','x','1'))===3,'Campos inválidos identificados');
$_SESSION=[]; check(!validToken('') && validToken(token()),'CSRF rechaza vacío y acepta token de sesión');
