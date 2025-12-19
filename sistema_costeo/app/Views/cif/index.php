<?php use App\Helpers\Csrf; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>CIF</title>
  <link href="/sistema_costeo/public/css/bootstrap.min.css" rel="stylesheet">
  <link href="/sistema_costeo/public/css/estilos.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/sistema_costeo/public/dashboard">Costeo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="/sistema_costeo/public/cif">CIF</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/materiales">Materiales</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/mano_obra">Mano de Obra</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/productos">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/ordenes">Órdenes</a></li>
        <li class="nav-item"><a class="nav-link" href="/sistema_costeo/public/reportes">Reportes</a></li>
      </ul>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="text-light small">
            Hola, <?= htmlspecialchars($_SESSION['user_nombre'] ?? 'Admin') ?>
        </span>
        <a href="/sistema_costeo/public/logout" class="btn btn-sm btn-outline-danger">Salir</a>
    </div>
  </div>
</nav>

<main class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">Costos Indirectos de Fabricación (CIF)</h5>
        </div>
        <div class="card-body">
          <?php if (!empty($mensaje)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
          <?php endif; ?>

          <p class="text-muted small mb-4">
            Define el porcentaje de CIF que se aplicará sobre la suma de (Materiales + Mano de Obra).
          </p>

          <form method="post">
            <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">

            <label class="form-label fw-bold">% CIF</label>
            <div class="input-group mb-3">
              <input type="number" name="cif_porcentaje" class="form-control form-control-lg" 
                     step="0.01" min="0" max="100" 
                     value="<?= number_format($cif_actual, 2) ?>" required>
              <span class="input-group-text">%</span>
            </div>
            
            <div class="d-flex justify-content-between align-items-center">
              <span class="text-muted small">Valor actual: <strong><?= number_format($cif_actual, 2) ?>%</strong></span>
              <div>
                <a href="/sistema_costeo/public/dashboard" class="btn btn-link text-decoration-none text-muted">Volver</a>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<script src="/sistema_costeo/public/js/bootstrap.bundle.min.js"></script>
</body>
</html>