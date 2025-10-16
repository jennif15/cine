<?php
$conexion = new mysqli("localhost","root","","cineb");
if($conexion->connect_errno){ echo "Error: ".$conexion->connect_error; exit(); }

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$pelicula = $_POST['pelicula'];
$tipo_sala = $_POST['tipo_sala'];
$boletos_adultos = $_POST['boletos_adultos'];
$boletos_ninos = $_POST['boletos_ninos'];

$precio = 0;
if($tipo_sala=="Normal") $precio=75;
if($tipo_sala=="3D") $precio=110;
if($tipo_sala=="VIP") $precio=145;

$subtotal = ($boletos_adultos + $boletos_ninos*0.85)*$precio;
$iva = $subtotal*0.16;
$total = $subtotal+$iva;

$conexion->query("UPDATE boletos SET nombre='$nombre', pelicula='$pelicula', tipo_sala='$tipo_sala', boletos_adultos=$boletos_adultos, boletos_ninos=$boletos_ninos, subtotal=$subtotal, iva=$iva, total=$total WHERE id=$id");

header("Location: listar.php");
?>
