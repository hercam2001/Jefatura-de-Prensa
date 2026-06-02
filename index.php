<!DOCTYPE html>
<html lang="es">

<head>
  <link rel="stylesheet" href="css/estilos.css" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Jefatura de Prensa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  .img-hover {
    transition: transform 0.4s ease, box-shadow 0.4s ease;
  }

  .img-hover:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    z-index: 2;
  }

  .secretarias-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 30px;
      max-width: 900px;
      margin: 80px auto;
      padding: 20px;
    }

    .secretaria {
      text-align: center;
      color: #ffffff;
    }

    .icono-redondo {
      width: 7s0px;
      height: 70px;
      background-color: white;
      color: #600026;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 10px auto;
      font-size: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .icono-redondo:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
    }

    .nombre-secretaria {
      font-size: 14px;
      margin-top: 5px;
    }

    .categorias-scroll {
      max-height: 250px; /* Ajusta el alto a lo que necesites */
      overflow-y: auto;
      overflow-x: hidden;
    }

/* SOLO PARA PC: aplicar scroll y sidebar fijo */
@media (min-width: 992px) {
  .categorias-scroll {
    max-height: 250px; /* Ajusta el alto a lo que necesites */
    overflow-y: auto;
    overflow-x: hidden;
  }

  .sidebar-fixed {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;        /* que ocupe toda la altura */
    width: 250px;         /* ancho del sidebar */
    background-color: #660033; /* tu color de fondo */
    overflow-y: auto;
    padding-top: 80px;    /* espacio para no chocar con navbar */
    z-index: 1000;
  }

  .content-wrapper {
    margin-left: 300px; /* mismo ancho que el sidebar */
  }


.sidebar-icon {
  width: 1em;    /* igual que el tamaño del icono */
  height: 1em;   /* mantener proporción cuadrada */
  object-fit: contain; /* ajusta la imagen dentro del cuadro sin deformarla */
}



</style>


</head>

<!------------------------------------------------------BODY--------------------------------------------------------->

<body class="body texth" background="img/Back02.png">

<!-------------------------------------NAVBAR----------------------------------------------->       

<div class="content">
  <nav class="navbar navbar-expand-lg navbar-dark mi-navbar fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand " href="#">
        <img src="img/unidad03.png" alt="Logo" style="width: 300px; height: 70px;">
      </a>
      <!-- Botón hamburguesa -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
              aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- Botón que abre el sidebar en móvil -->
      <button class="btn btn-light d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
        <i class="bi bi-list"></i>
      </button>
      <!-- SearchBar -->
      <div class="collapse navbar-collapse" id="navbarContent">
        <form class="d-flex ms-auto" role="search" onsubmit="return false;">
          <input class="form-control me-2" type="search" placeholder="Fecha ó Palabra Clave..." aria-label="Buscar" id="searchInput">
          <button class="btn btn-light" type="button" id="searchBtn"><i class="bi bi-search"></i></button>
        </form>
      </div>
    </div>
  </nav>
</div>

<!-------------------------------------SIDEBAR MOVIL----------------------------------------------->

<div class="offcanvas offcanvas-start text-white" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="background-color: #720f36;">
  <div class="offcanvas-header border-bottom border-light">
    <h5 class="offcanvas-title text-white" id="sidebarOffcanvasLabel">
      <i class="bi bi-list me-2"></i>Menú
    </h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
  </div>

  <div class="offcanvas-body">
    <ul class="list-unstyled">
      <li class="mb-3">
        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
          <i class="bi bi-house-door me-2"></i>Inicio
        </a>
      </li>

      <li class="mb-3">
        <a href="presidencia.php" class="text-white text-decoration-none d-flex align-items-center">
          <i class="bi bi-building me-2"></i>Presidencia
        </a>
      </li>

      <!-- Categorías -->
      <li class="mb-3">
        <button class="btn btn-sm btn-outline-light w-100 text-start" data-bs-toggle="collapse" data-bs-target="#categoriasCollapseMobile">
          <i class="bi bi-tags me-2"></i>Categorías
        </button>
        <ul class="collapse mt-2 ps-3" id="categoriasCollapseMobile">
          <li class="mb-2">
            <a href="#educacion" class="text-white text-decoration-none d-flex align-items-center" data-categoria="Educacion">
              <i class="bi bi-bank2 me-2"></i>Educacion
            </a>
          </li>
          <li class="mb-2">
            <a href="#gobierno" class="text-white text-decoration-none d-flex align-items-center" data-categoria="Gobierno">
              <i class="bi bi-bank2 me-2"></i>Gobierno
            </a>
          </li>
          <li class="mb-2">
            <a href="#seguridad" class="text-white text-decoration-none d-flex align-items-center" data-categoria="Seguridad">
              <i class="bi bi-shield-lock me-2"></i>Seguridad
            </a>
          </li>
          <li class="mb-2">
            <a href="#salud" class="text-white text-decoration-none d-flex align-items-center" data-categoria="Salud">
              <i class="bi bi-heart-pulse me-2"></i>Salud
            </a>
          </li>
          <li class="mb-2">
            <a href="#juventud" class="text-white text-decoration-none d-flex align-items-center" data-categoria="Juventud">
              <i class="bi bi-people me-2"></i>Juventud
            </a>
          </li>
        </ul>
      </li>

      <li class="mb-3">
        <a href="contactos.php" class="text-white text-decoration-none d-flex align-items-center">
          <i class="bi bi-telephone me-2"></i>Contactos
        </a>
      </li>
    </ul>
  </div>
</div>


<!-------------------------------------SIDEBAR PC----------------------------------------------->

<div class="container-fluid mt-8 pt-3">
  <div class="row">
    <!-- SIDEBAR PC (columna izquierda) -->
    <div class="col-lg-3 d-none d-lg-block">
      <div class="sidebar-fixed">
        <ul class="list-group list-group-flush">
          <li class="list-group-item bg-transparent border-0">
            <a href="#" class="sidebar-link fw-bold text-white">
              <i class="bi bi-house-door me-2"></i>Inicio
            </a>
          </li>

          <li class="list-group-item bg-transparent border-0">
            <a href="presidencia.php" class="sidebar-link fw-bold text-white">
              <i class="bi bi-building me-2"></i>Presidencia
            </a>
          </li>

          <!-- Categorías con colapso -->
          <li class="list-group-item bg-transparent border-0">
            <button class="btn btn-outline-secondary w-100 text-start fw-bold" data-bs-toggle="collapse" data-bs-target="#categoriasCollapsePC"> 
              <i class="bi bi-tags me-2"></i>Categorías
            </button>

            <!-- LISTA CON SCROLL -->
            <ul class="collapse ps-3 mt-2 categorias-scroll" id="categoriasCollapsePC">

              <li>
                <a href="#bienestar" class="sidebar-link text-white" data-categoria="Bienestar"><img src="img/icon/bienestar.png" alt="Bienestar" class="sidebar-icon me-2">
                  Bienestar
                </a>
              </li>
              <li>
                <a href="#caamth" class="sidebar-link text-white" data-categoria="Caamth"><img src="img/icon/caamth.png" alt="Caamth" class="sidebar-icon me-2">
                  CAAMTH
                </a>
              </li>
              <li>
                <a href="#colibri" class="sidebar-link text-white" data-categoria="Colibrí"> <img src="img/icon/colibri.png" alt="Bienestar" class="sidebar-icon me-2">
                Colibrí
              </a>
              </li>
              <li><a href="#cultura" class="sidebar-link text-white" data-categoria="Cultura"><img src="img/icon/cultura.png" alt="Bienestar" class="sidebar-icon me-2">Cultura</a></li>
              <li><a href="#deporte" class="sidebar-link text-white" data-categoria="Deporte"><i class="bi bi-fire me-2"></i>Deporte</a></li>
              <li><a href="#dif" class="sidebar-link text-white" data-categoria="DIF"><img src="img/icon/dif.png" alt="dif" class="sidebar-icon me-2">DIF</a></li>
              <li><a href="#educacion" class="sidebar-link text-white" data-categoria="Educacion"><i class="bi bi-book-half me-2"></i>Educacion</a></li>
              <li><a href="#ecologia" class="sidebar-link text-white" data-categoria="Ecología"><i class="bi bi-tree me-2"></i>Ecología</a></li>
              <li><a href="#gobierno" class="sidebar-link text-white" data-categoria="Gobierno"><i class="bi bi-bank2 me-2"></i>Gobierno</a></li>
              <li>
                <a href="#infra" class="sidebar-link text-white" data-categoria="Infra"> <img src="img/icon/infra.png" alt="Infra" class="sidebar-icon me-2">
                Infraestructura
              </a>
              </li>
              <li><a href="#juridico" class="sidebar-link text-white" data-categoria="Jurídico"><i class="bi bi-file-earmark-text me-2"></i>Jurídico</a></li>
              <li><a href="#juventud" class="sidebar-link text-white" data-categoria="Juventud"><i class="bi bi-person-lines-fill me-2"></i>Juventud</a></li>
              <li><a href="#salud" class="sidebar-link text-white" data-categoria="Salud"><i class="bi bi-heart-pulse me-2"></i>Salud</a></li>
              <li><a href="#seguridad" class="sidebar-link text-white" data-categoria="Seguridad"><img src="img/icon/ssc.png" alt="Bienestar" class="sidebar-icon me-2">Seguridad</a></li>
              <li><a href="#tekuayan" class="sidebar-link text-white" data-categoria="Tekuayan"><img src="img/icon/tekuayan.png" alt="Bienestar" class="sidebar-icon me-2">Tekuayan</a></li>

              <!-- Mostrar todo -->
              <li><a href="#" id="mostrar-todo" class="sidebar-link text-white"><i class="bi bi-globe me-2"></i>Mostrar todo</a></li>
            </ul>
          </li>

          <li class="list-group-item bg-transparent border-0">
            <a href="Contactos.php" class="sidebar-link fw-bold text-white">
              <i class="bi bi-telephone me-2"></i>Contactos
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>


<!-------------------------------------CARRUSEL----------------------------------------------->


<div class="content-wrapper col-lg-9 px-4">

<div class="alert" style="background-color: #720f36;">
  <h3 style="color: #ffffff;">
    <i class="bi bi-arrow-right-circle-fill" style="margin-right: 10px;"></i>
    <b>PROXIMAMENTE</b>
  </h3>
  <p style="color: #ffffff;"><i><b>TIZAYUCA</b> Ciudad Próspera</i></p>
</div>

<div id="bannerCarousel" class="carousel slide mt-4" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php
    $banners = [];
    if (file_exists('data/banners.json')) {
      $banners = json_decode(file_get_contents('data/banners.json'), true);
    }

    if (!empty($banners)) {
      foreach ($banners as $i => $banner) {
        $active = ($i === 0) ? 'active' : '';
        $imagen = htmlspecialchars($banner['imagen']);
        $url = !empty($banner['url']) ? htmlspecialchars($banner['url']) : '#';

        echo '
        <div class="carousel-item ' . $active . '">
          <a href="' . $url . '" target="_blank">
            <img src="' . $imagen . '" class="d-block w-100 rounded shadow" alt="Slide ' . ($i + 1) . '">
          </a>
        </div>';
      }
    } else {
      echo '
      <div class="carousel-item active">
        <img src="img/default.png" class="d-block w-100 rounded shadow" alt="Slide default">
      </div>';
    }
    ?>
  </div>
                  <!-- Botones de control -->

  <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Siguiente</span>
  </button>
</div>

<hr>
<br>

<!---------------------------------------------------------SECRETARÍAS--------------------------------------------->

<!-- ALERTA ENCABEZADO -->
<div class="alert" style="background-color: #720f36;">
  <h3 style="color: #ffffff;">
    <i class="bi bi-facebook" style="margin-right: 10px;"></i>
    <b>NUESTRAS REDES SOCIALES</b>
  </h3>
  <p style="color: #ffffff;"><i>Suiguenos y enterate de lo más importante</i></p>
</div>

<div class="container p-4 rounded" style="background-color: rgba(0, 0, 0, 0.3); color: white;">
  <style>
    .secretarias-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr); /* 5 columnas */
      gap: 20px;
      justify-items: center;
      align-items: center;
    }

    .secretaria {
      text-align: center;
    }

    /* Contenedor de iconos e imágenes */
    .icono-redondo {
      width: 100px;      /* tamaño fijo igual para todos */
      height: 100px;
      border-radius: 50%;
      background-color: white; /* circulo blanco */
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      cursor: pointer;
    }

    /* Iconos de Bootstrap */
    .icono-redondo i {
      width: 40px;
      height: 40px;
      font-size: 30px;
    }

    /* Imágenes */
    .icono-redondo img {
      width: 40px;    /* mismo tamaño que iconos */
      height: 40px;
      object-fit: contain;
    }

    /* Texto debajo */
    .nombre-secretaria {
      margin-top: 10px;
      font-size: 0.85rem;
      color: white;
    }

    /* Ajustes para pantallas pequeñas */
    @media (max-width: 768px) {
      .secretarias-grid {
        grid-template-columns: repeat(2, 1fr); /* mantengo columnas, se adaptan al ancho */
        gap: 15px;
      }
    }

    @media (max-width: 480px) {
      .secretarias-grid {
        grid-template-columns: repeat(2, 1fr); /* 3 columnas en pantallas muy pequeñas */
      }
    }
  </style>

  <div class="secretarias-grid">

    <!-- PRESIDENCIA -->
    <div class="secretaria">
      <div class="icono-redondo" data-bs-toggle="modal" data-bs-target="#modalPresidencia">
        <i class="bi bi-building"></i>
      </div>
      <p class="nombre-secretaria">Presidencia</p>
    </div>

    <!-- SECRETARÍA GENERAL -->
    <div class="secretaria">
      <div class="icono-redondo" data-bs-toggle="modal" data-bs-target="#modalSecretariaGral">
        <i class="bi bi-journal-check"></i>
      </div>
      <p class="nombre-secretaria">Sria. Gral.</p>
    </div>

    <!-- HACIENDA -->
    <div class="secretaria">
      <a href="https://www.facebook.com/profile.php?id=100093494400043" target="_blank" class="icono-redondo">
        <i class="bi bi-cash-coin"></i>
      </a>
      <p class="nombre-secretaria">Hacienda y Admon.</p>
    </div>

    <!-- SEGURIDAD -->
    <div class="secretaria">
      <a href="https://www.facebook.com/TizayucaMpioSeguro" target="_blank" class="icono-redondo">
        <img src="img/icon/sscg.png" alt="ssc">
      </a>
      <p class="nombre-secretaria">SSC</p>
    </div>

    <!-- INFRA -->
    <div class="secretaria">
      <div class="icono-redondo" data-bs-toggle="modal" data-bs-target="#modalInfra">
        <img src="img/icon/infrag.png" alt="infra">
      </div>
      <p class="nombre-secretaria">Infra. Y Serv. Pub.</p>
    </div>

    <!-- BIENESTAR SOCIAL -->
    <div class="secretaria">
      <div class="icono-redondo" data-bs-toggle="modal" data-bs-target="#modalBienestar">
        <img src="img/icon/bienestarg.png" alt="bienestar">
      </div>
      <p class="nombre-secretaria">Bienestar Social</p>
    </div>

    <!-- SEDECO -->
    <div class="secretaria">
      <div class="icono-redondo" data-bs-toggle="modal" data-bs-target="#modalSedeco">
        <i class="bi bi-bag-fill"></i>
      </div>
      <p class="nombre-secretaria">SEDECO</p>
    </div>

    <!-- CONTRALORÍA -->
    <div class="secretaria">
      <a href="https://www.facebook.com/profile.php?id=61566570366695" target="_blank" class="icono-redondo">
        <i class="bi bi-search"></i>
      </a>
      <p class="nombre-secretaria">Contraloría</p>
    </div>

    <!-- CAAMTH -->
    <div class="secretaria">
      <a href="https://www.facebook.com/CAAMTH" target="_blank" class="icono-redondo">
        <img src="img/icon/caamthg.png" alt="caamth">
      </a>
      <p class="nombre-secretaria">CAAMTH</p>
    </div>

    <!-- SMDIF -->
    <div class="secretaria">
      <a href="https://www.facebook.com/DIFTIZA" target="_blank" class="icono-redondo">
        <img src="img/icon/smdifg.png" alt="dif">
      </a>
      <p class="nombre-secretaria">SMDIF</p>
    </div>

    <!-- IMDUyV -->
    <div class="secretaria">
      <a href="https://www.facebook.com/profile.php?id=100069076365058" target="_blank" class="icono-redondo">
        <img src="img/icon/IMDUYVg.png" alt="caamth">
      </a>
      <p class="nombre-secretaria">IMDUyV</p>
    </div>

  </div>
