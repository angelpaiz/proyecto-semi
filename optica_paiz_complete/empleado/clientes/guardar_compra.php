<?php
session_start();
if(!isset($_SESSION['usuario'])){ header('Location: ../../index.php'); exit(); }
include('../../includes/conexion.php');
$cliente_id = intval($_POST['cliente_id'] ?? 0);
$fecha = $conn->real_escape_string($_POST['fecha'] ?? date('Y-m-d'));
$total = floatval($_POST['total'] ?? 0);
if($cliente_id && $total>0){
    $stmt = $conn->prepare("INSERT INTO compras(cliente_id,fecha,total) VALUES(?,?,?)");
    $stmt->bind_param('isd', $cliente_id, $fecha, $total);
    $stmt->execute();
    header('Location: ver.php?id='.$cliente_id);
    exit();
}
die('Datos inválidos');