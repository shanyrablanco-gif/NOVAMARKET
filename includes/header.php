<?php require_once __DIR__ . '/auth.php'; ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'NOVAMARKET') ?></title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<div class="top"><div class="brand">🛒 NOVAMARKET</div><div><?= e($_SESSION['usuario']['nombre']) ?> · <?= e($_SESSION['usuario']['rol']) ?> <a href="logout.php">Cerrar sesión</a></div></div>
<div class="layout"><aside><a href="index.php">🏠 Inicio</a><a href="categorias.php">🏷️ Categorías</a><a href="productos.php">📦 Productos</a><a href="clientes.php">👥 Clientes</a><a href="ventas.php">🛍️ Nueva venta</a><a href="historial.php">🧾 Historial de ventas</a><a href="reportes.php">📊 Reportes</a></aside><main>
