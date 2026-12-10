<?php
if (PHP_SAPI !== 'cli') exit(1);
require __DIR__.'/../src/database.php';
$email = strtolower(trim($argv[1]??''));
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) exit("Uso: php scripts/make-admin.php correo-de-la-cuenta\n");
$pdo=db();
$user=query($pdo,'SELECT id FROM users WHERE email=?',[$email])->fetch();
if (!$user) exit("Primero registra esa cuenta en la aplicación.\n");
query($pdo,"UPDATE users SET role='admin' WHERE id=?",[$user['id']]);
echo "Rol actualizado. Cierra la sesión web y vuelve a entrar.\n";
