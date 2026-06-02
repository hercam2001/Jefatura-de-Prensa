<?php
$archivoJson = 'data/banners.json';

if (isset($_POST['indice'])) {
  $indice = intval($_POST['indice']);

  if (file_exists($archivoJson)) {
    $banners = json_decode(file_get_contents($archivoJson), true);

    if (isset($banners[$indice])) {
      $ruta = $banners[$indice]['imagen'];
      if (file_exists($ruta)) unlink($ruta);

      array_splice($banners, $indice, 1);
      file_put_contents($archivoJson, json_encode($banners, JSON_PRETTY_PRINT));
    }
  }
}
header("Location: panel.php");
exit;
?>
