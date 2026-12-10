<?php
require_once __DIR__ . '/database.php';
function token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function tokenField(): string {
    return '<input type="hidden" name="csrf" value="'.h(token()).'">';
}
function validToken(string $value): bool {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'],$value);
}
function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Se requiere POST.'); }
    if (!validToken((string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Formulario caducado. Vuelve y recarga la página.'); }
}
function registerUser(PDO $pdo, string $name, string $email, string $password): array {
    $errors = [];
    $name = trim($name); $email = strtolower(trim($email));
    if ($name === '' || mb_strlen($name)>60) $errors['name']='Escribe un alias de 1 a 60 caracteres.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>120) $errors['email']='Escribe un correo válido de hasta 120 caracteres.';
    if (strlen($password)<8 || strlen($password)>72) $errors['password']='Usa entre 8 y 72 bytes de contraseña.';
    if ($errors) return $errors;
    try {
        query($pdo,'INSERT INTO users (name,email,password_hash) VALUES (?,?,?)',[$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') throw $e;
        return ['email'=>'Ya hay una cuenta con ese correo.'];
    }
    return [];
}
function fieldError(array $errors,string $key): string {
    return isset($errors[$key]) ? '<span role="alert" class="error">'.h($errors[$key]).'</span>' : '';
}
function authenticate(PDO $pdo,string $email,string $password): ?array {
    $user = query($pdo,'SELECT id,name,role,password_hash FROM users WHERE email=?',[strtolower(trim($email))])->fetch();
    if (!$user || !password_verify($password,$user['password_hash'])) return null;
    unset($user['password_hash']);
    return $user;
}
function authorized(?array $user,bool $admin=false): bool {
    return $user!==null && (!$admin || $user['role']==='admin');
}
function requireUser(bool $admin=false): array {
    $user = $_SESSION['user'] ?? null;
    if (!$user) urlTo('/login.php');
    if (!authorized($user,$admin)) { http_response_code(403); exit('Acceso reservado a administración.'); }
    return $user;
}
