<?php
require __DIR__.'/../src/common.php';
require_once __DIR__.'/../src/reports.php';
$user = requireUser();
$pdo = db(); $lines=routes($pdo); $stops=routeStops($pdo);
$errors=[]; $lineId=(int)($_POST['line']??0); $stopId=(int)($_POST['stop']??0); $code=$_POST['code']??'';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    requirePost();
    $errors=createReport($pdo,(int)$user['id'],$_POST);
    if (!$errors) urlTo('/?'.http_build_query(['code'=>$code,'line'=>$lineId,'stop'=>$stopId]));
}
startPage('Publicar aviso'); ?>
<h1>Comunicar una incidencia</h1><p>Describe lo que ocurre en la parada. Evita incluir datos personales.</p>
<form method="post"><?= tokenField() ?><?php require __DIR__.'/../templates/route-fields.php'; ?><?= fieldError($errors,'stop') ?>
<label for="type">Tipo de incidencia</label><select id="type" name="type"><option value="delay">Retraso</option><option value="cancellation" <?= ($_POST['type']??'')==='cancellation'?'selected':'' ?>>Cancelación</option></select><?= fieldError($errors,'type') ?>
<div id="delay-field"><label for="minutes">Minutos de retraso (1–180)</label><input id="minutes" name="minutes" type="number" min="1" max="180" value="<?= h($_POST['minutes']??'') ?>"><?= fieldError($errors,'minutes') ?></div>
<label for="description">Descripción</label><textarea id="description" name="description" maxlength="250" required><?= h($_POST['description']??'') ?></textarea><?= fieldError($errors,'description') ?>
<button>Publicar aviso</button></form><script src="/assets/js/report-form.js"></script><?php endPage(); ?>
