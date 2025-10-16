<?php
$conexion = new mysqli("localhost","root","","cineb");
if($conexion->connect_errno){ echo "Error: ".$conexion->connect_error; exit(); }

$id = $_GET['id'];
$conexion->query("DELETE FROM boletos WHERE id=$id");
header("Location: listar.php");
?>
