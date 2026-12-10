<?php
require __DIR__.'/../src/common.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    requirePost();
    $user = authenticate(db(),$_POST['email']??'',$_POST['password']??'');
    if ($user) {
        session_regenerate_id(true);
        $_SESSION = ['user'=>$user];
        urlTo('/');
    }
    $error = 'Correo o contraseña incorrectos.';
}
startPage('Iniciar sesión'); ?>
<h1>Iniciar sesión</h1>
<?php if (isset($_GET['registered'])): ?><p role="status">Cuenta creada. Ya puedes entrar.</p><?php endif; ?>
<form method="post"><?= tokenField() ?><label for="email">Correo</label><input id="email" name="email" type="email" autocomplete="username" required value="<?= h($_POST['email']??'') ?>">
<label for="password">Contraseña</label><input id="password" name="password" type="password" autocomplete="current-password" required>
<?php if ($error): ?><p role="alert" class="error"><?= h($error) ?></p><?php endif; ?><button>Entrar</button></form><?php endPage(); ?>
