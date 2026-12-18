<?php
session_start();
require_once __DIR__.'/config/conexion.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $correo=trim($_POST['correo']??''); $clave=$_POST['clave']??'';
    $st=$pdo->prepare("SELECT id,nombre,correo,clave,rol FROM usuarios WHERE correo=? AND estado=1");
    $st->execute([$correo]); $u=$st->fetch();
    if ($u && password_verify($clave,$u['clave'])) {
        session_regenerate_id(true);
        $_SESSION['usuario']=['id'=>$u['id'],'nombre'=>$u['nombre'],'correo'=>$u['correo'],'rol'=>$u['rol']];
        header('Location: index.php'); exit;
    } else $error='Correo o contraseña incorrectos.';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ingresar - NOVAMARKET</title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<div class="card login"><h1>🛒 NOVAMARKET</h1><p class="muted">Sistema de ventas e inventario</p><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif;?>
<form method="post"><label>Correo</label><input type="email" name="correo" required value="admin@novamarket.test"><label>Contraseña</label><input type="password" name="clave" required placeholder="Tu contraseña"><button type="submit">Ingresar</button></form>
<p class="muted">Acceso inicial: admin@novamarket.test / Admin123*</p></div></body></html>
