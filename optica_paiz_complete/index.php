<?php session_start(); ?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Óptica Paiz - Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center"><div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body">
      <h4 class="text-center mb-3">Óptica Paiz</h4>
      <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger">Usuario o contraseña incorrectos</div>
      <?php endif; ?>
      <form action="validar.php" method="post">
        <div class="mb-3"><label class="form-label">Usuario</label><input name="usuario" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Contraseña</label><input type="contraseña" name="contraseña" class="form-control" required></div>
        <button class="btn btn-primary w-100">Ingresar</button>
      </form>
    </div></div>
  </div></div>
</div></body></html>