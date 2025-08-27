<?php
// ...existing code...
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel Administrador - Marcador</title>
  <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
  <h2>Panel de Administración</h2>
  <form method="post" action="../api/set_punto.php" id="formPunto">
  <button type="button" onclick="enviarPunto(1)">Sumar punto Equipo 1</button>
  <button type="button" onclick="enviarPunto(2)">Sumar punto Equipo 2</button>
  </form>
  <script>
    function enviarPunto(equipo) {
      var formData = new FormData();
      formData.append('equipo', equipo);
      fetch('../api/set_punto.php', {
        method: 'POST',
        body: formData
      })
      .then(r => r.text())
      .then(alert);
    }
  </script>
</body>
</html>
