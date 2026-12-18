<?php
$titulo='Categorías'; require_once 'includes/header.php'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['nombre'])){ $st=$pdo->prepare("INSERT INTO categorias(nombre,descripcion) VALUES(?,?)"); try{$st->execute([trim($_POST['nombre']),trim($_POST['descripcion']??'')]);$msg='Categoría registrada.';}catch(PDOException $x){$msg='No se pudo registrar. Verifica que no esté duplicada.';} }
if(isset($_GET['eliminar'])){ $st=$pdo->prepare("DELETE FROM categorias WHERE id=?"); try{$st->execute([(int)$_GET['eliminar']]);$msg='Categoría eliminada.';}catch(PDOException $x){$msg='No se puede eliminar: tiene productos asociados.';} }
$rows=$pdo->query("SELECT c.*,COUNT(p.id) cantidad FROM categorias c LEFT JOIN productos p ON p.categoria_id=c.id GROUP BY c.id ORDER BY c.nombre")->fetchAll();
?><h1>Categorías</h1><?php if($msg):?><div class="alert"><?=e($msg)?></div><?php endif;?>
<div class="card"><h2>Nueva categoría</h2><form method="post" class="formgrid"><div><label>Nombre</label><input name="nombre" required maxlength="100"></div><div><label>Descripción</label><input name="descripcion"></div><div><label>&nbsp;</label><button>Guardar categoría</button></div></form></div>
<div class="card"><h2>Listado</h2><div class="tablewrap"><table><tr><th>Nombre</th><th>Descripción</th><th>Productos</th><th>Acción</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['nombre'])?></td><td><?=e($r['descripcion'])?></td><td><?=$r['cantidad']?></td><td><a class="btn danger" href="?eliminar=<?=$r['id']?>" onclick="return confirm('¿Eliminar categoría?')">Eliminar</a></td></tr><?php endforeach;?></table></div></div>
<?php require 'includes/footer.php'; ?>