</div>

<!-- =================== MODALES =================== -->

<!-- Modal PRESIDENCIA -->
<div class="modal fade" id="modalPresidencia" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #720f36; color: white;">
        <h5 class="modal-title">Presidencia</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <a href="https://www.facebook.com/GobiernoDeTizayuca" target="_blank" class="btn btn-outline m-2" style="background-color: #720f36; color: #ffffff;">Tizayuca Ciudad Próspera</a>
        <a href="https://www.facebook.com/profile.php?id=61551216984597" target="_blank" class="btn btn-outline m-2" style="background-color: #be9461; color: #ffffff;">SIPINNA</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal SECRETARÍA GENERAL -->
<div class="modal fade" id="modalSecretariaGral" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #720f36; color: white;">
        <h5 class="modal-title">Secretaría General</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <a href="https://www.facebook.com/profile.php?id=61566865822975&mibextid=ZbWKwL" target="_blank" class="btn btn-outline m-2" style="background-color: #be9461; color: #ffffff;">Sria. Gral.</a>
        <a href="https://www.facebook.com/institutodelamujertizayuca" target="_blank" class="btn btn-outline m-2" style="background-color: #be9461; color: #ffffff;" >Inst. de la Mujer</a>
        <a href="https://www.facebook.com/profile.php?id=61551330474836" target="_blank" class="btn btn-outline m-2" style="background-color: #be9461; color: #ffffff;">Protección Civíl y Bomberos</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal INFRA -->
