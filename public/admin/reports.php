<?php
require __DIR__.'/../../src/common.php';
require_once __DIR__.'/../../src/moderation.php';
$user=requireUser(true); $pdo=db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    requirePost();
    moderateReport($pdo,$user,(int)($_POST['id']??0));
    urlTo('/admin/reports.php?revisado=1');
}
$rows=query($pdo,"SELECT r.id,r.description,r.type,l.code,s.name FROM reports r JOIN `lines` l ON l.id=r.line_id JOIN stops s ON s.id=r.stop_id WHERE r.status='visible' ORDER BY r.created_at DESC,r.id DESC")->fetchAll();
startPage('Moderar avisos'); ?><h1>Moderar avisos</h1><a href="/admin/">Volver al catálogo</a>
<?php if (isset($_GET['revisado'])): ?><p role="status">Revisión completada.</p><?php endif; ?>
<?php if (!$rows): ?><p>No hay avisos pendientes de revisión.</p><?php endif; foreach ($rows as $r): ?>
<article><h3><?= h($r['code'].' · '.$r['name']) ?></h3><p><?= $r['type']==='delay'?'Retraso':'Cancelación' ?> · <?= h($r['description']) ?></p><form method="post"><?= tokenField() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button>Retirar aviso</button></form></article>
<?php endforeach; endPage(); ?>
