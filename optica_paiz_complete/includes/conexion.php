<?php
$servername = "localhost";
$username = "root";
$contraseña = "";
$dbname = "optica_paiz";

$conn = mysqli_connect($servername, $username, $contraseña, $dbname);
if ($conn->connect_error) {
     die("Error de conexion: ". mysqli_connect_error());
}

?>