<div class="modal fade" id="modalInfra" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #720f36; color: white;">
        <h5 class="modal-title">Infraestructura</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <a href="https://www.facebook.com/ObrasPublicasTizayucaProspera" target="_blank" class="btn btn-outline m-2" style="background-color: #be9461; color: #ffffff;">Obras Públicas</a>
        <a href="https://www.facebook.com/TekuayanBioTiza" target="_blank" class="btn btn-outline m-2" style="background-color: #299612; color: #ffffff;">Tekuayán</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal BIENESTAR -->
<div class="modal fade" id="modalBienestar" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #720f36; color: white;">
        <h5 class="modal-title">Bienestar Social</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <a href="https://www.facebook.com/BIENESTARTIZAYUCA?mibextid=ZbWKwL" target="_blank" class="btn btn-outline m-2" style="background-color: #720f36; color: #ffffff;">Bienestar Social</a>
        <a href="https://www.facebook.com/CulturayArtesTizayuca" target="_blank" class="btn btn-outline m-2" style="background-color: #be9461; color: #ffffff;">Cultura y Artes</a>
        <a href="https://www.facebook.com/deporteyactivacionfisicatizayuca" target="_blank" class="btn btn m-2" style="background-color: #be9461; color: #ffffff;">Deporte</a>
        <a href="https://www.facebook.com/IMDISTIZA" target="_blank" class="btn btn m-2" style="background-color: #be9461; color: #ffffff;">Inclusión y Diversidad</a>
        <a href="https://www.facebook.com/profile.php?id=61566466768498&mibextid=ZbWKwL" target="_blank" class="btn btn m-2" style="background-color: #be9461; color: #ffffff;">Juventud</a>
        <a href="https://www.facebook.com/profile.php?id=61571135695705" target="_blank" class="btn btn m-2" style="background-color: #be9461; color: #ffffff;">Complejo Colibrí</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal SEDECO -->
