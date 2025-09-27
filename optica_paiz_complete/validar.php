<?php
session_start();
include("includes/conexion.php");

    $username = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

$sql = "SELECT * FROM usuarios WHERE usuario='$username' AND contraseña='$contraseña'";
$res = mysqli_query($conn, $sql);
if(mysqli_num_rows($res) > 0){
    $row = mysqli_fetch_assoc($res);
    $_SESSION['usuario'] = $row['usuario'];
    $_SESSION['rol'] = $row['rol'];
    $_SESSION['uid'] = $row['id'];
    header('Location: menu.php');
    exit();
} else {
    echo "USUARIO Y CONTRASEÑA INCORRECTOS";
}
?>


