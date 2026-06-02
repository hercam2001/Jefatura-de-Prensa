<?php
session_start();
// Protección simple para evitar acceso no autorizado
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'superadmin') {
  header('Location: ../login.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card p-4 shadow-lg mx-auto" style="max-width: 500px;">
    <h4 class="mb-4">Agregar Nuevo Usuario</h4>

<?php if (isset($_GET['exito'])): ?>
  <div class="alert alert-success d-flex justify-content-between align-items-center">
    <div>✅ Usuario guardado correctamente</div>
    <a href="panel.php" class="btn btn-outline-primary btn-sm">Regresar al panel</a>
  </div>
<?php endif; ?>

    <form action="guardar_usuario.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>Nombre completo</label>
        <input type="text" name="nombre" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Nickname</label>
        <input type="text" name="nickname" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Usuario</label>
        <input type="text" name="username" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Rol</label>
        <select name="rol" class="form-select" required>
          <option value="editor">Editor</option>
          <option value="superadmin">Superadmin</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Imagen de perfil (opcional)</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">

        <hr>

              <button type="submit" class="btn btn-primary w-100">Guardar Usuario</button>
      <div class="mt-4 text-center">
        <a href="panel.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Regresar al panel
       </a>
      </div>
      </div>




    </form>
  </div>
</div>

</body>
</html>