<div class="modal fade" id="modalSedeco" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #720f36; color: white;">
        <h5 class="modal-title">SEDECO</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <a href="https://www.facebook.com/SEDECOTIZ" target="_blank" class="btn btn m-2" style="background-color: #be9461; color: #ffffff;">SEDECO</a>
        <a href="https://www.facebook.com/profile.php?id=100092743970032" target="_blank" class="btn btn m-2" style="background-color: #be9461; color: #ffffff;">Turismo</a>
      </div>
    </div>
  </div>
</div>

  <hr>


<!-------------------------------------GRID 01-----------------------------------------------> 

 <div class="container my-4">
  <div class="row">
    <?php
    $cuadros = [];
    if (file_exists('data/cuadricula.json')) {
      $cuadros = json_decode(file_get_contents('data/cuadricula.json'), true);
    }

    foreach ($cuadros as $i => $cuadro) {
      $imagen = htmlspecialchars($cuadro['imagen']);
      $url = isset($cuadro['url']) ? trim($cuadro['url']) : '';

      echo '<div class="col-12 col-md-4 mb-3">';
      if (!empty($url)) {
        echo '<a href="' . $url . '" target="_blank">';
      }

      echo '<img src="' . $imagen . '" 
                  alt="Imagen Cuadro ' . ($i + 1) . '" 
                  class="img-fluid rounded w-100 img-hover-zoom"
                  style="max-width: 500px; aspect-ratio: 1 / 1; object-fit: cover;">';

      if (!empty($url)) {
        echo '</a>';
      }
      echo '</div>';
    }
    ?>
  </div>
