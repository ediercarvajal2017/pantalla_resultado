<?php
// ...existing code...
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Marcador en Tiempo Real</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <div class="marcador">
    <div class="equipo">
      <img id="equipo1_escudo" src="img/escudos/default1.png" alt="Escudo Equipo 1">
      <div id="equipo1_nombre">Equipo 1</div>
      <div class="puntos" id="equipo1_puntos">0</div>
    </div>
    <div class="equipo">
      <img id="equipo2_escudo" src="img/escudos/default2.png" alt="Escudo Equipo 2">
      <div id="equipo2_nombre">Equipo 2</div>
      <div class="puntos" id="equipo2_puntos">0</div>
    </div>
  </div>
  <script src="js/marcador.js"></script>
</body>
</html>
