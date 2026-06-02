<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'superadmin') {
  header('Location: login.php');
  exit;
}

$archivo = 'data/usuarios.json';
$usuarios = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];

$index = $_GET['index'] ?? null;
if (!isset($usuarios[$index])) {
  die('Usuario no encontrado');
}

$usuario = $usuarios[$index];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card p-4 shadow-lg mx-auto" style="max-width: 500px;">
    <h4 class="mb-4">Editar Usuario</h4>

    <form action="guardar_edicion_usuario.php" method="POST" enctype="multipart/form-data">

      <input type="hidden" name="index" value="<?php echo $index; ?>">

      <div class="mb-3">
        <label>Nombre completo</label>
        <input type="text" name="nombre" class="form-control" value="<?php echo $usuario['nombre']; ?>" required>
      </div>

      <div class="mb-3">
        <label>Nickname</label>
        <input type="text" name="nickname" class="form-control" value="<?php echo $usuario['nickname']; ?>" required>
      </div>

      <div class="mb-3">
        <label>Usuario</label>
        <input type="text" name="username" class="form-control" value="<?php echo $usuario['username']; ?>" required>
      </div>

      <div class="mb-3">
        <label>Rol</label>
        <select name="rol" class="form-select" required>
          <option value="editor" <?php if ($usuario['rol'] === 'editor') echo 'selected'; ?>>Editor</option>
          <option value="admin" <?php if ($usuario['rol'] === 'admin') echo 'selected'; ?>>Administrador</option>
          <option value="superadmin" <?php if ($usuario['rol'] === 'superadmin') echo 'selected'; ?>>Superadmin</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Nueva Contraseña (opcional)</label>
        <input type="password" name="password" class="form-control" placeholder="Deja vacío para no cambiarla">
      </div>

      <div class="mb-3">
        <label>Imagen actual:</label><br>
        <?php if (!empty($usuario['imagen']) && file_exists($usuario['imagen'])): ?>
          <img src="<?php echo $usuario['imagen']; ?>" width="80" class="rounded mb-2">
        <?php else: ?>
          <i class="bi bi-person-circle fs-2 text-secondary"></i>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label>Subir nueva imagen (opcional)</label>
        <input type="file" name="imagen" class="form-control">
      </div>


      <div class="text-end">
        <a href="admin_usuarios.php" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
