<?php
session_start();
if(!isset($_SESSION['usuario'])){ header('Location: ../../index.php'); exit(); }
include('../../includes/conexion.php');
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nombre = $conn->real_escape_string($_POST['nombre'] ?? '');
    $apellido = $conn->real_escape_string($_POST['apellido'] ?? '');
    $edad = intval($_POST['edad'] ?? 0);
    $celular = $conn->real_escape_string($_POST['celular'] ?? '');
    $trabajo = $conn->real_escape_string($_POST['trabajo'] ?? '');
    if($nombre && $apellido){
        $conn->query("INSERT INTO clientes(nombre,apellido,edad,celular,trabajo) VALUES('$nombre','$apellido',$edad,'$celular','$trabajo')");
        header('Location: index.php');
        exit();
    } else { $error='Falta nombre o apellido'; }
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Nuevo Cliente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-4">
  <h3>Nuevo cliente</h3>
  <?php if(isset($error)): ?><div class="alert alert-warning"><?php echo $error; ?></div><?php endif; ?>
  <form method="post" class="row g-2">
    <div class="col-md-6"><input name="nombre" class="form-control" placeholder="Nombre" required></div>
    <div class="col-md-6"><input name="apellido" class="form-control" placeholder="Apellido" required></div>
    <div class="col-md-3"><input type="number" name="edad" class="form-control" placeholder="Edad"></div>
    <div class="col-md-3"><input name="celular" class="form-control" placeholder="Celular"></div>
    <div class="col-md-6"><input name="trabajo" class="form-control" placeholder="Trabajo"></div>
    <div class="col-12"><button class="btn btn-success">Guardar</button></div>
  </form>
  <a href="index.php" class="btn btn-secondary mt-3">Volver</a>
</body></html>