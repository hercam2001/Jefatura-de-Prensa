<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $_POST['nombre'];
  $nickname = $_POST['nickname'];
  $username = $_POST['username'];
  $password = $_POST['password'];
  $rol = $_POST['rol'];

  $archivo = 'data/usuarios.json'; // ← Asegúrate que esta ruta sea correcta

  if (!file_exists($archivo)) {
    file_put_contents($archivo, json_encode([], JSON_PRETTY_PRINT));
  }

  $usuarios = json_decode(file_get_contents($archivo), true);

  if (!is_array($usuarios)) {
    $usuarios = []; // por si está vacío o dañado
  }

  $passwordHash = password_hash($password, PASSWORD_DEFAULT);

  $imagenRuta = 'img/user_default.png'; // ruta por defecto

  // Manejo de imagen
  if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['imagen']['tmp_name'];
    $nombreArchivo = basename($_FILES['imagen']['name']);
    $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($ext, $permitidas)) {
      $nuevoNombre = uniqid('user_') . '.' . $ext;
      $destino = 'img/usuarios/' . $nuevoNombre;

      if (!is_dir('img/usuarios')) {
        mkdir('img/usuarios', 0755, true);
      }

      if (move_uploaded_file($tmpName, $destino)) {
        $imagenRuta = 'img/usuarios/' . $nuevoNombre;
      }
    }
  }

  $nuevoUsuario = [
    'username' => $username,
    'password' => $passwordHash,
    'nombre' => $nombre,
    'nickname' => $nickname,
    'rol' => $rol,
    'imagen' => $imagenRuta
  ];

  $usuarios[] = $nuevoUsuario;

  $resultado = file_put_contents($archivo, json_encode($usuarios, JSON_PRETTY_PRINT));

  if ($resultado === false) {
    die('❌ Error al guardar el usuario en el archivo JSON.');
  }

  header('Location: agregar_usuario.php?exito=1');
  exit;
}
?>
