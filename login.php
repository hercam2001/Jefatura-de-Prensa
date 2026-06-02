<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - Panel Administrativo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #720f36, #b02a56);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-card {
      background: #fff;
      border-radius: 15px;
      padding: 40px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
    }

    .logo {
      height: 100px;
      margin-bottom: 20px;
    }

    .form-control:focus {
      border-color: #720f36;
      box-shadow: 0 0 0 0.2rem rgba(114, 15, 54, 0.25);
    }

    .btn-primary {
      background-color: #720f36;
      border-color: #720f36;
    }

    .btn-primary:hover {
      background-color: #5e0d2d;
      border-color: #5e0d2d;
    }
  </style>
</head>
<body>

  <div class="login-card text-center">
    <img src="img/LogoGuinda.png" alt="Logo" class="logo">
    <h4 class="mb-4">Inicio de Sesión</h4>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger alert-sm py-2">Usuario o contraseña incorrectos</div>
    <?php endif; ?>

    <form action="php/login.php" method="POST">
      <div class="mb-3 text-start">
        <label class="form-label">Usuario</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-4 text-start">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
    </form>
  </div>

</body>
</html>
