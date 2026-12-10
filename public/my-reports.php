<?php
require __DIR__.'/../src/common.php';
require_once __DIR__.'/../src/reports.php';
$user=requireUser(); $pdo=db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    requirePost();
    removeOwnReport($pdo,(int)($_POST['id']??0),(int)$user['id']);
    urlTo('/my-reports.php');
}
$items=query($pdo,"SELECT r.id,r.type,r.delay_minutes,r.description,l.code,l.direction,s.name FROM reports r JOIN `lines` l ON l.id=r.line_id JOIN stops s ON s.id=r.stop_id WHERE r.user_id=? AND r.status='visible' ORDER BY r.created_at DESC,r.id DESC",[$user['id']])->fetchAll();
startPage('Mis avisos'); ?><h1>Mis avisos</h1>
<?php if (!$items): ?><p>Todavía no tienes avisos publicados.</p><?php endif; foreach ($items as $r): ?>
<article><h3><?= h($r['code'].' · '.$r['direction'].' · '.$r['name']) ?></h3><p><?= $r['type']==='delay'?'Retraso de '.(int)$r['delay_minutes'].' min':'Cancelación' ?> · <?= h($r['description']) ?></p>
<form method="post"><?= tokenField() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button>Retirar mi aviso</button></form></article>
<?php endforeach; endPage(); ?>
