<?php
$conexion = new mysqli("localhost","root","","cineb");
if($conexion->connect_errno){ echo "Error: ".$conexion->connect_error; exit(); }

$id = $_GET['id'];
$result = $conexion->query("SELECT * FROM boletos WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Modificar registro</title>
<link rel="stylesheet" href="ss.css">
</head>
<body>
<h1>Modificar Registro</h1>
<form action="actualizar.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Nombre:</label>
<input type="text" name="nombre" value="<?php echo $row['nombre']; ?>" required>

<label>Película:</label>
<select name="pelicula" required>
<?php
$peliculas = ["Scarface","Rico o Muerto","Rápidos y Furiosos: Reto Tokio","Son como Niños","Amar te Duele","Bad Boys","El Amor No Cuesta Nada","Como Caído del Cielo","Juego de Honor","¿Qué Pasó Ayer?"];
foreach($peliculas as $p){
    $sel = ($p==$row['pelicula']) ? "selected" : "";
    echo "<option $sel>$p</option>";
}
?>
</select>

<label>Tipo de sala:</label>
<select name="tipo_sala" required>
<option value="Normal" <?php if($row['tipo_sala']=="Normal") echo "selected"; ?>>Normal ($75)</option>
<option value="3D" <?php if($row['tipo_sala']=="3D") echo "selected"; ?>>3D ($110)</option>
<option value="VIP" <?php if($row['tipo_sala']=="VIP") echo "selected"; ?>>VIP ($145)</option>
</select>

<label>Boletos adultos:</label>
<input type="number" name="boletos_adultos" value="<?php echo $row['boletos_adultos']; ?>" min="0">

<label>Boletos niños:</label>
<input type="number" name="boletos_ninos" value="<?php echo $row['boletos_ninos']; ?>" min="0">

<input type="submit" value="Actualizar">
<a href="listar.php">Cancelar</a>
</form>
</body>
</html>
