<?php if (isset($_GET['deleted'])): ?>
  <div class="alert alert-success">✅ Usuario eliminado correctamente.</div>
<?php elseif (isset($_GET['error']) && $_GET['error'] === 'no_self_delete'): ?>
  <div class="alert alert-warning">⚠️ No puedes eliminar tu propia cuenta mientras estás logueado.</div>
<?php endif; ?>


<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'superadmin') {
  header('Location: login.php');
  exit;
}

$archivo = 'data/usuarios.json';
$usuarios = [];

if (file_exists($archivo)) {
  $usuarios = json_decode(file_get_contents($archivo), true);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Administrar Usuarios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Administración de Usuarios</h3>
    <a href="panel.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Volver al panel
    </a>
  </div>

  <table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
      <tr>
        <th>Imagen</th>
        <th>Nombre</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $index => $user): ?>
        <tr>
          <td>
            <?php if (!empty($user['imagen']) && file_exists($user['imagen'])): ?>
              <img src="<?php echo $user['imagen']; ?>" width="40" class="rounded-circle">
            <?php else: ?>
              <i class="bi bi-person-circle fs-3 text-secondary"></i>
            <?php endif; ?>
          </td>
          <td><?php echo htmlspecialchars($user['nombre']); ?></td>
          <td><?php echo htmlspecialchars($user['username']); ?></td>
          <td><?php echo htmlspecialchars($user['rol']); ?></td>
          <td>
            <a href="editar_usuario.php?index=<?php echo $index; ?>" class="btn btn-sm btn-outline-primary">
              <i class="bi bi-pencil-square"></i>
            </a>
            <a href="eliminar_usuario.php?index=<?php echo $index; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</body>
</html>
