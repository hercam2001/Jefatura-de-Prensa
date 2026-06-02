<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $titulo = $_POST['titulo'] ?? '';
  $ciudad = $_POST['ciudad'] ?? '';
  $subtitulo = $_POST['subtitulo'] ?? '';

  $data = [
    "titulo" => $titulo,
    "ciudad" => $ciudad,
    "subtitulo" => $subtitulo
  ];

  file_put_contents('data/titulo.json', json_encode($data, JSON_PRETTY_PRINT));

  // Redireccionar de nuevo al panel
  header('Location: panel.php'); // o el nombre real del panel
  exit;
}
?>
