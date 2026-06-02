<?php
require('../libs/fpdf.php');

// ✅ Clase personalizada con membrete y margen superior
class PDFConMembrete extends FPDF {
  function Header() {
    // Membrete en cada página
    $this->Image('../img/plantillas/Plantilla.png', 0, 0, 210, 297);
    $this->SetY(35); // 📏 Espacio superior más compacto
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $fecha = $_POST['fecha'];
  $meses = [
    '01' => 'enero', '02' => 'febrero', '03' => 'marzo', '04' => 'abril',
    '05' => 'mayo', '06' => 'junio', '07' => 'julio', '08' => 'agosto',
    '09' => 'septiembre', '10' => 'octubre', '11' => 'noviembre', '12' => 'diciembre'
  ];

  $timestamp = strtotime($fecha);
  $dia = date('d', $timestamp);
  $mes = date('m', $timestamp);
  $anio = date('Y', $timestamp);
  $fecha_legible = "$dia de " . $meses[$mes] . " de $anio";

  $descripcion = $_POST['descripcion'];
  $categoria = $_POST['categoria'];
  $contenidoPDF = $_POST['contenido_pdf'];
  $boletin = $_POST['boletin'];
  $imagen = '';

  // 📸 Subida de imagen
  if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
    $nombreImagen = basename($_FILES['imagen']['name']);
    $rutaDestino = '../img/' . $nombreImagen;
    move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino);
    $imagen = 'img/' . $nombreImagen;
  }

  // 📄 Generar PDF
  $nombrePDF = uniqid('tarjeta_') . '.pdf';
  $rutaPDF = '../pdfs/' . $nombrePDF;

  $pdf = new PDFConMembrete();
  $pdf->AddPage();
  $pdf->SetMargins(15, 35, 15); // 🔹 márgenes reducidos
  $pdf->SetAutoPageBreak(true, 20); // 🔹 margen inferior más compacto

  // 🆔 Número de Boletín
  $pdf->SetFont('Arial', 'B', 10); // 🔹 un poco más pequeño
  $pdf->SetTextColor(0, 0, 0);
  $pdf->SetY(10);
  $pdf->Cell(0, 8, utf8_decode("Boletín $boletin"), 0, 1, 'R');

  // 📅 Fecha
  $pdf->SetFont('Arial', 'B', 11); // 🔹 más compacto
  $pdf->SetY(15);
  $pdf->Cell(0, 8, $fecha_legible, 0, 1, 'R');
  $pdf->Ln(8);

  // 📰 Descripción (título)
  $pdf->SetFont('Arial', 'B', 13); // 🔹 ligeramente reducido
  $pdf->MultiCell(0, 7, utf8_decode($descripcion), 0, 'C');
  $pdf->Ln(6);

  // 📝 Contenido del boletín
  $pdf->SetFont('Arial', '', 10); // 🔹 letra más pequeña
  $pdf->MultiCell(0, 6, utf8_decode(strip_tags($contenidoPDF)), 0, 'J'); // 🔹 interlineado más compacto

  // Guardar PDF
  $pdf->Output('F', $rutaPDF);

  // 💾 Guardar tarjeta en JSON
  $nuevaTarjeta = [
    "boletin" => $boletin,
    "fecha" => $fecha,
    "descripcion" => $descripcion,
    "categoria" => $categoria,
    "url" => 'pdfs/' . $nombrePDF,
    "imagen" => $imagen
  ];

  $archivo = '../data/tarjetas.json';
  $tarjetas = [];

  if (file_exists($archivo)) {
    $tarjetas = json_decode(file_get_contents($archivo), true);
  }

  array_unshift($tarjetas, $nuevaTarjeta);
  file_put_contents($archivo, json_encode($tarjetas, JSON_PRETTY_PRINT));

  // Redirigir de regreso al panel
  header('Location: ../panel.php');
  exit();
}
?>
