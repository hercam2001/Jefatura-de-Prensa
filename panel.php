<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>

<!---------------------------------------TEXTO 01---------------------------------->

<?php
  $archivo = "data/frase.json";

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevo = [
      "titulo" => $_POST["titulo"],
      "texto" => $_POST["texto"],
      "autor" => $_POST["autor"]
    ];
    file_put_contents($archivo, json_encode($nuevo, JSON_PRETTY_PRINT));
    header("Location: panel.php?actualizado=1");
    exit;
  }

  $frase = json_decode(file_get_contents($archivo), true);
?>

<!--------------------------------------------------------------------------------------------------------------------------------------->
<!DOCTYPE html>
<html lang="es">


<head>
  <meta charset="UTF-8" />
  <title>Panel Administrativo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

</head>

<!----------------------------------------------------------------------------------------------------------------------------------------->
<body class="bg-light" style="background-image: url('img/Back02.png'); background-size: cover; background-repeat: no-repeat; background-position: center; background-attachment: fixed;">

<!-----------------------------SESIÓN DE USUARIO--------------------------------->
<div class="container mt-5">
  <div class="card shadow-lg p-4 rounded-4" style="max-width: 500px; margin: auto;">
    <div class="d-flex align-items-center">
      <?php
        $imagen = $_SESSION['usuario']['imagen'] ?? '';
        $tieneImagen = !empty($imagen) && file_exists($imagen);
      ?>
      <?php if ($tieneImagen): ?>
        <img src="<?php echo $imagen; ?>" alt="Usuario" width="80" height="80" class="rounded-circle me-3 border">
      <?php else: ?>
        <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 80px; height: 80px;">
          <i class="bi bi-person-fill" style="font-size: 2rem;"></i>
        </div>
      <?php endif; ?>
      <div>
        <h4 class="mb-0">Bienvenido! <?php echo $_SESSION['usuario']['nombre']; ?></h4>
        <small class="text-muted"><?php echo ucfirst($_SESSION['usuario']['rol']); ?></small>
      </div>
    </div>

    <div class="mt-4 text-end">
      <a href="php/logout.php" class="btn btn-sm" style="background-color: #720f36; color: white;">Cerrar sesión</a>
    </div>
    <?php if ($_SESSION['usuario']['rol'] === 'superadmin'): ?>
      <a href="admin_usuarios.php" class="btn mt-3" style="background-color: #511d4e; color: white;">
        <i class="bi bi-people"></i> Ver / Editar Usuarios
      </a>
    <?php endif; ?>
    <?php if ($_SESSION['usuario']['rol'] === 'superadmin'): ?>
  <a href="agregar_usuario.php" class="btn mt-3 me-2" style="background-color: #be9461; color: white;">
    <i class="bi bi-person-plus"></i> Agregar Usuario
  </a>
<?php endif; ?>
  </div>
</div>

<!-----------------------------BANNER SUPERIOR--------------------------------->

  <div class="container py-5">
    <div class="d-flex align-items-center justify-content-center flex-wrap gap-4 p-4 rounded shadow-sm" style="background-color: #fff; border-left: 8px solid #720f36; border-radius: 12px;">
            <!-- Logo a la izquierda -->
      <div class="flex-shrink-0 text-center">
        <img src="img/LogoGuinda.png" class="img-fluid" alt="Logo" style="height: 120px;">
      </div>
            <!-- Texto a la derecha -->
      <div class="text-center text-lg-start">
        <h1 class="mb-2 fw-bold" style="color: #720f36; font-size: 2.2rem;">PANEL ADMINISTRATIVO</h1>
        <h3 class="mb-2 fw-semibold" style="color: #720f36;">Unidad de Comunicación Social</h3>
        <h6 class="text-uppercase fw-semibold" style="color: #720f36; letter-spacing: 1px;">JEFATURA DE PRENSA</h6>
        <hr style="border-top: 2px solid #720f36; width: 60px; margin: 10px auto 0;">
      </div>
  </div>

  <br>

