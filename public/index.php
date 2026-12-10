<?php
require __DIR__ . '/../src/common.php';
require_once __DIR__ . '/../src/reports.php';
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
<?php else: ?><h2>Avisos de tu parada</h2>
<p class="trayecto"><strong><?= h($code) ?></strong> <?= h(current(array_column(array_filter($lines, fn($l)=>(int)$l['id']===$lineId),'direction'))) ?> · <?= h(current(array_column(array_filter($stops, fn($s)=>(int)$s['id']===$stopId),'name'))) ?></p>
<?php $items = recentReports($pdo,$lineId,$stopId); if (!$items): ?>
<p class="panel">No hay avisos recientes. Esto no garantiza que el autobús llegue puntual.</p>
<?php endif; foreach ($items as $item): ?><article>
<h3><?= $item['type']==='delay'?'Retraso de '.(int)$item['delay_minutes'].' min':'Cancelación' ?></h3>
<p><?= h($item['description']) ?></p><small><?= h((new DateTimeImmutable($item['created_at'],new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/Madrid'))->format('d/m · H:i')) ?> · Información aportada por usuarios</small></article><?php endforeach; ?><?php endif; endif; endPage(); ?>
