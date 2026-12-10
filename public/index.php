<?php
require __DIR__ . '/../src/common.php';
require_once __DIR__ . '/../src/routes.php';
startPage('Consulta de avisos');
?>
<h1>¿Cómo va tu autobús?</h1><p>Elige tu línea, sentido y parada para consultar avisos de las últimas dos horas.</p>
<?php
try { $pdo = db(); $lines = routes($pdo); $stops = routeStops($pdo); }
catch (Throwable $e) { http_response_code(503); echo '<p class="panel">Catálogo no disponible. Revisa la instalación indicada en README.md.</p>'; endPage(); return; }
$code = (string)($_GET['code'] ?? '');
$lineId = (int)($_GET['line'] ?? 0);
$stopId = (int)($_GET['stop'] ?? 0);
?>
<form method="get"><?php require __DIR__ . '/../templates/route-fields.php'; ?><button>Consultar avisos</button></form>
<?php if (isset($_GET['line'])):
if (!validRoute($pdo,$lineId,$stopId,$code)): ?><p class="error">Selecciona una parada que pertenezca a esa línea y sentido.</p>
<?php else: ?><p>Trayecto seleccionado.</p><?php endif; endif; endPage(); ?>