<!-----------------------------PANEL CARRUSEL--------------------------------->

    <div class="alert" style="background-color: #720f36;">
      <p style="color: #ffffff;"><strong>CARRUSEL DE BANNERS</strong> Resolución 4000x2250px</p>
    </div>


    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <strong>CARRUSEL</strong>
        <button class="btn btn-sm text-white" style="background-color: #be9461;" type="button" data-bs-toggle="collapse" data-bs-target="#formCarrusel">
          <i class="bi bi-plus-circle me-1"></i> Agregar Slide
        </button>
      </div>

      <div class="collapse" id="formCarrusel">
        <div class="card-body">
          <form class="formulario-ajax" action="subir_banner.php" method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Imagen del Slide</label>
              <input class="form-control" type="file" name="banner" accept="image/*" required>
            </div>
            <div class="col-md-8">
              <label class="form-label">URL al hacer clic (opcional)</label>
              <input type="url" class="form-control" name="url" placeholder="https://tusitio.com/seccion">
            </div>
            <div class="col-md-4 align-self-end text-end">
              <button class="btn btn-success mt-3" type="submit" style="background-color: #511d4e;"><i class="bi bi-arrow-up-circle me-1"></i>Subir</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Lista de Slides ya agregados -->
      <ul class="list-group list-group-flush" id="listaSlides">
        <?php
        $banners = [];
        if (file_exists('data/banners.json')) {
          $banners = json_decode(file_get_contents('data/banners.json'), true);
        }
        foreach ($banners as $i => $banner) {
          echo '
          <li class="list-group-item d-flex justify-content-between align-items-center" data-index="' . $i . '">
            <div class="d-flex align-items-center gap-3">
              <img src="' . $banner['imagen'] . '" alt="Banner" width="120" class="img-thumbnail">
              <a href="' . htmlspecialchars($banner['url']) . '" target="_blank" class="text-decoration-none text-muted small">' . $banner['url'] . '</a>
            </div>
            <form class="formulario-ajax" action="eliminar_banner.php" method="POST" onsubmit="return confirm(\'¿Eliminar este slide?\');">
              <input type="hidden" name="indice" value="' . $i . '">
              <button type="submit" class="btn btn-danger btn-sm" style="background-color: #720f36;"><i class="bi bi-trash me-1"></i>Eliminar</button>
            </form>
          </li>';
        }
        ?>
      </ul>
    </div>
    <hr>
  </div>

  <div class="container py-5"> <!-- CONTENEDOR -->

<!-----------------------------TEXTO 01--------------------------------->

  <div class="alert" style="background-color: #720f36;">
    <p style="color: #ffffff;"><strong>TEXTO SUPERIOR</strong> 360 Caractéres Aprox.</p>
  </div>

    <div class="container my-5">
    <h3 class="mb-4">Redacta tu texto</h3>
    <?php if (isset($_GET["actualizado"])): ?>
      <div class="alert alert-success">Frase actualizada correctamente.</div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars($frase["titulo"]); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Texto</label>
        <textarea name="texto" class="form-control" rows="5" required><?php echo htmlspecialchars($frase["texto"]); ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Autor o Editorial</label>
        <input type="text" name="autor" class="form-control" value="<?php echo htmlspecialchars($frase["autor"]); ?>" required>
      </div>
      <button type="submit" class="btn btn-primary" style="background-color: #720f36;">Guardar Cambios</button>
    </form>
  </div>

<!-----------------------------GRID 02--------------------------------->

<div class="alert" style="background-color: #720f36;">
  <p style="color: #ffffff;">
    <strong>GRID 02</strong> Fotografías 1080x1440px Vert. | 1440x1080px Hor.  
    La tercera posición acepta URL de video (YouTube o Facebook).
  </p>
</div>

<form action="guardar-grid.php" method="POST" enctype="multipart/form-data" class="p-4 border rounded bg-light mb-5">
  <h5 class="mb-3">Actualizar Imágenes y Video del Grid</h5>

  <!-- Imagen Vertical -->
  <div class="mb-3">
    <label class="form-label">Imagen Vertical</label><br>
    <img src="img/vertical.jpg" alt="Imagen Vertical actual" class="img-thumbnail mb-2" width="150">
    <input type="file" name="vertical" class="form-control" accept="image/*">
  </div>

  <!-- Imagen Horizontal 1 -->
  <div class="mb-3">
    <label class="form-label">Imagen Horizontal 1</label><br>
    <img src="img/horizontal1.jpg" alt="Imagen Horizontal 1 actual" class="img-thumbnail mb-2" width="150">
    <input type="file" name="horizontal1" class="form-control" accept="image/*">
  </div>

  <!-- Video o Imagen Horizontal 2 -->
  <div class="mb-3">
    <label class="form-label">Video (YouTube o Facebook) para el tercer espacio</label>
    <input type="text" name="video_url" class="form-control" 
           placeholder="Pega aquí la URL del video">
    <small class="text-muted">Si dejas vacío este campo, se seguirá mostrando la imagen.</small><br><br>
    <img src="img/horizontal2.jpg" alt="Imagen Horizontal 2 actual" class="img-thumbnail mb-2" width="150">
    <input type="file" name="horizontal2" class="form-control" accept="image/*">
  </div>

  <button type="submit" class="btn btn-primary" style="background-color: #720f36;">Actualizar Grid</button>
