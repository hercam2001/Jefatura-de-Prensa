<?php
session_start();

$archivo = '../data/usuarios.json'; // <- sube un nivel y entra a data/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['username'] ?? '';
    $clave = $_POST['password'] ?? '';

    if (!file_exists($archivo)) {
        header('Location: ../login.php?error=1');
        exit;
    }

    $usuarios = json_decode(file_get_contents($archivo), true);

    foreach ($usuarios as $u) {
        if ($u['username'] === $usuario && password_verify($clave, $u['password'])) {
            $_SESSION['usuario'] = [
                'username' => $u['username'],
                'nombre' => $u['nombre'],
                'nickname' => $u['nickname'],
                'rol' => $u['rol'],
                'imagen' => $u['imagen']
            ];
            header('Location: ../panel.php');
            exit;
        }
    }

    // Si no coincide ningún usuario
    header('Location: ../login.php?error=1');
    exit;
}
?>