</div>

  <hr>
   


<!-------------------------------------TEXTO 01----------------------------------------------->

<div class="alert" style="background-color: #720f36;">
  <h3 style="color: #ffffff;">
    <i class="bi bi-clipboard2-check-fill" style="margin-right: 10px;"></i>
    <b>RECIENTEMENTE</b>
  </h3>

  <p style="color: #ffffff;"><i>En Tizayuca</i></p>
</div>

<?php
  $frase = json_decode(file_get_contents("data/frase.json"), true);
?>
<div class="container my-5">
  <div class="p-4 rounded" style="background-color: rgba(0, 0, 0, 0.3); color: white;">
    <div class="text-center">
      <h2 class="fw-bold"><?php echo $frase["titulo"]; ?></h2>
      <hr class="border-white">
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-sm-12">
        <p class="fs-5 text-justify">
          <?php echo $frase["texto"]; ?>
        </p>
        <p class="text-end mb-0">
          <i><b><?php echo $frase["autor"]; ?></b></i>
        </p>
      </div>
    </div>
  </div>
</div>

<!-------------------------------------GRID 02----------------------------------------------->
<?php
$timestamp = time(); // rompe caché
$videoFile = "data/grid-video.txt";

// Obtener URL del video si existe
$videoURL = file_exists($videoFile) ? trim(file_get_contents($videoFile)) : "";
?>

