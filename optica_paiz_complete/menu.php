<?php
session_start();
if(!isset($_SESSION['usuario'])){ header('Location: index.php'); exit(); }
$rol = $_SESSION['rol'];
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Menú - Óptica Paiz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<nav class="navbar navbar-light bg-light px-3"><span class="navbar-brand">Óptica Paiz - Hola <?php echo $_SESSION['usuario']; ?></span>
<a href="salir.php" class="btn btn-outline-danger btn-sm">Cerrar sesión</a></nav>
<div class="container py-4">
  <h3>Menú principal</h3>
  <div class="list-group">
    <?php if($rol=='admin'): ?>
      <a href="admin/ventas.php" class="list-group-item">Ventas (totales)</a>
      <a href="admin/gastos_oficina.php" class="list-group-item">Gastos - Oficina</a>
      <a href="admin/gastos_mercancias.php" class="list-group-item">Gastos - Mercancías</a>
      <a href="empleado/clientes/index.php" class="list-group-item">Clientes</a>
    <?php else: ?>
      <a href="empleado/ventas_dia.php" class="list-group-item">Ventas del día</a>
      <a href="empleado/gastos_dia.php" class="list-group-item">Gastos del día</a>
      <a href="empleado/clientes/index.php" class="list-group-item">Clientes</a>
    <?php endif; ?>
  </div>
</div>
</body></html>