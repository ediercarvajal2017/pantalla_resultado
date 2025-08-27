<?php
require_once '../includes/db.php';
$sql = "SELECT p.equipo1_puntos, p.equipo2_puntos, e1.nombre AS equipo1_nombre, e2.nombre AS equipo2_nombre, e1.escudo AS equipo1_escudo, e2.escudo AS equipo2_escudo FROM partido p JOIN equipo e1 ON p.equipo1_id = e1.id JOIN equipo e2 ON p.equipo2_id = e2.id WHERE p.id = 1";
$stmt = $pdo->query($sql);
$row = $stmt->fetch();
echo json_encode([
  'equipo1_nombre' => $row['equipo1_nombre'],
  'equipo2_nombre' => $row['equipo2_nombre'],
  'equipo1_puntos' => $row['equipo1_puntos'],
  'equipo2_puntos' => $row['equipo2_puntos'],
  'equipo1_escudo' => 'img/escudos/' . $row['equipo1_escudo'],
  'equipo2_escudo' => 'img/escudos/' . $row['equipo2_escudo'],
]);
?>
