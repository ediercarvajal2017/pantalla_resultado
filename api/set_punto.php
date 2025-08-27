<?php
require_once '../includes/db.php';
$equipo = $_POST['equipo'] ?? '';
if ($equipo === '1') {
    $sql = "UPDATE partido SET equipo1_puntos = equipo1_puntos + 1 WHERE id = 1";
} elseif ($equipo === '2') {
    $sql = "UPDATE partido SET equipo2_puntos = equipo2_puntos + 1 WHERE id = 1";
} else {
    http_response_code(400);
    echo 'Equipo inválido';
    exit;
}
$stmt = $pdo->prepare($sql);
$stmt->execute();
echo 'OK';
?>
