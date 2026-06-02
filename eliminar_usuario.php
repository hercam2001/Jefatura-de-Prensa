<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'superadmin') {
  header('Location: login.php');
  exit;
}

$archivo = 'data/usuarios.json';
$index = $_GET['index'] ?? null;

// Verifica que el archivo exista y el índice sea válido
if (!file_exists($archivo) || !is_numeric($index)) {
  header('Location: admin_usuarios.php?error=1');
  exit;
}

$usuarios = json_decode(file_get_contents($archivo), true);

// Asegúrate de no eliminar al mismo superadmin que está logueado
if ($_SESSION['usuario']['username'] === $usuarios[$index]['username']) {
  header('Location: admin_usuarios.php?error=no_self_delete');
  exit;
}

// Eliminar usuario
array_splice($usuarios, $index, 1);

// Guardar de nuevo
file_put_contents($archivo, json_encode($usuarios, JSON_PRETTY_PRINT));

// Redirigir con éxito
header('Location: admin_usuarios.php?deleted=1');
exit;
