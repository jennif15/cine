<?php
$conexion = new mysqli("localhost","root","","cineb");
if($conexion->connect_errno){
    echo "Error: ".$conexion->connect_error;
    exit();
}

$nombre = $_POST['nombre'];
$pelicula = $_POST['pelicula'];
$tipo_sala = $_POST['tipo_sala'];
$boletos_adultos = (int)$_POST['boletos_adultos'];
$boletos_ninos = (int)$_POST['boletos_ninos'];

if(($boletos_adultos + $boletos_ninos) <= 0){
    die("Error: Debes seleccionar al menos un boleto.");
}

// 🔹 Precios finales (YA INCLUYEN IVA)
switch($tipo_sala){
    case "Normal": $precio_final = 75; break;
    case "3D": $precio_final = 110; break;
    case "VIP": $precio_final = 145; break;
    default: $precio_final = 0; break;
}


$precio_nino_final = $precio_final * 0.85;


$total = ($boletos_adultos * $precio_final) + ($boletos_ninos * $precio_nino_final);


$subtotal = $total / 1.16;


$iva = $total - $subtotal;

$query = "INSERT INTO boletos (nombre, pelicula, tipo_sala, boletos_adultos, boletos_ninos, subtotal, iva, total)
          VALUES ('$nombre', '$pelicula', '$tipo_sala', $boletos_adultos, $boletos_ninos, $subtotal, $iva, $total)";
$conexion->query($query);

$ultimo_id = $conexion->insert_id;


header("Location: ticket.php?id=$ultimo_id");
exit();
?>
