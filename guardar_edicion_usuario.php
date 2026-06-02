<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'superadmin') {
  header('Location: login.php');
  exit;
}

$archivo = 'data/usuarios.json';
$usuarios = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];

$index = $_POST['index'] ?? null;
if (!isset($usuarios[$index])) {
  die('Usuario no encontrado');
}

// Actualizar datos básicos
$usuarios[$index]['nombre'] = $_POST['nombre'];
$usuarios[$index]['nickname'] = $_POST['nickname'];
$usuarios[$index]['username'] = $_POST['username'];
$usuarios[$index]['rol'] = $_POST['rol'];

// Cambiar contraseña si se ingresó una nueva
if (!empty($_POST['password'])) {
  $usuarios[$index]['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
}

// Cambiar imagen si se subió una nueva
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
  $tmpName = $_FILES['imagen']['tmp_name'];
  $nombreArchivo = basename($_FILES['imagen']['name']);
  $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
  $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

  if (in_array($ext, $permitidas)) {
    $nuevoNombre = uniqid('user_') . '.' . $ext;
    $destino = 'img/usuarios/' . $nuevoNombre;

    // Crear carpeta si no existe
    if (!is_dir('img/usuarios')) {
      mkdir('img/usuarios', 0755, true);
    }

    if (move_uploaded_file($tmpName, $destino)) {
      $usuarios[$index]['imagen'] = $destino;
    }
  }
}

// Guardar cambios
file_put_contents($archivo, json_encode($usuarios, JSON_PRETTY_PRINT));

header('Location: admin_usuarios.php');
exit;
?>
