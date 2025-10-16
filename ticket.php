<?php
$conexion = new mysqli("localhost","root","","cineb");
if($conexion->connect_errno){
    echo "Error: ".$conexion->connect_error;
    exit();
}

$id = $_GET['id'];
$result = $conexion->query("SELECT * FROM boletos WHERE id=$id");
$row = $result->fetch_assoc();

$imagenes = [
    "Scarface" => "scarface.jpg",
    "Rico o Muerto" => "ricoomuerto.jpg",
    "Rápidos y Furiosos: Reto Tokio" => "rapidos.jpg",
    "Son como Niños" => "soncomoninos.jpg",
    "Amar te Duele" => "duele.jpg",
    "Bad Boys" => "badboys.jpg",
    "El Amor No Cuesta Nada" => "amor.jpg",
    "Como Caído del Cielo" => "caido.jpg",
    "Juego de Honor" => "honor.jpg",
    "¿Qué Pasó Ayer?" => "que.jpg"
];

$imagen_pelicula = $imagenes[$row['pelicula']] ?? "default.jpg";
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket de Compra</title>
<link rel="stylesheet" href="ss.css">
</head>
<body>

<div class="ticket">
  <h1> Ticket de Compra</h1>
  <img src="img/<?php echo $imagen_pelicula; ?>" alt="<?php echo $row['pelicula']; ?>" width="250">

  <h2><?php echo $row['pelicula']; ?></h2>
  <p><b>Nombre:</b> <?php echo $row['nombre']; ?></p>
  <p><b>Sala:</b> <?php echo $row['tipo_sala']; ?></p>
  <p><b>Boletos adultos:</b> <?php echo $row['boletos_adultos']; ?></p>
  <p><b>Boletos niños:</b> <?php echo $row['boletos_ninos']; ?></p>
  <p><b>Total de boletos:</b> <?php echo $row['boletos_adultos'] + $row['boletos_ninos']; ?></p>

  <div class="precio">
    <p><b>Subtotal (sin IVA):</b> $<?php echo number_format($row['subtotal'], 2); ?></p>
    <p><b>IVA (16%):</b> $<?php echo number_format($row['iva'], 2); ?></p>
    <p><b>Total final:</b> $<?php echo number_format($row['total'], 2); ?></p>
  </div>

  <a href="index.php">Regresar</a>
</div>

</body>
</html>
