<?php
session_start();
if(!isset($_SESSION['usuario'])){ header('Location: ../../index.php'); exit(); }
include('../../includes/conexion.php');
$id = intval($_GET['id'] ?? 0);
$cliente = $conn->query("SELECT * FROM clientes WHERE id=$id")->fetch_assoc();
if(!$cliente) { die('Cliente no encontrado'); }
// obtener compra más reciente
$compra = $conn->query("SELECT * FROM compras WHERE cliente_id=$id ORDER BY id DESC LIMIT 1")->fetch_assoc();
$total_compra = $compra['total'] ?? 0.0;
$pagos = [];
$total_pagos = 0.0;
if($compra){
    $rs = $conn->query("SELECT * FROM pagos WHERE compra_id=".$compra['id']." ORDER BY fecha, id");
    while($p = $rs->fetch_assoc()){ $pagos[]=$p; $total_pagos += $p['monto']; }
}
$saldo = max(0, $total_compra - $total_pagos);
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Cliente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-4">
  <a href="index.php" class="btn btn-link">← Volver</a>
  <h3><?php echo htmlspecialchars($cliente['nombre'].' '.$cliente['apellido']); ?></h3>
  <ul class="list-group mb-3"><li class="list-group-item">Edad: <?php echo intval($cliente['edad']); ?></li>
  <li class="list-group-item">Celular: <?php echo htmlspecialchars($cliente['celular']); ?></li>
  <li class="list-group-item">Trabajo: <?php echo htmlspecialchars($cliente['trabajo']); ?></li></ul>

  <div class="card mb-3"><div class="card-body">
    <h5>Registrar compra de lentes</h5>
    <form method="post" action="guardar_compra.php" class="row g-2">
      <input type="hidden" name="cliente_id" value="<?php echo $cliente['id']; ?>">
      <div class="col-auto"><label class="form-label">Fecha</label><input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" class="form-control"></div>
      <div class="col-auto"><label class="form-label">Total (Q)</label><input type="number" step="0.01" name="total" class="form-control" required></div>
      <div class="col-auto align-self-end"><button class="btn btn-primary">Guardar compra</button></div>
    </form>

    <?php if($compra): ?>
      <div class="mt-3">
        <p><strong>Total:</strong> Q <?php echo number_format($total_compra,2); ?> — <strong>Pagado:</strong> Q <?php echo number_format($total_pagos,2); ?> — <strong>Saldo:</strong> Q <?php echo number_format($saldo,2); ?></p>
        <h6>Abonos</h6>
        <form method="post" action="registrar_pago.php" class="row g-2 mb-2">
          <input type="hidden" name="compra_id" value="<?php echo $compra['id']; ?>">
          <div class="col-auto"><input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" class="form-control"></div>
          <div class="col-auto"><input type="number" step="0.01" name="monto" class="form-control" placeholder="Monto Q" required></div>
          <div class="col-auto align-self-end"><button class="btn btn-success">Registrar abono</button></div>
        </form>

        <table class="table table-sm table-bordered"><thead><tr><th>Fecha</th><th class="text-end">Monto</th></tr></thead><tbody>
        <?php foreach($pagos as $p): ?>
          <tr><td><?php echo $p['fecha']; ?></td><td class="text-end">Q <?php echo number_format($p['monto'],2); ?></td></tr>
        <?php endforeach; ?>
        </tbody></table>
      </div>
    <?php endif; ?>
  </div></div>
</body></html>