<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $indice = isset($_POST['indice']) ? intval($_POST['indice']) : -1;

  if ($indice < 0) {
    die('Índice no válido.');
  }

  $cuadros = [];
  $rutaJson = 'data/cuadricula.json';

  if (file_exists($rutaJson)) {
    $cuadros = json_decode(file_get_contents($rutaJson), true);
  }

  if (!isset($cuadros[$indice])) {
    die('El cuadro no existe.');
  }

  // Si se sube una nueva imagen
  if (!empty($_FILES['imagen']['name'])) {
    $directorio = 'img/';
    $archivoNombre = basename($_FILES['imagen']['name']);
    $rutaCompleta = $directorio . $archivoNombre;

    // Mover archivo
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaCompleta)) {
      $cuadros[$indice]['imagen'] = $rutaCompleta;
    } else {
      die('Error al subir la nueva imagen.');
    }
  }

  // Actualizar URL (opcional)
  $cuadros[$indice]['url'] = isset($_POST['url']) ? trim($_POST['url']) : '';

  // Guardar cambios
  file_put_contents($rutaJson, json_encode($cuadros, JSON_PRETTY_PRINT));

  // Redirigir con mensaje
  header('Location: panel.php?cuadro_actualizado=1');
  exit;
}
?>
