<?php
$seed = file_get_contents(__DIR__ . '/../../database/seed.sql');
$seed = preg_replace('/UTC_TIMESTAMP\(\) - INTERVAL (\d+) MINUTE/', "datetime('now','-$1 minutes')", $seed);
$testDb->exec($seed);
check((int)$testDb->query("SELECT COUNT(*) FROM `lines` WHERE code='L1'")->fetchColumn() === 2,'L1 tiene dos sentidos');
check((int)$testDb->query('SELECT COUNT(*) FROM reports')->fetchColumn() === 3,'Tres avisos ficticios cargados');
