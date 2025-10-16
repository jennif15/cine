<?php
include("conexion.php");
$id = $_GET['id'];
$consulta = $conexion->query("SELECT * FROM boletos WHERE id=$id");
$reg = $consulta->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar boleto</title>
<link rel="stylesheet" href="ss.css">
</head>
<body>
<h1>Editar registro</h1>
<form action="modificar.php" method="POST">
<input type="hidden" name="id" value="<?php echo $id; ?>">
<label>Nombre:</label>
<input type="text" name="nombre" value="<?php echo $reg['nombre']; ?>"><br><br>

<label>Película:</label>
<input type="text" name="pelicula" value="<?php echo $reg['pelicula']; ?>"><br><br>

<label>Tipo de sala:</label>
<input type="text" name="tipo_sala" value="<?php echo $reg['tipo_sala']; ?>"><br><br>

<label>Boletos adultos:</label>
<input type="number" name="boletos_adultos" value="<?php echo $reg['boletos_adultos']; ?>"><br><br>

<label>Boletos niños:</label>
<input type="number" name="boletos_ninos" value="<?php echo $reg['boletos_ninos']; ?>"><br><br>

<input type="submit" value="Guardar cambios">
</form>
</body>
</html>