<div class="container my-5">
  <div class="row g-3">
    <!-- Imagen vertical -->
    <div class="col-lg-4 col-md-12">
      <img src="img/vertical.jpg?t=<?= $timestamp ?>" 
           class="img-fluid rounded w-100 h-100 object-fit-cover img-hover" 
           alt="Imagen Vertical">
    </div>

    <!-- Imágenes horizontales -->
    <div class="col-lg-8 col-md-12">
      <div class="row g-3">
        <div class="col-12">
          <img src="img/horizontal1.jpg?t=<?= $timestamp ?>" 
               class="img-fluid rounded w-100 object-fit-cover img-hover" 
               alt="Imagen Horizontal 1">
        </div>
        <div class="col-12">
          <?php if ($videoURL): ?>
            <!-- Contenedor responsivo para video -->
            <div class="ratio ratio-16x9 rounded overflow-hidden" id="video-block">
              <iframe id="ytplayer"
                      src="<?= $videoURL ?>?enablejsapi=1&autoplay=0&mute=0&loop=1&playlist=<?= preg_replace('/.*embed\/([^?]+).*/', '$1', $videoURL) ?>"
                      class="w-100 h-100"
                      frameborder="0"
                      allow="autoplay; encrypted-media"
                      allowfullscreen></iframe>
            </div>
          <?php else: ?>
            <img src="img/horizontal2.jpg?t=<?= $timestamp ?>" 
                 class="img-fluid rounded w-100 object-fit-cover img-hover" 
                 alt="Imagen Horizontal 2">
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Cargar API de YouTube
var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

var player;
function onYouTubeIframeAPIReady() {
  player = new YT.Player('ytplayer');
}

document.addEventListener("DOMContentLoaded", function() {
  let videoBlock = document.querySelector("#video-block");

  if (videoBlock) {
    let observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          // Intentar reproducir con sonido
          player.playVideo();
        } else {
          player.pauseVideo();
        }
      });
    }, { threshold: 0.6 }); // visible al 60%

    observer.observe(videoBlock);
  }
});
</script>



    <hr>


<!-------------------------------------TARJETAS INFORMATIVAS----------------------------------------------->

<div class="alert" style="background-color: #720f36;">
  <h3 style="color: #ffffff;">
    <i class="bi bi-card-heading" style="margin-right: 10px;"></i>
    <b>BOLETÍNES DE PRENSA</b>
  </h3>
  <p style="color: #ffffff;"><i>Información al día</i></p>
</div>

<div class="container mt-5">
  <div class="row" id="tarjetas-container"></div>
  <div class="text-center img-hover">
    <button id="mostrarMasBtn" class="btn btn-outline-secondary mt-3">Mostrar más</button>
  </div>
</div>

<script>
  const tarjetasContainer = document.getElementById('tarjetas-container');
  const mostrarMasBtn = document.getElementById('mostrarMasBtn');

  let tarjetas = [];
  let tarjetasMostradas = 0;
  const tarjetasPorPagina = 9;

  // Agrega timestamp para evitar caché
