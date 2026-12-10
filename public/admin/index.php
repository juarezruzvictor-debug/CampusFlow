<?php
require __DIR__.'/../../src/common.php';
require_once __DIR__.'/../../src/catalog.php';
requireUser(true); $pdo=db(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    requirePost(); $error=saveCatalog($pdo,$_POST);
    if ($error==='') urlTo('/admin/?saved=1');
}
$lines=query($pdo,'SELECT * FROM `lines` ORDER BY code,direction')->fetchAll();
$stops=query($pdo,'SELECT * FROM stops ORDER BY code')->fetchAll();
$links=query($pdo,'SELECT l.code,l.direction,s.name,ls.stop_order FROM line_stops ls JOIN `lines` l ON l.id=ls.line_id JOIN stops s ON s.id=ls.stop_id ORDER BY l.code,l.direction,ls.stop_order')->fetchAll();
startPage('Administración'); ?><h1>Administración de la red</h1><a href="/admin/reports.php">Moderar avisos publicados</a>
<?php if (isset($_GET['saved'])): ?><p role="status">Cambios guardados.</p><?php endif; ?>
<?php foreach (['line'=>'Líneas y sentidos','stop'=>'Paradas'] as $mode=>$title):
$rows=$mode==='line'?$lines:$stops;
$row=['id'=>0,'code'=>'','name'=>'','direction'=>'','active'=>1];
foreach ($rows as $item) if ((int)($_GET[$mode]??0)===(int)$item['id']) $row=$item;
if ($error && ($_POST['action']??'')===$mode) $row=array_merge($row,$_POST,['active'=>isset($_POST['active'])]);
?>
<section><h2><?= h($title) ?></h2><ul><?php foreach ($rows as $entry): ?>
<li><a href="?<?= $mode ?>=<?= (int)$entry['id'] ?>#<?= $mode ?>"><?= h($entry['code'].' · '.$entry['name'].($mode==='line'?' · '.$entry['direction'].($entry['active']?'':' (inactiva)'):'')) ?></a></li><?php endforeach; ?></ul>
<form method="post" id="<?= $mode ?>"><h3><?= $row['id']?'Editar':'Añadir' ?> <?= $mode==='line'?'línea':'parada' ?></h3><?= tokenField() ?><input type="hidden" name="action" value="<?= $mode ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
<label for="<?= $mode ?>-code">Código</label><input id="<?= $mode ?>-code" name="code" maxlength="<?= $mode==='line'?10:20 ?>" value="<?= h($row['code']) ?>" required>
<label for="<?= $mode ?>-name">Nombre</label><input id="<?= $mode ?>-name" name="name" maxlength="100" value="<?= h($row['name']) ?>" required>
<?php if ($mode==='line'): ?><label for="direction">Sentido</label><input id="direction" name="direction" required maxlength="100" value="<?= h($row['direction']) ?>">
<label><input style="width:auto;vertical-align:middle" type="checkbox" name="active" <?= $row['active']?'checked':'' ?>> Línea activa</label><?php endif; ?>
<?php if ($error && $_POST['action']===$mode): ?><p role="alert" class="error"><?= h($error) ?></p><?php endif; ?><button>Guardar <?= $mode==='line'?'línea':'parada' ?></button> <a href="/admin/#<?= $mode ?>">Crear otra</a>
</form></section><?php endforeach; ?>
<h2>Orden de paradas</h2><ul><?php foreach ($links as $l): ?><li><?= h($l['code'].' · '.$l['direction'].' / '.$l['stop_order'].'. '.$l['name']) ?></li><?php endforeach; ?></ul>
<form method="post"><?= tokenField() ?><input type="hidden" name="action" value="link">
<label for="route-line">Línea y sentido</label><select required id="route-line" name="line"><?php foreach ($lines as $l): ?><option value="<?= (int)$l['id'] ?>"><?= h($l['code'].' · '.$l['direction']) ?></option><?php endforeach; ?></select>
<label for="route-stop">Parada</label><select required id="route-stop" name="stop"><?php foreach ($stops as $s): ?><option value="<?= (int)$s['id'] ?>"><?= h($s['name']) ?></option><?php endforeach; ?></select>
<label for="order">Posición en el recorrido</label><input id="order" name="order" type="number" min="1" required>
<?php if ($error && $_POST['action']==='link'): ?><p role="alert" class="error"><?= h($error) ?></p><?php endif; ?><button>Guardar posición</button></form>
<?php endPage(); ?>
