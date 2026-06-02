<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contactos</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Tus estilos personalizados -->
  <link rel="stylesheet" href="css/estilos.css" />

  <style>
    /* Body y html ocupan todo el alto */
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    /* Contenido principal flexible */
    main {
      flex: 1 0 auto;
      padding-top: 150px; /* Ajusta según la altura del navbar */
    }

    /* Footer fijo abajo */
    footer {
      flex-shrink: 0;
    }
  </style>
</head>

<body class="texth2" background="img/Back02.png">

  <!-- Navbar -->
  <nav class="navbar mi-navbar fixed-top navbar-expand-lg" style="background-color:#720f36;">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="img/logoblanco01.png" alt="Logo" width="40" height="40" class="d-inline-block align-text-top">
      </a>
      <a class="navbar-brand mx-auto d-flex align-items-center" href="#">
        <span class="ms-5" style="color: #ffffff;"><h3><b>CONTACTOS</b></h3></span>
      </a>
      <a href="index.php"><button type="button" class="btn btn-outline-light">Volver al Inicio</button></a>
    </div>
  </nav>

  <!-- Contenido principal -->
  <main class="d-flex flex-column align-items-center justify-content-center">
    <div class="card shadow-lg p-4 text-center" style="max-width: 500px; border-radius: 15px;">
      <h4 class="mb-3">Atención Ciudadana</h4>
      <p class="fs-5 fw-bold">7791030253</p>

      <div class="d-flex justify-content-around mt-4">
        <!-- Botón WhatsApp -->
        <a href="https://wa.me/527791030253" target="_blank" class="btn btn-success btn-lg">
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
        <!-- Botón Llamada -->
        <a href="tel:7791030253" class="btn btn-primary btn-lg">
          <i class="bi bi-telephone-fill"></i> Llamar
        </a>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="text-white text-center py-3 mt-5" style="background-color: #251125;">
    <p class="mb-0">© 2025 Gobierno Municipal de Tizayuca - Comunicación Social</p>
    <br>
    <img src="img/logoblanco02.png" height="120px">
  </footer>

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
