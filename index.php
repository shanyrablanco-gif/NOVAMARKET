<?php
$titulo='Panel principal'; require_once 'includes/header.php';
$productos=(int)$pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$clientes=(int)$pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$ventas=(int)$pdo->query("SELECT COUNT(*) FROM ventas WHERE DATE(fecha)=CURDATE()")->fetchColumn();
$total=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM ventas WHERE DATE(fecha)=CURDATE()")->fetchColumn();
?>
<h1>Panel principal</h1><p class="muted">Bienvenido al sistema de gestión de NOVAMARKET.</p>
<div class="grid"><div class="card"><div class="muted">Productos registrados</div><div class="stat"><?=$productos?></div></div><div class="card"><div class="muted">Clientes</div><div class="stat"><?=$clientes?></div></div><div class="card"><div class="muted">Ventas de hoy</div><div class="stat"><?=$ventas?></div></div><div class="card"><div class="muted">Ingresos de hoy</div><div class="stat">S/ <?=number_format($total,2)?></div></div></div>
<div class="card"><h2>Accesos rápidos</h2><a class="btn" href="productos.php">Registrar productos</a> <a class="btn" href="ventas.php">Realizar una venta</a> <a class="btn" href="clientes.php">Registrar clientes</a></div>
<?php require 'includes/footer.php'; ?>
