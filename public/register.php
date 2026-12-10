<?php
require __DIR__.'/../src/common.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    requirePost();
    $errors = registerUser(db(),$_POST['name']??'',$_POST['email']??'',$_POST['password']??'');
    if (!$errors) urlTo('/login.php?registered=1');
}
startPage('Crear cuenta'); ?>
<h1>Crear cuenta</h1><p>Tu alias y tu correo quedan fuera de los avisos públicos.</p>
<form method="post"><?= tokenField() ?>
<label for="name">Alias</label><input id="name" name="name" required maxlength="60" autocomplete="nickname" value="<?= h($_POST['name']??'') ?>"><?= fieldError($errors,'name') ?>
<label for="email">Correo</label><input id="email" name="email" type="email" required maxlength="120" autocomplete="email" value="<?= h($_POST['email']??'') ?>"><?= fieldError($errors,'email') ?>
<label for="password">Contraseña (mínimo 8 caracteres)</label><input id="password" name="password" type="password" minlength="8" required autocomplete="new-password"><?= fieldError($errors,'password') ?>
<button>Crear cuenta</button></form><?php endPage(); ?>