fetch('data/tarjetas.json?v=' + new Date().getTime())
  .then(response => response.json())
  .then(data => {
    // Ordenar por fecha (de más reciente a más antigua)
    data.sort((a, b) => new Date(b.fecha) - new Date(a.fecha));
    tarjetas = data;
    mostrarSiguienteBloque();
  });


  mostrarMasBtn.addEventListener('click', mostrarSiguienteBloque);

  function mostrarSiguienteBloque() {
    const siguiente = tarjetas.slice(tarjetasMostradas, tarjetasMostradas + tarjetasPorPagina);
    siguiente.forEach(t => tarjetasContainer.appendChild(crearTarjeta(t)));
    tarjetasMostradas += tarjetasPorPagina;

    if (tarjetasMostradas >= tarjetas.length) {
      mostrarMasBtn.style.display = 'none';
    }
  }
 
function getCategoriaClase(nombre) {
  const clases = {
    "Bienestar": "bg-secondary",
    "Caamth": "bg-primary",
    "Colibrí": "bg-warning text-dark",
    "Cultura": "bg-dark",
    "Deporte": "bg-info text-dark",
    "DIF": "bg-primary",
    "Educacion": "bg-light text-dark",
    "Ecología": "bg-success",
    "Gobierno": "bg-primary",
    "Infra": "bg-dark",
    "Jurídico": "bg-danger",
    "Juventud": "bg-info text-dark",
    "Salud": "bg-success",
    "Seguridad": "bg-danger",
    "Tekuayan": "bg-purple text-white"
  };
  return clases[nombre] || "bg-secondary";
}


function crearTarjeta(data) {
  const col = document.createElement('div');
  col.className = 'col-md-4 mb-4 tarjeta';
  col.setAttribute('data-categoria', data.categoria);

  // Convertir fecha a formato legible
  const opciones = { day: '2-digit', month: 'long', year: 'numeric' };
  const [año, mes, dia] = data.fecha.split('-');
  const fechaLocal = new Date(año, mes - 1, dia); // Mes en JS empieza en 0
  const fechaLegible = fechaLocal.toLocaleDateString('es-MX', opciones);

  col.innerHTML = `
    <div class="card h-100 shadow img-hover">
      <img src="${data.imagen}" class="card-img-top img-hover" alt="${data.descripcion}">
      <div class="card-body">
        <b><p class="card-text">Boletín ${data.boletin || ''}</p></b>
        <h5 class="card-title">${fechaLegible}</h5>        <!-- Muestra la fecha -->
        <p class="card-text">${data.descripcion}</p>
      </div>
      <div class="card-footer text-muted">
        <span class="badge categoria ${getCategoriaClase(data.categoria)}">${data.categoria}</span>
        <a href="${data.url}" target="_blank" class="btn btn" style="background-color: #720f36; color: white;">Ver PDF</a>
      </div>
    </div>`;
  return col;
}

</script>


    <br>

</div> 

<!-------------------------------------FOOTER----------------------------------------------->

<footer class="text-white pt-4 pb-2 mt-5" style="background-color: #251125;">
  <div class="container">
    <div class="row justify-content-end text-end">
      
      <!-- Logo institucional -->
      <div class="col-12 col-md-4 mb-3">
        <img src="img/logoblanco02.png" alt="Logo Gobierno" height="130">
        <p class="mt-3 mb-0 small">&copy; 2025 Gobierno Municipal de Tizayuca</p>
        <p class="small">Comunicación Social</p>
      </div>

      <!-- Info general y redes -->
      <div class="col-12 col-md-5 mb-3">
        <h5 class="fw-bold">Tizayuca Ciudad Próspera</h5>
        <div class="d-flex justify-content-end align-items-center mb-2">
          <a href="https://www.facebook.com/GobiernoDeTizayuca?locale=es_LA" target="_blank" class="text-white me-2">
            <img src="img/fb01.png" height="40" alt="Facebook Gobierno">
          </a>
          <span class="small">Gobierno de Tizayuca</span>
        </div>

        <hr>

        <h6 class="fw-bold">Gretchen Atilano</h6>
        <div class="d-flex justify-content-end align-items-center">
          <a href="https://www.facebook.com/profile.php?id=61560309368199&locale=es_LA" target="_blank" class="text-white me-2">
            <img src="img/fb01.png" height="40" alt="Facebook Gretchen">
          </a>
          <span class="small">Presidenta Municipal</span>
        </div>
      </div>
    </div>
  </div>
</footer>

    </div>
  </div>
</div>


                      <!-- JavaScript -->  

              

<script>
  // ------------------------------ BUSCADOR ------------------------------
