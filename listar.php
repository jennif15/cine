<?php
$conexion = new mysqli("localhost","root","","cineb");
if($conexion->connect_errno){ echo "Error: ".$conexion->connect_error; exit(); }

$result = $conexion->query("SELECT * FROM boletos");
echo "<!DOCTYPE html>";
echo "<html lang='es'>";
echo "<head><meta charset='UTF-8'><title>Registros CineB</title><link rel='stylesheet' href='ss.css'></head>";
echo "<h1>Registros CineB</h1>";
echo "<table border='1' style='margin:auto;'>";
echo "<tr><th>Nombre</th><th>Película</th><th>Sala</th><th>Adultos</th><th>Niños</th><th>Subtotal</th><th>IVA</th><th>Total</th><th>Acciones</th></tr>";
while($row=$result->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row['nombre']."</td>";
    echo "<td>".$row['pelicula']."</td>";
    echo "<td>".$row['tipo_sala']."</td>";
    echo "<td>".$row['boletos_adultos']."</td>";
    echo "<td>".$row['boletos_ninos']."</td>";
    echo "<td>".$row['subtotal']."</td>";
    echo "<td>".$row['iva']."</td>";
    echo "<td>".$row['total']."</td>";
    echo "<td>
        <a href='modificar.php?id=".$row['id']."'>Editar</a> |
        <a href='eliminar.php?id=".$row['id']."'>Eliminar</a>
    </td>";
    echo "</tr>";
}
echo "</table>";
echo "<br><a href='index.php'>Regresar</a>";
?>
