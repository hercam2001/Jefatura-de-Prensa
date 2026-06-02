<?php
$carpeta = 'img/banners/';
$archivoJson = 'data/banners.json';

if (!empty($_FILES['banner']['tmp_name'])) {
  $nombre = time() . '_' . basename($_FILES['banner']['name']);
  $rutaDestino = $carpeta . $nombre;
  $url = trim($_POST['url'] ?? '');

  if (move_uploaded_file($_FILES['banner']['tmp_name'], $rutaDestino)) {
    // Leer archivo JSON
    $banners = file_exists($archivoJson)
      ? json_decode(file_get_contents($archivoJson), true)
      : [];

    // Agregar nuevo banner
    $banners[] = [
      'imagen' => $rutaDestino,
      'url' => $url
    ];

    file_put_contents($archivoJson, json_encode($banners, JSON_PRETTY_PRINT));
    header("Location: panel.php");
    exit;
  } else {
    echo "Error al subir el archivo.";
  }
} else {
  echo "No se recibió archivo.";
}
?>
