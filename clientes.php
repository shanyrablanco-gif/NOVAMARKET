<?php
$titulo='Clientes'; require_once 'includes/header.php'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){try{$st=$pdo->prepare("INSERT INTO clientes(documento,nombre,telefono,correo,direccion) VALUES(?,?,?,?,?)");$st->execute([trim($_POST['documento']),trim($_POST['nombre']),trim($_POST['telefono']??''),trim($_POST['correo']??''),trim($_POST['direccion']??'')]);$msg='Cliente registrado.';}catch(PDOException $x){$msg='No se pudo registrar: verifica que el documento no esté repetido.';}}
$rows=$pdo->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll();
?><h1>Clientes</h1><?php if($msg):?><div class="alert"><?=e($msg)?></div><?php endif;?>
<div class="card"><h2>Registrar cliente</h2><form method="post" class="formgrid"><div><label>DNI / RUC</label><input name="documento" required></div><div><label>Nombre o razón social</label><input name="nombre" required></div><div><label>Teléfono</label><input name="telefono"></div><div><label>Correo</label><input type="email" name="correo"></div><div><label>Dirección</label><input name="direccion"></div><div><label>&nbsp;</label><button>Guardar cliente</button></div></form></div>
<div class="card"><h2>Clientes registrados</h2><div class="tablewrap"><table><tr><th>Documento</th><th>Nombre</th><th>Teléfono</th><th>Correo</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['documento'])?></td><td><?=e($r['nombre'])?></td><td><?=e($r['telefono'])?></td><td><?=e($r['correo'])?></td></tr><?php endforeach;?></table></div></div>
<?php require 'includes/footer.php'; ?>
