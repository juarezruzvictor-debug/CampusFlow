<?php
// Instalador de aula. Solo se ejecuta en terminal y sobre una base nueva.
if (PHP_SAPI !== 'cli') exit(1);
$root = dirname(__DIR__);
$configFile = $root.'/config/database.php';
if (file_exists($configFile)) exit("Ya existe config/database.php. Se conserva la configuración.\n");
try {
    $host = '127.0.0.1';
    $port = (int)(getenv('BUS_DB_PORT') ?: 3306);
    $server = new PDO("mysql:host=$host;port=$port;charset=utf8mb4",getenv('BUS_SETUP_USER') ?: 'root',getenv('BUS_SETUP_PASSWORD') ?: '',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $server->exec("CREATE DATABASE bus_a_tiempo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $server->exec("USE bus_a_tiempo");
    foreach (['schema','seed'] as $file) {
        $statements = explode(';', file_get_contents("$root/database/$file.sql"));
        foreach ($statements as $statement) {
            if (trim($statement) !== '') $server->exec($statement);
        }
    }
    $password = bin2hex(random_bytes(24));
    $account = 'bus_app_'.bin2hex(random_bytes(3));
    $server->exec("CREATE USER '$account'@'localhost' IDENTIFIED BY '$password'");
    $server->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON bus_a_tiempo.* TO '$account'@'localhost'");
    $config = ['dsn'=>"mysql:host=$host;port=$port;dbname=bus_a_tiempo;charset=utf8mb4",'user'=>$account,'password'=>$password];
    file_put_contents($configFile,"<?php\nreturn ".var_export($config,true).";\n",LOCK_EX);
    echo "Instalación completada. Inicia el servidor desde la raíz del proyecto.\n";
} catch (PDOException $e) {
    fwrite(STDERR,"Instalación interrumpida: ".$e->getMessage()."\nSi la base ya existe, sigue la configuración manual del README.\n");
    exit(1);
}
