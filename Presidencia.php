<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <link rel="stylesheet" href="css/estilos.css" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/estilos.css" />
  <title>Presidencia</title>
  <!-- Bootstrap 5 CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"/>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
  />
</head>


<body class="texth2" background="img/Back3.png">

                                    <!--NAVBAR-->

<nav class="navbar mi-navbar fixed-top navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img src="img/logoblanco01.png" alt="" width="30" height="24" class="d-inline-block align-text-top">
    </a>
    <a class="navbar-brand mx-auto d-flex align-items-center" href="#">
      <span class="ms-2" style="color: #ffffff;"><h2><b>PRESIDENCIA</h2></span>
    </a>
    <a href="index.php">
      <button type="button" class="btn btn-outline-light">Volver al Inicio</button>
    </a>
  </div>
</nav>

<br>

<div class="container mt-5" style="text-align: center;">

<hr>
<br>

                          <!--SECCIÓN 1-->

<div class="container">
  <div class="row">
    <div class="col">
      <img src="img/Presidenta01.png" class="rounded mx-auto d-block" alt="..." style="height: 500px;">
    </div>
    <div class="col">
      <h1>Ing. Gretchen Alyne Atilano Moreno</h1>
      <hr>
      <h3>Presidenta Municipal Constitucional</h3>
      <h6>2024 - 2027</h6>
      <p>Como presidenta municipal, reafirmó el compromiso con la transparencia y el acceso a la información pública. En este sentido, se ha elaborado una nueva plataforma web, un canal diseñado para democratizar el acceso a la información y facilitar la comunicación entre el gobierno y la ciudadanía.</p> 
      <p>Este esfuerzo forma parte del cumplimiento del Acuerdo 4 del Plan Municipal de Desarrollo 2024-2027, que busca construir un gobierno cercano, moderno e incluyente. </p>
    </div>
  </div>
</div>

<br>
<hr>
<br>

<div class="container">
  <div class="row align-items-center">
    
    <!-- 🖼️ CARRUSEL (Primero en móviles, segundo en escritorio) -->
    <div class="col-md-6 order-1 order-md-2 mb-4">
      <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="img/gretchen01.jpg" class="d-block w-100" alt="">
            <div class="carousel-caption d-none d-md-block">
              <h5>First slide label</h5>
              <p>Some representative placeholder content for the first slide.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="img/gretchen02.jpg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <h5>Second slide label</h5>
              <p>Some representative placeholder content for the second slide.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="img/gretchen03.jpg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <h5>Third slide label</h5>
              <p>Some representative placeholder content for the third slide.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="img/gretshein.jpeg" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <h5>Fourth slide label</h5>
              <p>Some representative placeholder content for the fourth slide.</p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>

    <!-- 📝 TEXTO (Segundo en móviles, primero en escritorio) -->
    <div class="col-md-6 order-2 order-md-1">

      <h2>TIZAYUCA CIUDAD PRÓSPERA</h2>

      <hr>

      <p>A través de esta iniciativa, buscamos fortalecer la participación ciudadana y garantizar que cada persona tenga la oportunidad de estar informada sobre las acciones y decisiones que impactan nuestra comunidad. </p> 
      <p>Estamos convencidos de que una ciudadanía bien informada es fundamental para el desarrollo de un Tizayuca más justo y participativo. Juntos, avanzaremos hacia un futuro en el que todos se sientan parte activa de la construcción de nuestra sociedad.</p>

      <br>

      <img src="img/LosCompromisos.png" style="height: 80px;">
    </div>

  </div>
</div>

<br>

<!--REDES SOCIALES-->

<!-- SDK de Facebook -->
<div id="fb-root"></div>
<script async defer crossorigin="anonymous"
  src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v19.0"
  nonce="abc123"></script>

<!-- Fila con las 3 columnas -->
<div class="row mt-5 justify-content-center text-center">
  <h3>Sígueme:</h3>

  <!-- Previsualización scrollable del perfil de Facebook -->
  <div class="col-md-4 my-3">
    <div class="fb-page"
         data-href="https://www.facebook.com/profile.php?id=61560309368199"
         data-tabs="timeline"
         data-width="300"
         data-height="400"
         data-small-header="false"
         data-adapt-container-width="true"
         data-hide-cover="false"
         data-show-facepile="true">
    </div>
  </div>

  <div class="col-md-4 my-3">
    <div class="card shadow p-3" style="border-radius: 12px; background:#720f36;">
      <a href="https://www.facebook.com/profile.php?id=61560309368199&locale=es_LA">
        <img src="img/fb01.png" style="height: 80px;">
      </a>
      <span style="padding-left: 10px; color: #ffffff;">Gretchen Atilano</span>
    </div>
  </div>

  <!-- Tercera columna (igual) -->
  <div class="col-md-4 my-3">
    <div class="card shadow p-3" style="border-radius: 12px; background: #720f36;">
      <a href="https://www.instagram.com/gretchen_atilano?igsh=d2lhanhhM2JoMmg0">
        <img src="img/ig01.png" style="height: 80px;">
      </a>
      <span style="padding-left: 10px; color: #ffffff;">@gretchen_atilano</span>
    </div>
  </div>
</div>


</div>

 <!-- FOOTER -->
  <footer class="text-white text-center py-3 mt-5" style="background-color: #251125;">
    <p class="mb-0">© 2025 Gobierno Municipal de Tizayuca - Comunicación Social</p>
    <br>
    <img src="img/logoblanco02.png" height="120px">
  </footer>

  <!-- Bootstrap 5 JS Bundle (con Popper) -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
  ></script>
</body>
</html>
