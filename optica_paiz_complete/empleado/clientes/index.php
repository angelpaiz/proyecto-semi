<?php
session_start();
if(!isset($_SESSION['usuario'])){ header('Location: ../../index.php'); exit(); }
include('../../includes/conexion.php');
$q = $conn->real_escape_string($_GET['q'] ?? '');
if($q!=''){
    $res = $conn->query("SELECT * FROM clientes WHERE nombre LIKE '%$q%' OR apellido LIKE '%$q%' ORDER BY apellido, nombre LIMIT 200");
} else {
    $res = $conn->query("SELECT * FROM clientes ORDER BY id DESC LIMIT 100");
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Clientes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-4">
  <h3>Clientes</h3>
  <form class="row g-2 mb-3"><div class="col-auto"><input name="q" class="form-control" placeholder="Buscar por nombre o apellido" value="<?php echo htmlspecialchars($q); ?>"></div>
  <div class="col-auto"><button class="btn btn-primary">Buscar</button></div></form>
  <a class="btn btn-success mb-3" href="nuevo.php">Nuevo cliente</a>
  <table class="table table-sm table-bordered"><thead><tr><th>Nombre</th><th>Edad</th><th>Celular</th><th>Acciones</th></tr></thead><tbody>
  <?php while($c = $res->fetch_assoc()): ?>
    <tr><td><?php echo htmlspecialchars($c['nombre'].' '.$c['apellido']); ?></td><td><?php echo intval($c['edad']); ?></td><td><?php echo htmlspecialchars($c['celular']); ?></td>
    <td><a class="btn btn-info btn-sm" href="ver.php?id=<?php echo $c['id']; ?>">Ver</a></td></tr>
  <?php endwhile; ?></tbody></table>
  <a href="../../menu.php" class="btn btn-secondary">Volver</a>
</body></html>