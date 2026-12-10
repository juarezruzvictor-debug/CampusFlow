<?php
declare(strict_types=1);
require __DIR__ . '/../src/common.php';
function check(bool $ok, string $message): void {
    if (!$ok) throw new RuntimeException($message);
    echo "OK  $message\n";
}
check(h('<b>') === '&lt;b&gt;', 'Salida HTML escapada');
foreach (glob(__DIR__ . '/cases/*.php') as $case) require $case;
