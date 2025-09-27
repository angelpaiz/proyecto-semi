<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['rol']!='admin'){ header('Location: ../index.php'); exit(); }
include('../includes/conexion.php');
$filtro = $_GET['filtro'] ?? 'dia';
$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

if($filtro=='dia'){
    $sql = "SELECT fecha as periodo, SUM(monto) as total FROM ventas GROUP BY fecha ORDER BY fecha DESC";
} elseif($filtro=='mes'){
    $sql = "SELECT DATE_FORMAT(fecha, '%Y-%m') as periodo, SUM(monto) as total FROM ventas GROUP BY DATE_FORMAT(fecha, '%Y-%m') ORDER BY periodo DESC";
} elseif($filtro=='anio'){
    $sql = "SELECT YEAR(fecha) as periodo, SUM(monto) as total FROM ventas GROUP BY YEAR(fecha) ORDER BY periodo DESC";
} else { // rango
    $sql = "SELECT fecha as periodo, SUM(monto) as total FROM ventas WHERE fecha BETWEEN '$desde' AND '$hasta' GROUP BY fecha ORDER BY fecha DESC";
}
$res = $conn->query($sql);
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Ventas - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-4">
  <h3>Ventas</h3>
  <form class="row g-2 mb-3">
    <div class="col-auto"><select name="filtro" class="form-select"><?php $opts=['dia'=>'Día','mes'=>'Mes','anio'=>'Año','rango'=>'Rango']; foreach($opts as $k=>$v) echo "<option value='$k' ".($filtro==$k? 'selected':'').">$v</option>"; ?></select></div>
    <div class="col-auto">Desde <input type="date" name="desde" class="form-control" value="<?php echo $desde; ?>"></div>
    <div class="col-auto">Hasta <input type="date" name="hasta" class="form-control" value="<?php echo $hasta; ?>"></div>
    <div class="col-auto"><button class="btn btn-primary">Aplicar</button></div>
  </form>

  <table class="table table-sm table-bordered"><thead><tr><th>Período</th><th class="text-end">Total (Q)</th></tr></thead><tbody>
  <?php $sum=0; while($r = $res->fetch_assoc()): $sum += $r['total']; ?>
    <tr><td><?php echo $r['periodo']; ?></td><td class="text-end">Q <?php echo number_format($r['total'],2); ?></td></tr>
  <?php endwhile; ?></tbody>
  <tfoot><tr><th>Total</th><th class="text-end">Q <?php echo number_format($sum,2); ?></th></tr></tfoot></table>
  <a href="../menu.php" class="btn btn-secondary">Volver</a>
</body></html>