<?php
session_start();
if(!isset($_SESSION['usuario'])){ header('Location: ../index.php'); exit(); }
include('../includes/conexion.php');
$uid = $_SESSION['uid'];
$hoy = date('Y-m-d');
if($_SERVER['REQUEST_METHOD']=='POST'){
    $monto = floatval($_POST['monto'] ?? 0);
    if($monto>0){
        $stmt = $conn->prepare("INSERT INTO ventas(fecha,monto,empleado_id) VALUES(?,?,?)");
        $stmt->bind_param('sdi', $hoy, $monto, $uid);
        $stmt->execute();
    }
}
$res = $conn->query("SELECT * FROM ventas WHERE empleado_id='$uid' AND fecha='$hoy' ORDER BY id DESC");
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Ventas día</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-4">
  <h3>Ventas del día (<?php echo $hoy; ?>)</h3>
  <form method="post" class="row g-2 mb-3"><div class="col-auto"><input type="number" step="0.01" name="monto" class="form-control" placeholder="Monto Q" required></div><div class="col-auto"><button class="btn btn-success">Guardar</button></div></form>
  <table class="table table-sm table-bordered"><thead><tr><th>ID</th><th class="text-end">Monto (Q)</th></tr></thead><tbody>
  <?php $total=0; while($v=$res->fetch_assoc()): $total += $v['monto']; ?>
    <tr><td><?php echo $v['id']; ?></td><td class="text-end">Q <?php echo number_format($v['monto'],2); ?></td></tr>
  <?php endwhile; ?></tbody>
  <tfoot><tr><th>Total</th><th class="text-end">Q <?php echo number_format($total,2); ?></th></tr></tfoot></table>
  <a href="../menu.php" class="btn btn-secondary">Volver</a>
</body></html>