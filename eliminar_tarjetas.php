<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $index = $_POST['index'];
  $archivo = '../data/tarjetas.json';
  $tarjetas = json_decode(file_get_contents($archivo), true);

  if (isset($tarjetas[$index])) {
    unset($tarjetas[$index]);
    $tarjetas = array_values($tarjetas);
    file_put_contents($archivo, json_encode($tarjetas, JSON_PRETTY_PRINT));
  }

  header('Location: ../panel.php');
  exit();
}
?>
