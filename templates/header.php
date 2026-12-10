<!doctype html>
<html lang="es"><head><meta charset="utf-8"><link rel="icon" href="/assets/img/bus.svg"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($title) ?> · Bus a Tiempo</title><link rel="stylesheet" href="/assets/css/styles.css"></head>
<body><a class="skip" href="#contenido">Saltar al contenido</a><header><nav><a class="brand" href="/"><img src="/assets/img/bus.svg" alt="">Bus a Tiempo</a><a href="/">Consultar</a>
<?php if (isset($_SESSION['user'])): ?><a href="/report-create.php">Publicar aviso</a><a href="/my-reports.php">Mis avisos</a><?php if ($_SESSION['user']['role']==='admin'): ?><a href="/admin/">Administración</a><?php endif; ?><form method="post" action="/logout.php"><?= tokenField() ?><button>Salir</button></form>
<?php else: ?><a href="/login.php">Entrar</a><a href="/register.php">Crear cuenta</a><?php endif; ?></nav></header><main id="contenido">
