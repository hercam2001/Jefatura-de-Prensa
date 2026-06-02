<?php
if (isset($_POST['index'])) {
  $index = intval($_POST['index']);
  $archivo = '../data/tarjetas.json';

  if (file_exists($archivo)) {
    $tarjetas = json_decode(file_get_contents($archivo), true);
    if (isset($tarjetas[$index])) {
      unset($tarjetas[$index]);
      $tarjetas = array_values($tarjetas); // Reindexar
      file_put_contents($archivo, json_encode($tarjetas, JSON_PRETTY_PRINT));
    }
  }
}
header('Location: ../panel.php');
exit;