const searchInput = document.getElementById("searchInput");
const searchBtn = document.getElementById("searchBtn");
const noResultsMessage = document.getElementById("noResultsMessage");

function searchCards() {
  const searchValue = searchInput.value.toLowerCase();
  tarjetasContainer.innerHTML = ''; // Limpiar resultados anteriores
  tarjetasMostradas = 0;

const filtradas = tarjetas.filter(t => {
  const fechaOpciones = { day: '2-digit', month: 'long', year: 'numeric' };
  const [año, mes, dia] = t.fecha.split('-');
  const fechaLocal = new Date(año, mes - 1, dia);
  const fechaLegible = fechaLocal.toLocaleDateString('es-MX', fechaOpciones).toLowerCase();

  return t.descripcion.toLowerCase().includes(searchValue) ||
         t.categoria.toLowerCase().includes(searchValue) ||
         (t.boletin && t.boletin.toString().includes(searchValue)) ||
         fechaLegible.includes(searchValue);
});


  if (filtradas.length > 0) {
    filtradas.forEach(t => tarjetasContainer.appendChild(crearTarjeta(t)));
    noResultsMessage.style.display = "none";
    mostrarMasBtn.style.display = (filtradas.length > tarjetasPorPagina) ? 'block' : 'none';
  } else {
    noResultsMessage.style.display = "block";
    mostrarMasBtn.style.display = 'none';
  }

  if (searchValue === "") {
    noResultsMessage.style.display = "none";
    tarjetasContainer.innerHTML = '';
    mostrarSiguienteBloque();
    mostrarMasBtn.style.display = 'block';
  }
}

searchBtn.addEventListener("click", searchCards);
searchInput.addEventListener("input", searchCards);
</script>




<script>
  // ------------------------------ COLORES DE CATEGORÍA ------------------------------
  document.addEventListener("DOMContentLoaded", function () {
    const categorias = {
    "Bienestar": "bg-secondary",
    "Caamth": "bg-primary",
    "Colibrí": "bg-warning text-dark",
    "Cultura": "bg-dark",
    "Deporte": "bg-info text-dark",
    "DIF": "bg-primary",
    "Educacion": "bg-light text-dark",
    "Ecología": "bg-success",
    "Gobierno": "bg-primary",
    "Infra": "bg-dark",
    "Jurídico": "bg-danger",
    "Juventud": "bg-info text-dark",
    "Salud": "bg-success",
    "Seguridad": "bg-danger",
    "Tekuayan": "bg-purple text-white"
    };

    document.querySelectorAll(".badge.categoria").forEach(function (badge) {
      const nombre = badge.textContent.trim();
      const clase = categorias[nombre];
      if (clase) {
        badge.classList.add(...clase.split(" "));
      }
    });
  });
</script>


<!-- ------------------------------ FILTRO POR CATEGORÍA ------------------------------ -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const enlacesSidebar = document.querySelectorAll('.sidebar-link[data-categoria]');
  const mostrarTodo = document.getElementById('mostrar-todo');

  function filtrarPorCategoria(categoria) {
    tarjetasContainer.innerHTML = ''; // Limpiar contenedor
    tarjetasMostradas = 0; // Reiniciar contador para "Mostrar más"
    
    const filtradas = tarjetas.filter(t => t.categoria === categoria);
    filtradas.forEach(t => tarjetasContainer.appendChild(crearTarjeta(t)));

    // Ocultar botón si hay menos de 9 resultados
    mostrarMasBtn.style.display = (filtradas.length > tarjetasPorPagina) ? 'block' : 'none';
  }

  // Listener para cada categoría
  enlacesSidebar.forEach(enlace => {
    enlace.addEventListener('click', function (e) {
      e.preventDefault();
      const categoriaSeleccionada = this.getAttribute('data-categoria');
      filtrarPorCategoria(categoriaSeleccionada);

      // Desplazar suavemente hasta las tarjetas
      document.getElementById("tarjetas-container").scrollIntoView({ behavior: "smooth" });
    });
  });

  // Listener para "Mostrar todo"
  mostrarTodo.addEventListener('click', function (e) {
    e.preventDefault();
    tarjetasContainer.innerHTML = '';
    tarjetasMostradas = 0;
    mostrarSiguienteBloque(); // Volver al modo normal de paginación
    mostrarMasBtn.style.display = 'block';

    // Desplazar suavemente hasta las tarjetas
    document.getElementById("tarjetas-container").scrollIntoView({ behavior: "smooth" });
  });
});
</script>



  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
