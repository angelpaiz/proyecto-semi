<?php
session_start();
if(!isset($_SESSION['usuario'])){ header('Location: ../../index.php'); exit(); }
include('../../includes/conexion.php');
$compra_id = intval($_POST['compra_id'] ?? 0);
$fecha = $conn->real_escape_string($_POST['fecha'] ?? date('Y-m-d'));
$monto = floatval($_POST['monto'] ?? 0);
if($compra_id && $monto>0){
    $stmt = $conn->prepare("INSERT INTO pagos(compra_id,fecha,monto) VALUES(?,?,?)");
    $stmt->bind_param('isd', $compra_id, $fecha, $monto);
    $stmt->execute();
    // redirect back to client
    $cid = $conn->query('SELECT cliente_id FROM compras WHERE id='.$compra_id)->fetch_assoc()['cliente_id'] ?? 0;
    header('Location: ver.php?id='.$cid);
    exit();
}
die('Datos inválidos');