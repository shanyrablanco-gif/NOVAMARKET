<?php
$titulo='Reportes'; require_once 'includes/header.php';
$dia=$pdo->query("SELECT COUNT(*) cantidad,COALESCE(SUM(total),0) total FROM ventas WHERE DATE(fecha)=CURDATE()")->fetch();
$mes=$pdo->query("SELECT COUNT(*) cantidad,COALESCE(SUM(total),0) total FROM ventas WHERE YEAR(fecha)=YEAR(CURDATE()) AND MONTH(fecha)=MONTH(CURDATE())")->fetch();
$bajos=$pdo->query("SELECT nombre,stock,minimo FROM productos WHERE stock<=minimo ORDER BY stock ASC")->fetchAll();
?><h1>Reportes</h1><div class="grid"><div class="card"><div class="muted">Ventas de hoy</div><div class="stat"><?=$dia['cantidad']?></div><p>S/ <?=number_format($dia['total'],2)?></p></div><div class="card"><div class="muted">Ventas del mes</div><div class="stat"><?=$mes['cantidad']?></div><p>S/ <?=number_format($mes['total'],2)?></p></div></div>
<div class="card"><h2>Productos con stock bajo</h2><table><tr><th>Producto</th><th>Stock actual</th><th>Stock mínimo</th></tr><?php foreach($bajos as $p):?><tr><td><?=e($p['nombre'])?></td><td><?=$p['stock']?></td><td><?=$p['minimo']?></td></tr><?php endforeach;?></table></div><?php require 'includes/footer.php'; ?>