</form>




<!-----------------------------GRID 01--------------------------------->

    <div class="alert" style="background-color: #720f36;">
      <p style="color: #ffffff;"><strong>GRID 01</strong> Resolución 800 x 800px</p>
    </div>

    <?php if (isset($_GET['cuadro_actualizado'])): ?>
      <div class="alert alert-success">Cuadro actualizado correctamente.</div>
    <?php endif; ?>

    <div class="card mb-4">
      <div class="card-header">
        <strong>GRID</strong>
      </div>

      <ul class="list-group list-group-flush">
        <?php
        $cuadros = [];
        if (file_exists('data/cuadricula.json')) {
          $cuadros = json_decode(file_get_contents('data/cuadricula.json'), true);
        }

        foreach ($cuadros as $i => $cuadro) {
          echo '
          <li class="list-group-item">
            <form class="formulario-ajax" action="modificar_cuadro.php" method="POST" enctype="multipart/form-data" class="row align-items-center g-2">
              <div class="col-md-2">
                <img src="' . $cuadro['imagen'] . '" class="img-thumbnail" width="100">
              </div>
              <div class="col-md-4">
                <input type="file" name="imagen" class="form-control" accept="image/*">
              </div>
              <div class="col-md-4">
                <input type="text" class="form-control" name="url" placeholder="https://tusitio.com/seccion o pagina.php">
              </div>
              <div class="col-md-2">
                <input type="hidden" name="indice" value="' . $i . '">
                <button type="submit" class="btn btn-warning" style="background-color: #be9461;"><i class="bi bi-pencil-square me-1"></i>Modificar</button>
              </div>
            </form>
          </li>';
        }
        ?>
      </ul>
    </div>

  </div>

<!-----------------------------TARJETAS INFORMATIVAS--------------------------------->

  <?php
  $tarjetas = [];
  if (file_exists('data/tarjetas.json')) {
    $tarjetas = json_decode(file_get_contents('data/tarjetas.json'), true);
  }
  ?>

  <div class="container py-4">
     <div class="alert" style="background-color: #720f36;">
      <p style="color: #ffffff;"><strong>TARJETAS INFORMATIVAS</strong> Resolución 300 x 200px</p>
    </div>

    <!-- Botón para mostrar/ocultar el formulario -->
<button class="btn btn-primary mb-3" id="toggleFormBtn" style="background-color: #be9461;">
  <i class="bi bi-plus-circle me-1"></i>Agregar Tarjeta
</button>

<!-- Formulario para agregar tarjeta -->
<form id="formularioTarjeta" class="card p-3 mb-4 formulario-ajax" action="php/agregar_tarjeta.php" method="POST" enctype="multipart/form-data" style="display: none;">

  <div class="mb-3">
    <label for="boletin" class="form-label">No. de Boletín</label>
    <input type="text" class="form-control" id="boletin" name="boletin" required>               <!--BOLETIN-->
  </div>

<div class="mb-3">
  <label for="fecha" class="form-label">Fecha</label>
  <input type="date" class="form-control" id="fecha" name="fecha" required>
</div>

  <div class="mb-3">
    <label for="descripcion" class="form-label">Encabezado</label>
    <textarea class="form-control" id="descripcion" name="descripcion" rows="2" required></textarea>
  </div>     

<div class="mb-3">
  <label for="categoria" class="form-label">Categoría</label>
  <select class="form-select" id="categoria" name="categoria" required>
    <option value="Bienestar">Bienestar</option>
    <option value="Caamth">CAAMTH</option>
    <option value="Colibrí">Colibrí</option>
    <option value="Cultura">Cultura</option>
    <option value="Deporte">Deporte</option>
    <option value="DIF">DIF</option>
    <option value="Educacion">Educacion</option>
    <option value="Ecología">Ecología</option>
    <option value="Gobierno">Gobierno</option>
    <option value="Infra">Infraestructura</option>
    <option value="Jurídico">Jurídico</option>
    <option value="Juventud">Juventud</option>
    <option value="Salud">Salud</option>
    <option value="Seguridad">Seguridad</option>
    <option value="Tekuayan">Tekuayan</option>
  </select>
