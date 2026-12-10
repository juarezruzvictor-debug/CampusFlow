<?php
require_once __DIR__ . '/../../src/routes.php';
check(validRoute($testDb,1,2,'L1'),'L1 hacia Estación incluye Plaza Mayor');
check(!validRoute($testDb,1,4,'L1') && !validRoute($testDb,1,2,'L2'),'Rechazados parada ajena y código incorrecto');
