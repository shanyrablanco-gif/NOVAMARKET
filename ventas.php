<?php
$titulo='Nueva venta'; require_once 'includes/header.php'; $msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $items=$_POST['producto']??[]; $cant=$_POST['cantidad']??[]; $cliente=($_POST['cliente_id']??'')!==''?(int)$_POST['cliente_id']:null;
 try{
  if(!$items) throw new Exception('Agrega al menos un producto.');
  $pdo->beginTransaction(); $lineas=[]; $subtotal=0;
  foreach($items as $i=>$pid){$cantidad=(int)($cant[$i]??0);if($cantidad<1)continue;
   $st=$pdo->prepare("SELECT id,nombre,precio_venta,stock FROM productos WHERE id=? FOR UPDATE");$st->execute([(int)$pid]);$p=$st->fetch();
   if(!$p)throw new Exception('Producto no encontrado.');
   if($p['stock']<$cantidad)throw new Exception('Stock insuficiente para '.$p['nombre'].'.');
   $importe=$cantidad*(float)$p['precio_venta'];$subtotal+=$importe;$lineas[]=[$p,$cantidad,$importe];
  }
  if(!$lineas)throw new Exception('Las cantidades deben ser mayores a cero.');
  $igv=round($subtotal*0.18,2); $total=$subtotal+$igv;
  $st=$pdo->prepare("INSERT INTO ventas(usuario_id,cliente_id,subtotal,igv,total) VALUES(?,?,?,?,?)");$st->execute([$_SESSION['usuario']['id'],$cliente,$subtotal,$igv,$total]);$ventaId=(int)$pdo->lastInsertId();
  foreach($lineas as [$p,$cantidad,$importe]){
   $st=$pdo->prepare("INSERT INTO detalle_ventas(venta_id,producto_id,cantidad,precio_unitario,importe) VALUES(?,?,?,?,?)");$st->execute([$ventaId,$p['id'],$cantidad,$p['precio_venta'],$importe]);
   $st=$pdo->prepare("UPDATE productos SET stock=stock-? WHERE id=?");$st->execute([$cantidad,$p['id']]);
  }
  $pdo->commit();$msg="Venta #$ventaId registrada. Total: S/ ".number_format($total,2);
 }catch(Throwable $x){if($pdo->inTransaction())$pdo->rollBack();$err=$x->getMessage();}
}
$products=$pdo->query("SELECT id,nombre,codigo,precio_venta,stock FROM productos WHERE stock>0 ORDER BY nombre")->fetchAll();
$clients=$pdo->query("SELECT id,nombre,documento FROM clientes ORDER BY nombre")->fetchAll();
?><h1>Nueva venta</h1><?php if($msg):?><div class="alert"><?=e($msg)?></div><?php endif;?><?php if($err):?><div class="alert error"><?=e($err)?></div><?php endif;?>
<div class="card"><form method="post"><label>Cliente (opcional)</label><select name="cliente_id"><option value="">Público general</option><?php foreach($clients as $c):?><option value="<?=$c['id']?>"><?=e($c['nombre'].' - '.$c['documento'])?></option><?php endforeach;?></select>
<h2>Productos</h2><div id="items"><div class="formgrid item"><div><label>Producto</label><select name="producto[]" required><?php foreach($products as $p):?><option value="<?=$p['id']?>"><?=e($p['nombre'].' (stock '.$p['stock'].') - S/ '.number_format($p['precio_venta'],2))?></option><?php endforeach;?></select></div><div><label>Cantidad</label><input type="number" name="cantidad[]" min="1" value="1" required></div></div></div>
<button type="button" class="secondary" onclick="agregar()">+ Agregar otro producto</button> <button type="submit">Registrar venta</button></form></div>
<script>
function agregar(){const box=document.querySelector('.item').cloneNode(true);box.querySelector('input').value=1;document.getElementById('items').appendChild(box);}
</script>
<?php require 'includes/footer.php'; ?>