</div>


  <div class="mb-3">
    <label for="imagen" class="form-label">Seleccionar imagen (portada de la tarjeta)</label>
    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
  </div>

  <div class="mb-3">
    <label for="contenido_pdf" class="form-label">Contenido del PDF</label>
    <textarea class="form-control" id="contenido_pdf" name="contenido_pdf" rows="10" placeholder="Escribe aquí el contenido que se mostrará en el PDF" required></textarea>
  </div>

  <button type="submit" class="btn btn-success">Guardar Tarjeta</button>
</form>

<!-----------------------------TARJETAS AGREGADAS--------------------------------->
<h4 class="mb-3">Tarjetas agregadas</h4>
<div id="lista-tarjetas" class="list-group"></div>
<div class="text-center mt-3">
  <button id="btnMostrarMas" class="btn btn-outline-secondary">Mostrar más</button>
</div>

<script>
  const tarjetas = <?= json_encode($tarjetas) ?>;
  let indiceActual = 0;
  const tarjetasPorPagina = 5;
  const contenedor = document.getElementById('lista-tarjetas');
  const btnMostrarMas = document.getElementById('btnMostrarMas');

  function renderizarTarjetas() {
    const siguientes = tarjetas.slice(indiceActual, indiceActual + tarjetasPorPagina);

    siguientes.forEach((tarjeta, index) => {
      const div = document.createElement('div');
      div.className = 'list-group-item d-flex align-items-center justify-content-between';
      div.innerHTML = `
        <div class="d-flex align-items-center">
          <img src="${tarjeta.imagen}" alt="Imagen tarjeta"
               style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 15px;">
          <div>
            <h6 class="mb-1">${tarjeta.fecha}</h6>
            <p class="mb-1 small">${tarjeta.descripcion}</p>
            <span class="badge bg-secondary">${tarjeta.categoria}</span>
          </div>
        </div>
        <div class="d-flex align-items-center">
          <form class="formulario-ajax" action="php/eliminar_tarjeta.php" method="POST" onsubmit="return confirm('¿Eliminar esta tarjeta?');" class="mb-0">
            <input type="hidden" name="index" value="${indiceActual + index}">
            <button type="submit" class="btn btn-sm btn-danger" style="background-color: #720f36;">
              <i class="bi bi-trash me-1"></i>Eliminar
            </button>
          </form>
        </div>`;
      contenedor.appendChild(div);
    });

    indiceActual += tarjetasPorPagina;

    if (indiceActual >= tarjetas.length) {
      btnMostrarMas.style.display = 'none';
    }
  }

  btnMostrarMas.addEventListener('click', renderizarTarjetas);

  // Render inicial
  renderizarTarjetas();
</script>


  <!-- JS -->
  <script>
    document.getElementById("toggleFormBtn").addEventListener("click", function () {
      const form = document.getElementById("formularioTarjeta");
      form.style.display = (form.style.display === "none") ? "block" : "none";
    });
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!--SCRIPT ARRASTRAR BANNERS DE ORDEN-->
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
  <script>
    const lista = document.getElementById('listaSlides');

    new Sortable(lista, {
      animation: 150,
      onEnd: function () {
        const orden = [...lista.children].map(item => item.dataset.index);

        // Enviar nuevo orden al servidor
        fetch('reordenar_banners.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({nuevoOrden: orden})
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            console.log('Orden actualizado');
          } else {
            alert('Error al actualizar orden');
          }
        });
      }
    });
  </script>

  <script>
document.querySelectorAll('.formulario-ajax').forEach(form => {
  form.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      body: formData
    })
    .then(res => {
      if (!res.ok) throw new Error('Error al guardar');
      return res.text();
    })
    .then(data => {
      document.getElementById('mensajeExito').style.display = 'block';
      setTimeout(() => {
        document.getElementById('mensajeExito').style.display = 'none';
      }, 3000);

      form.reset();
    })
    .catch(err => {
      alert('Ocurrió un error al guardar');
      console.error(err);
    });
  });
});
</script>


<div id="mensajeExito" style="
  display: none;
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background-color: #28a745;
  color: white;
  padding: 20px 30px;
  border-radius: 8px;
  font-size: 18px;
  z-index: 9999;
  box-shadow: 0 0 15px rgba(0,0,0,0.3);
">
  Guardado exitoso ✅
</div>


</body>
</html>
