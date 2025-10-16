<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CineB - Cartelera</title>
<link rel="stylesheet" href="ss.css">
</head>
<body>
<h1>"CINEB"</h1>
<h2>"Bienvenido a CineB"</h2>
Donde cada historia cobra vida en la gran pantalla
Prepárate para sumergirte en un mundo de emociones, acción, risas y romance. En nuestro cine, no solo proyectamos películas: creamos experiencias que te acompañan mucho después de que se apagan las luces.

Ya sea que vengas por la adrenalina de las carreras callejeras, el drama de un amor prohibido, o la comedia que te hará reír hasta las lágrimas, aquí encontrarás algo que te hará vibrar.</p>
<h2>"Cartelera"</h2>
<div class="cartelera">
  <div class="pelicula"><img src="img/scarface.jpg"><h3>Scarface</h3><p>Tony Montana, un refugiado cubano, llega a Miami sin nada y asciende en el mundo del narcotráfico hasta convertirse en un poderoso capo. Su ambición desmedida lo lleva a una vida de excesos, violencia y finalmente, a su caída.</p></div>
  <div class="pelicula"><img src="img/ricoomuerto.jpg"><h3>Rico o Muerto</h3><p>Basada en la vida del rapero 50 Cent, esta película sigue a Marcus, un joven huérfano que se convierte en narcotraficante pero decide dejar ese mundo para perseguir su sueño de triunfar en la música.</p></div>
  <div class="pelicula"><img src="img/rapidos.jpg"><h3>Rápidos y Furiosos: Reto Tokio</h3><p>Sean Boswell, un joven problemático, se muda a Tokio para evitar la cárcel. Allí descubre el mundo del drifting, un estilo de carreras callejeras, y se ve envuelto en conflictos con mafias locales.</p></div>
  <div class="pelicula"><img src="img/soncomoninos.jpg"><h3>Son como Niños</h3><p>Cinco amigos de la infancia se reúnen tras la muerte de su entrenador de baloncesto. Junto a sus familias, pasan un fin de semana en una casa junto al lago, reviviendo viejos tiempos y enfrentando los retos de la adultez.</p></div>
  <div class="pelicula"><img src="img/duele.jpg"><h3>Amar te Duele</h3><p>Renata, una chica de clase alta, se enamora de Ulises, un joven de clase baja. Su relación enfrenta el rechazo de sus familias y amigos, en una historia inspirada en “Romeo y Julieta” que retrata las divisiones sociales en México.</p></div>
  <div class="pelicula"><img src="img/badboys.jpg"><h3>Bad Boys</h3><p>Dos detectives de Miami, Mike y Marcus, deben recuperar un alijo de heroína robado. Su estilo irreverente y explosivo los lleva a enfrentarse a peligrosos criminales mientras intentan resolver el caso.</p></div>
  <div class="pelicula"><img src="img/amor.jpg"><h3>El Amor No Cuesta Nada</h3><p>Alvin, un chico impopular, paga a una chica popular para que finja ser su novia. Su plan lo convierte en el centro de atención, pero pronto descubre que la popularidad tiene un precio emocional.</p></div>
  <div class="pelicula"><img src="img/caido.jpg"><h3>Como Caído del Cielo</h3><p>Pedro Infante, atrapado en el limbo por su vida mujeriega, regresa a la Tierra en el cuerpo de un imitador para redimirse y ganarse el cielo. Es una comedia musical con tintes fantásticos.</p></div>
  <div class="pelicula"><img src="img/honor.jpg"><h3>Juego de Honor</h3><p>Basada en hechos reales, narra la historia del entrenador Ken Carter, quien exige disciplina académica a su equipo de baloncesto. Su enfoque genera controversia, pero transforma la vida de sus jugadores.</p></div>
  <div class="pelicula"><img src="img/que.jpg"><h3>¿Qué Pasó Ayer?</h3><p>Tres amigos despiertan en Las Vegas sin recordar nada de la despedida de soltero que celebraron. El novio ha desaparecido y deben reconstruir los hechos de la noche anterior para encontrarlo antes de la boda.</p></div>
</div>


<h1>"Compra tus boletos"</h1>
<form action="registrar.php" method="POST" oninput="calcularBoletos()" onsubmit="return validarFormulario()">

<label>Total de boletos:</label>
<input type="number" id="total_boletos" name="total_boletos" min="1" required>

<div id="seccionNinos" style="display:none;">
  <label>¿Llevar niños?</label>
  <select id="ninos" name="lleva_ninos" onchange="mostrarCampo()">
    <option value="no">No</option>
    <option value="si">Sí</option>
  </select>

  <div id="campoNinos" style="display:none;">
    <label>Boletos niños:</label>
    <input type="number" id="boletos_ninos" name="boletos_ninos" min="0" value="0" onchange="ajustarAdultos()">
  </div>
</div>

<label>Boletos adultos:</label>
<input type="number" id="boletos_adultos" name="boletos_adultos" min="0" value="0" readonly>

<label>Nombre:</label>
<input type="text" name="nombre" required>

<label>Película:</label>
<select name="pelicula" required>
<option>Scarface</option>
<option>Rico o Muerto</option>
<option>Rápidos y Furiosos: Reto Tokio</option>
<option>Son como Niños</option>
<option>Amar te Duele</option>
<option>Bad Boys</option>
<option>El Amor No Cuesta Nada</option>
<option>Como Caído del Cielo</option>
<option>Juego de Honor</option>
<option>¿Qué Pasó Ayer?</option>
</select>

<label>Tipo de sala:</label>
<select name="tipo_sala" id="tipo_sala" required>
<option value="Normal">Normal ($75)</option>
<option value="3D">3D ($110)</option>
<option value="VIP">VIP ($145)</option>
</select>

<input type="submit" value="Registrar">
<input type="reset" value="Limpiar">
</form>

<br><br>
<a href="listar.php">Ver registros</a>
<br><br><br>

<script>
function calcularBoletos(){
  const total = parseInt(document.getElementById("total_boletos").value) || 0;
  const seccionNinos = document.getElementById("seccionNinos");

  if(total > 1){
    seccionNinos.style.display = "block";
  } else {
    seccionNinos.style.display = "none";
    document.getElementById("ninos").value = "no";
    document.getElementById("campoNinos").style.display = "none";
    document.getElementById("boletos_ninos").value = 0;
  }
  ajustarAdultos();
}

function mostrarCampo(){
  const op = document.getElementById("ninos").value;
  document.getElementById("campoNinos").style.display = (op === "si") ? "block" : "none";
  ajustarAdultos();
}

function ajustarAdultos(){
  const total = parseInt(document.getElementById("total_boletos").value) || 0;
  const ninos = parseInt(document.getElementById("boletos_ninos").value) || 0;


  if(ninos > total){
    alert("No puedes tener más boletos de niños que el total de boletos.");
    document.getElementById("boletos_ninos").value = 0;
  }

  const adultos = total - (parseInt(document.getElementById("boletos_ninos").value) || 0);
  document.getElementById("boletos_adultos").value = adultos >= 0 ? adultos : 0;
}


function validarFormulario(){
  const total = parseInt(document.getElementById("total_boletos").value) || 0;
  const ninos = parseInt(document.getElementById("boletos_ninos").value) || 0;

  if(ninos > total){
    alert("Error: los boletos de niños no pueden ser mayores al total de boletos.");
    return false;
  }

  return true;
}
</script>
</body>
</html>
