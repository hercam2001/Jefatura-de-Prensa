<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $boletin = $_POST['boletin']
  $fecha = $_POST['fecha'];
  $descripcion = $_POST['descripcion'];
  $categoria = $_POST['categoria'];
  $url = $_POST['url'];
  $imagen = '';

  if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
    $nombreImagen = basename($_FILES['imagen']['name']);
    $rutaDestino = '../img/' . $nombreImagen;
    move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino);
    $imagen = 'img/' . $nombreImagen;
  }

  $nuevaTarjeta = [
    "boletin" => $boletin,  
    "fecha" => $fecha,
    "descripcion" => $descripcion,
    "categoria" => $categoria,
    "url" => $url,
    "imagen" => $imagen
  ];

  $archivo = '../data/tarjetas.json';
  $tarjetas = [];

  if (file_exists($archivo)) {
    $tarjetas = json_decode(file_get_contents($archivo), true);
  }

  array_unshift($tarjetas, $nuevaTarjeta);
  file_put_contents($archivo, json_encode($tarjetas, JSON_PRETTY_PRINT));

  header('Location: ../panel.php');
  exit();
}
?>



