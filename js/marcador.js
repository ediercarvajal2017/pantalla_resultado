function actualizarMarcador() {
  fetch('api/get_marcador.php')
    .then(response => response.json())
    .then(data => {
      document.getElementById('equipo1_nombre').textContent = data.equipo1_nombre;
      document.getElementById('equipo2_nombre').textContent = data.equipo2_nombre;
      document.getElementById('equipo1_puntos').textContent = data.equipo1_puntos;
      document.getElementById('equipo2_puntos').textContent = data.equipo2_puntos;
      document.getElementById('equipo1_escudo').src = data.equipo1_escudo;
      document.getElementById('equipo2_escudo').src = data.equipo2_escudo;
    });
}
setInterval(actualizarMarcador, 1000);
document.addEventListener('DOMContentLoaded', actualizarMarcador);
