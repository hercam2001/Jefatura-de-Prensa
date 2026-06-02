<?php
$data = json_decode(file_get_contents('php://input'), true);
$orden = $data['nuevoOrden'];

$archivo = 'data/banners.json'; // o '../data/banners.json' si estás en una subcarpeta
if (!file_exists($archivo)) {
  echo json_encode(['success' => false]);
  exit;
}

$banners = json_decode(file_get_contents($archivo), true);
$nuevo = [];

foreach ($orden as $i) {
  $nuevo[] = $banners[$i];
}

file_put_contents($archivo, json_encode($nuevo, JSON_PRETTY_PRINT));
echo json_encode(['success' => true]);
