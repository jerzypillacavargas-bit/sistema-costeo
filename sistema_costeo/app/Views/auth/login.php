<?php use App\Helpers\Csrf; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iniciar Sesión | Costeo</title>
  
  <link href="/sistema_costeo/public/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .card-login {
        width: 100%;
        max-width: 400px;
        border: 0;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        overflow: hidden;
    }
    .card-header {
        background: #1e88e5;
        color: white;
        text-align: center;
        padding: 2rem 1rem;
        border: 0;
    }
    .card-body {
        background: white;
        padding: 2rem;
    }
    .btn-login {
        background: #1e88e5;
        color: white;
        border: 0;
        padding: 0.75rem;
        font-weight: 600;
    }
    .btn-login:hover {
        background: #1565c0;
        color: white;
    }
  </style>
</head>
<body>

  <div class="card card-login">
    <div class="card-header">
      <h3 class="mb-0">Sistema de Costeo</h3>
      <small>Acceso restringido</small>
    </div>
    <div class="card-body">
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">

        <div class="mb-3">
          <label class="form-label text-muted">Usuario</label>
          <input type="text" name="usuario" class="form-control form-control-lg" placeholder="ej. admin" required autofocus>
        </div>
        <div class="mb-4">
          <label class="form-label text-muted">Contraseña</label>
          <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary btn-lg btn-login">Ingresar</button>
        </div>
      </form>
    </div>
    <div class="card-footer text-center bg-white border-0 pb-3">
      <small class="text-muted">© 2025 Tu Empresa</small>
    </div>
  </div>

</body>
</html>